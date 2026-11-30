<?php
require 'db.php';
$msg = '';
$erro = false;

function vagas_livres($pdo, $inicio, $fim, $banheiro) {
    $sql = "SELECT v.*, q.nome AS quarto, q.capacidade, q.tem_banheiro
            FROM vagas v JOIN quartos q ON q.id=v.quarto_id
            WHERE NOT EXISTS (SELECT 1 FROM reservas r
                              WHERE r.vaga_id=v.id AND r.status='ativa'
                                AND r.data_inicio < :fim AND r.data_fim > :inicio)";
    $p = [':inicio' => $inicio, ':fim' => $fim];
    if ($banheiro !== '') { $sql .= ' AND q.tem_banheiro=:b'; $p[':b'] = (int)$banheiro; }
    $sql .= ' ORDER BY q.id, v.numero';
    $st = $pdo->prepare($sql);
    $st->execute($p);
    return $st->fetchAll();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $acao = $_POST['acao'] ?? '';

        if ($acao === 'reservar') {
            $inicio = $_POST['inicio'];
            $dias = (int)$_POST['dias'];
            $ids = array_map('intval', $_POST['vaga_ids'] ?? []);
            $nome = trim($_POST['nome']);
            $email = trim($_POST['email']);
            $cartao = preg_replace('/\D/', '', $_POST['cartao']);

            if (!$ids) throw new Exception('Selecione ao menos uma vaga.');
            if ($dias < 1) throw new Exception('Informe ao menos 1 dia.');
            if ($inicio < date('Y-m-d')) throw new Exception('Data de início no passado.');
            if ($nome === '' || $email === '') throw new Exception('Informe nome e e-mail.');
            if (strlen($cartao) < 13) throw new Exception('Cartão inválido.');
            $fim = date('Y-m-d', strtotime("$inicio +$dias days"));

            $final = substr($cartao, -4);

            $pdo->beginTransaction();
            $total = 0;
            foreach ($ids as $vid) {
                $st = $pdo->prepare('SELECT preco_diaria FROM vagas WHERE id=? FOR UPDATE');
                $st->execute([$vid]);
                $v = $st->fetch();
                if (!$v) throw new Exception('Vaga inexistente.');

                $st = $pdo->prepare("SELECT COUNT(*) FROM reservas WHERE vaga_id=? AND status='ativa' AND data_inicio < ? AND data_fim > ?");
                $st->execute([$vid, $fim, $inicio]);
                if ($st->fetchColumn() > 0) throw new Exception('Uma das vagas acabou de ser reservada. Consulte novamente.');

                $valor = $v['preco_diaria'] * $dias;
                $total += $valor;
                $pdo->prepare('INSERT INTO reservas (vaga_id, cliente_nome, cliente_email, data_inicio, dias, data_fim, valor, cartao_final) VALUES (?,?,?,?,?,?,?,?)')
                    ->execute([$vid, $nome, $email, $inicio, $dias, $fim, $valor, $final]);
            }
            $pdo->commit();
            $msg = 'Reserva feita! Total: R$ ' . number_format($total, 2, ',', '.');
        }

        if ($acao === 'atualizar') { 
            $pdo->prepare('UPDATE reservas SET cliente_nome=?, cliente_email=? WHERE id=?')
                ->execute([trim($_POST['nome']), trim($_POST['email']), (int)$_POST['id']]);
            $msg = 'Reserva atualizada.';
        }

        if ($acao === 'cancelar') {
            $st = $pdo->prepare("SELECT * FROM reservas WHERE id=? AND status='ativa'");
            $st->execute([(int)$_POST['id']]);
            $r = $st->fetch();
            if (!$r) throw new Exception('Reserva não encontrada.');
            
            $limite = strtotime($r['data_inicio'] . ' 12:00:00') - 3 * 86400;
            if (time() > $limite) throw new Exception('Cancelamento permitido só até 3 dias antes do início.');
            $pdo->prepare("UPDATE reservas SET status='cancelada' WHERE id=?")->execute([$r['id']]);
            $msg = 'Reserva cancelada.';
        }
    } catch (Exception $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        $msg = 'Erro: ' . $e->getMessage();
        $erro = true;
    }
}


$inicio = $_GET['inicio'] ?? '';
$dias = (int)($_GET['dias'] ?? 0);
$banheiro = $_GET['banheiro'] ?? '';
$livres = [];
if ($inicio && $dias >= 1) {
    $fim = date('Y-m-d', strtotime("$inicio +$dias days"));
    $livres = vagas_livres($pdo, $inicio, $fim, $banheiro);
}

$editar = null;
if (isset($_GET['editar'])) {
    $st = $pdo->prepare('SELECT * FROM reservas WHERE id=?');
    $st->execute([(int)$_GET['editar']]);
    $editar = $st->fetch();
}

