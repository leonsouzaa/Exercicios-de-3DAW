<?php
include "conexao.php";

// UPDATE: se o formulario foi enviado
if (isset($_POST["atualizar"])) {
    $id = intval($_POST["id"]);
    $nome = mysqli_real_escape_string($conn, $_POST["nome"]);
    $capacidade = $_POST["capacidade"];

    if ($capacidade == 8) {
        $banheiro = 0;
    } else {
        $banheiro = 1;
    }

    $sql = "UPDATE quartos SET nome = '$nome', capacidade = $capacidade,
            tem_banheiro = $banheiro WHERE id = $id";
    mysqli_query($conn, $sql);

    header("Location: quartos.php");
    exit;
}

// busca o quarto para preencher o formulario
$id = intval($_GET["id"]);
$resultado = mysqli_query($conn, "SELECT * FROM quartos WHERE id = $id");
$quarto = mysqli_fetch_assoc($resultado);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <title>Editar quarto</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Editar quarto</h1>
    <form method="post">
        <input type="hidden" name="id" value="<?php echo $quarto["id"]; ?>">
        Nome: <input type="text" name="nome" value="<?php echo $quarto["nome"]; ?>" required>
        Vagas:
        <select name="capacidade">
            <option value="4" <?php if ($quarto["capacidade"] == 4) { echo "selected"; } ?>>4</option>
            <option value="8" <?php if ($quarto["capacidade"] == 8) { echo "selected"; } ?>>8</option>
            <option value="12" <?php if ($quarto["capacidade"] == 12) { echo "selected"; } ?>>12</option>
        </select>
        <button type="submit" name="atualizar">Atualizar</button>
        <a href="quartos.php">Cancelar</a>
    </form>
</body>
</html>
