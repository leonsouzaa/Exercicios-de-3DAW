<?php
require 'db.php';
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (($_POST['acao'] ?? '') === 'excluir') {
            $pdo->prepare('DELETE FROM quartos WHERE id=?')->execute([(int)$_POST['id']]);
            $msg = 'Quarto excluído.';
        } else {
            $cap = (int)$_POST['capacidade'];
            if (!in_array($cap, [4, 8, 12])) throw new Exception('Capacidade deve ser 4, 8 ou 12.');
            $banheiro = ($cap === 8) ? 0 : 1; 
            $nome = trim($_POST['nome']);
            if ($nome === '') throw new Exception('Informe o nome.');
            if (!empty($_POST['id'])) {
                $pdo->prepare('UPDATE quartos SET nome=?, capacidade=?, tem_banheiro=? WHERE id=?')
                    ->execute([$nome, $cap, $banheiro, (int)$_POST['id']]);
                $msg = 'Quarto atualizado.';
            } else {
                $pdo->prepare('INSERT INTO quartos (nome, capacidade, tem_banheiro) VALUES (?,?,?)')
                    ->execute([$nome, $cap, $banheiro]);
                $msg = 'Quarto criado.';
            }
        }
    } catch (Exception $e) {
        $msg = 'Erro: ' . $e->getMessage();
    }
}

$edit = null;
if (isset($_GET['editar'])) {
    $st = $pdo->prepare('SELECT * FROM quartos WHERE id=?');
    $st->execute([(int)$_GET['editar']]);
    $edit = $st->fetch();
}
$quartos = $pdo->query('SELECT * FROM quartos ORDER BY id')->fetchAll();

topo('Quartos');
if ($msg) echo '<div class="msg">' . h($msg) . '</div>';
?>
<form method="post" class="linha">
  <input type="hidden" name="id" value="<?= h($edit['id'] ?? '') ?>">
  <label>Nome <input name="nome" required value="<?= h($edit['nome'] ?? '') ?>"></label>
  <label>Vagas
    <select name="capacidade">
      <?php foreach ([4, 8, 12] as $c): ?>
        <option value="<?= $c ?>" <?= ($edit['capacidade'] ?? 0) == $c ? 'selected' : '' ?>><?= $c ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <button><?= $edit ? 'Salvar' : 'Criar' ?></button>
  <?php if ($edit): ?><a href="quartos.php">cancelar</a><?php endif; ?>
</form>

<table>
  <tr><th>ID</th><th>Nome</th><th>Vagas</th><th>Banheiro</th><th></th></tr>
  <?php foreach ($quartos as $q): ?>
  <tr>
    <td><?= $q['id'] ?></td>
    <td><?= h($q['nome']) ?></td>
    <td><?= $q['capacidade'] ?></td>
    <td><?= $q['tem_banheiro'] ? 'Sim' : 'Não' ?></td>
    <td>
      <a href="?editar=<?= $q['id'] ?>">editar</a>
      <form method="post" style="display:inline" data-confirma="Excluir este quarto?">
        <input type="hidden" name="acao" value="excluir">
        <input type="hidden" name="id" value="<?= $q['id'] ?>">
        <button>excluir</button>
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
</table>
<?php rodape(); ?>
