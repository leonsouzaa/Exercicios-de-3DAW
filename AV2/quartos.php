<?php
include "conexao.php";
if (isset($_POST["salvar"])) {
    $nome = mysqli_real_escape_string($conn, $_POST["nome"]);
    $capacidade = $_POST["capacidade"];


    if ($capacidade == 8) {
        $banheiro = 0;
    } else {
        $banheiro = 1;
    }

    $sql = "INSERT INTO quartos (nome, capacidade, tem_banheiro)
            VALUES ('$nome', $capacidade, $banheiro)";
    mysqli_query($conn, $sql);
}


if (isset($_GET["excluir"])) {
    $id = intval($_GET["excluir"]);
    mysqli_query($conn, "DELETE FROM quartos WHERE id = $id");
}


$resultado = mysqli_query($conn, "SELECT * FROM quartos");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <title>Quartos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <a href="index.html">Voltar</a>
    <h1>Quartos</h1>

    <form method="post">
        Nome: <input type="text" name="nome" required>
        Vagas:
        <select name="capacidade">
            <option value="4">4</option>
            <option value="8">8</option>
            <option value="12">12</option>
        </select>
        <button type="submit" name="salvar">Salvar</button>
    </form>

    <table border="1">
        <tr>
            <th>ID</th><th>Nome</th><th>Vagas</th><th>Banheiro</th><th>Ações</th>
        </tr>
        <?php while ($q = mysqli_fetch_assoc($resultado)) { ?>
        <tr>
            <td><?php echo $q["id"]; ?></td>
            <td><?php echo $q["nome"]; ?></td>
            <td><?php echo $q["capacidade"]; ?></td>
            <td><?php if ($q["tem_banheiro"] == 1) { echo "Sim"; } else { echo "Não"; } ?></td>
            <td>
                <a href="editar_quarto.php?id=<?php echo $q["id"]; ?>">Editar</a>
                <a href="quartos.php?excluir=<?php echo $q["id"]; ?>" onclick="return confirm('Excluir?')">Excluir</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
