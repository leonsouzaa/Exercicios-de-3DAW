<?php
require 'db.php';
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (($_POST['acao'] ?? '') === 'excluir') {
            $pdo->prepare('DELETE FROM vagas WHERE id=?')->execute([(int)$_POST['id']]);
            $msg = 'Vaga excluída.';
        } else {
            $d = [
                (int)$_POST['quarto_id'],
                trim($_POST['numero']),
                $_POST['tipo_cama'],
                isset($_POST['perto_porta']) ? 1 : 0,
                isset($_POST['perto_janela']) ? 1 : 0,
                $_POST['sol'],
                trim($_POST['observacoes']),
                (float)str_replace(',', '.', $_POST['preco_diaria']),
            ];
            if (!empty($_POST['id'])) {
                $d[] = (int)$_POST['id'];
                $pdo->prepare('UPDATE vagas SET quarto_id=?, numero=?, tipo_cama=?, perto_porta=?, perto_janela=?, sol=?, observacoes=?, preco_diaria=? WHERE id=?')->execute($d);
                $msg = 'Vaga atualizada.';
            } else {
                $pdo->prepare('INSERT INTO vagas (quarto_id, numero, tipo_cama, perto_porta, perto_janela, sol, observacoes, preco_diaria) VALUES (?,?,?,?,?,?,?,?)')->execute($d);
                $msg = 'Vaga criada.';
            }
        }
    } catch (Exception $e) {
        $msg = 'Erro: ' . $e->getMessage();
    }
}

$edit = null;
if (isset($_GET['editar'])) {
    $st = $pdo->prepare('SELECT * FROM vagas WHERE id=?');
    $st->execute([(int)$_GET['editar']]);
    $edit = $st->fetch();
}
$quartos = $pdo->query('SELECT * FROM quartos ORDER BY id')->fetchAll();
$vagas = $pdo->query('SELECT v.*, q.nome AS quarto FROM vagas v JOIN quartos q ON q.id=v.quarto_id ORDER BY q.id, v.numero')->fetchAll();

topo('Vagas');
if ($msg) echo '<div class="msg">' . h($msg) . '</div>';
?>
<form method="post" class="linha">
  <input type="hidden" name="id" value="<?= h($edit['id'] ?? '') ?>">
  <label>Quarto
    <select name="quarto_id">
      <?php foreach ($quartos as $q): ?>
        <option value="<?= $q['id'] ?>" <?= ($edit['quarto_id'] ?? 0) == $q['id'] ? 'selected' : '' ?>><?= h($q['nome']) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <label>Nº <input name="numero" size="4" required value="<?= h($edit['numero'] ?? '') ?>"></label>
  <label>Cama
    <select name="tipo_cama">
      <?php foreach (['beliche_cima' => 'Beliche (cima)', 'beliche_baixo' => 'Beliche (baixo)', 'solteiro' => 'Solteiro'] as $k => $v): ?>
        <option value="<?= $k ?>" <?= ($edit['tipo_cama'] ?? '') == $k ? 'selected' : '' ?>><?= $v ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <label><input type="checkbox" name="perto_porta" <?= !empty($edit['perto_porta']) ? 'checked' : '' ?>> Perto da porta</label>
  <label><input type="checkbox" name="perto_janela" <?= !empty($edit['perto_janela']) ? 'checked' : '' ?>> Perto da janela</label>
  <label>Sol
    <select name="sol">
      <?php foreach (['manha' => 'Sol da manhã', 'tarde' => 'Sol da tarde', 'nenhum' => 'Não pega sol'] as $k => $v): ?>
        <option value="<?= $k ?>" <?= ($edit['sol'] ?? '') == $k ? 'selected' : '' ?>><?= $v ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <label>Diária R$ <input name="preco_diaria" size="6" required value="<?= h($edit['preco_diaria'] ?? '') ?>"></label>
  <label>Obs. <input name="observacoes" value="<?= h($edit['observacoes'] ?? '') ?>"></label>
  <button><?= $edit ? 'Salvar' : 'Criar' ?></button>
  <?php if ($edit): ?><a href="vagas.php">cancelar</a><?php endif; ?>
</form>

<table>
  <tr><th>Quarto</th><th>Nº</th><th>Cama</th><th>Porta</th><th>Janela</th><th>Sol</th><th>R$/dia</th><th>Obs.</th><th></th></tr>
  <?php foreach ($vagas as $v): ?>
  <tr>
    <td><?= h($v['quarto']) ?></td>
    <td><?= h($v['numero']) ?></td>
    <td><?= h($v['tipo_cama']) ?></td>
    <td><?= $v['perto_porta'] ? 'Sim' : '-' ?></td>
    <td><?= $v['perto_janela'] ? 'Sim' : '-' ?></td>
    <td><?= h($v['sol']) ?></td>
    <td><?= number_format($v['preco_diaria'], 2, ',', '.') ?></td>
    <td><?= h($v['observacoes']) ?></td>
    <td>
      <a href="?editar=<?= $v['id'] ?>">editar</a>
      <form method="post" style="display:inline" data-confirma="Excluir esta vaga?">
        <input type="hidden" name="acao" value="excluir">
        <input type="hidden" name="id" value="<?= $v['id'] ?>">
        <button>excluir</button>
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
</table>
<?php rodape(); ?>