$reservas = $pdo->query("SELECT r.*, v.numero, q.nome AS quarto FROM reservas r
    JOIN vagas v ON v.id=r.vaga_id JOIN quartos q ON q.id=v.quarto_id ORDER BY r.data_inicio DESC, r.id DESC")->fetchAll();

$camas = ['beliche_cima' => 'Beliche (cima)', 'beliche_baixo' => 'Beliche (baixo)', 'solteiro' => 'Solteiro'];
$sois = ['manha' => 'Sol da manhã', 'tarde' => 'Sol da tarde', 'nenhum' => 'Não pega sol'];

topo('Reservas');
if ($msg) echo '<div class="msg' . ($erro ? ' erro' : '') . '">' . h($msg) . '</div>';
?>
<h2>1. Consultar disponibilidade</h2>
<p>Check-in e check-out sempre às 12:00.</p>
<form method="get" class="linha">
  <label>Início <input type="date" name="inicio" min="<?= date('Y-m-d') ?>" required value="<?= h($inicio) ?>"></label>
  <label>Dias <input type="number" name="dias" min="1" required value="<?= $dias ?: 1 ?>" style="width:60px"></label>
  <label>Banheiro
    <select name="banheiro">
      <option value="">Tanto faz</option>
      <option value="1" <?= $banheiro === '1' ? 'selected' : '' ?>>Com banheiro</option>
      <option value="0" <?= $banheiro === '0' ? 'selected' : '' ?>>Sem banheiro</option>
    </select>
  </label>
  <button>Consultar</button>
</form>

<?php if ($inicio && $dias >= 1): ?>
<h2>2. Escolher vagas</h2>
<?php if (!$livres): ?>
  <p>Nenhuma vaga disponível nesse período.</p>
<?php else: ?>
<form method="post">
  <input type="hidden" name="acao" value="reservar">
  <input type="hidden" name="inicio" value="<?= h($inicio) ?>">
  <input type="hidden" name="dias" value="<?= $dias ?>">
  <table>
    <tr><th></th><th>Quarto</th><th>Banheiro</th><th>Nº</th><th>Cama</th><th>Porta</th><th>Janela</th><th>Sol</th><th>Obs.</th><th>R$/dia</th></tr>
    <?php $ultimo = null; foreach ($livres as $v): ?>
      <?php if ($ultimo !== $v['quarto_id']): $ultimo = $v['quarto_id']; ?>
      <tr>
        <td colspan="10"><strong><?= h($v['quarto']) ?></strong> (<?= $v['capacidade'] ?> vagas)
          <button type="button" onclick="marcarQuarto(<?= $v['quarto_id'] ?>, true)">marcar todas</button>
          <button type="button" onclick="marcarQuarto(<?= $v['quarto_id'] ?>, false)">limpar</button>
        </td>
      </tr>
      <?php endif; ?>
      <tr>
        <td><input type="checkbox" name="vaga_ids[]" value="<?= $v['id'] ?>" class="q<?= $v['quarto_id'] ?>"></td>
        <td><?= h($v['quarto']) ?></td>
        <td><?= $v['tem_banheiro'] ? 'Com' : 'Sem' ?></td>
        <td><?= h($v['numero']) ?></td>
        <td><?= $camas[$v['tipo_cama']] ?></td>
        <td><?= $v['perto_porta'] ? 'Perto da porta' : '-' ?></td>
        <td><?= $v['perto_janela'] ? 'Perto da janela' : '-' ?></td>
        <td><?= $sois[$v['sol']] ?></td>
        <td><?= h($v['observacoes']) ?></td>
        <td><?= number_format($v['preco_diaria'], 2, ',', '.') ?></td>
      </tr>
    <?php endforeach; ?>
  </table>

  <h2>3. Dados e pagamento</h2>
  <p class="linha">
    <label>Nome <input name="nome" required></label>
    <label>E-mail <input type="email" name="email" required></label>
    <label>Cartão de crédito <input name="cartao" inputmode="numeric" autocomplete="cc-number" required></label>
    <button>Reservar e pagar</button>
  </p>
</form>
<?php endif; endif; ?>

<?php if ($editar): ?>
<h2>Editar reserva #<?= $editar['id'] ?></h2>
<form method="post" class="linha">
  <input type="hidden" name="acao" value="atualizar">
  <input type="hidden" name="id" value="<?= $editar['id'] ?>">
  <label>Nome <input name="nome" required value="<?= h($editar['cliente_nome']) ?>"></label>
  <label>E-mail <input type="email" name="email" required value="<?= h($editar['cliente_email']) ?>"></label>
  <button>Salvar</button> <a href="reservas.php">cancelar</a>
</form>
<?php endif; ?>

<h2>Reservas</h2>
<table>
  <tr><th>ID</th><th>Cliente</th><th>Quarto / Vaga</th><th>Entrada (12h)</th><th>Saída (12h)</th><th>Dias</th><th>Valor</th><th>Cartão</th><th>Status</th><th></th></tr>
  <?php foreach ($reservas as $r): ?>
  <tr class="<?= $r['status'] === 'cancelada' ? 'cancelada' : '' ?>">
    <td><?= $r['id'] ?></td>
    <td><?= h($r['cliente_nome']) ?><br><small><?= h($r['cliente_email']) ?></small></td>
    <td><?= h($r['quarto']) ?> / <?= h($r['numero']) ?></td>
    <td><?= date('d/m/Y', strtotime($r['data_inicio'])) ?></td>
    <td><?= date('d/m/Y', strtotime($r['data_fim'])) ?></td>
    <td><?= $r['dias'] ?></td>
    <td>R$ <?= number_format($r['valor'], 2, ',', '.') ?></td>
    <td>**** <?= h($r['cartao_final']) ?></td>
    <td><?= $r['status'] ?></td>
    <td>
      <?php if ($r['status'] === 'ativa'): ?>
        <a href="?editar=<?= $r['id'] ?>">editar</a>
        <form method="post" style="display:inline" data-confirma="Cancelar esta reserva?">
          <input type="hidden" name="acao" value="cancelar">
          <input type="hidden" name="id" value="<?= $r['id'] ?>">
          <button>cancelar</button>
        </form>
      <?php endif; ?>
    </td>
  </tr>
  <?php endforeach; ?>
</table>
<?php rodape(); ?>
