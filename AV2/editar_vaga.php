<?php
include "conexao.php";

// UPDATE
if (isset($_POST["atualizar"])) {
    $id = intval($_POST["id"]);
    $numero = mysqli_real_escape_string($conn, $_POST["numero"]);
    $tipo_cama = $_POST["tipo_cama"];
    $sol = $_POST["sol"];
    $obs = mysqli_real_escape_string($conn, $_POST["observacoes"]);
    $preco = str_replace(",", ".", $_POST["preco_diaria"]);

    $porta = 0;
    if (isset($_POST["perto_porta"])) {
        $porta = 1;
    }
    $janela = 0;
    if (isset($_POST["perto_janela"])) {
        $janela = 1;
    }

    $sql = "UPDATE vagas SET numero = '$numero', tipo_cama = '$tipo_cama',
            perto_porta = $porta, perto_janela = $janela, sol = '$sol',
            observacoes = '$obs', preco_diaria = $preco WHERE id = $id";
    mysqli_query($conn, $sql);

    header("Location: vagas.php");
    exit;
}

$id = intval($_GET["id"]);
$resultado = mysqli_query($conn, "SELECT * FROM vagas WHERE id = $id");
$vaga = mysqli_fetch_assoc($resultado);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <title>Editar vaga</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Editar vaga</h1>
    <form method="post">
        <input type="hidden" name="id" value="<?php echo $vaga["id"]; ?>">
        Número: <input type="text" name="numero" size="4" value="<?php echo $vaga["numero"]; ?>" required>
        Cama:
        <select name="tipo_cama">
            <option value="beliche_cima" <?php if ($vaga["tipo_cama"] == "beliche_cima") { echo "selected"; } ?>>Beliche em cima</option>
            <option value="beliche_baixo" <?php if ($vaga["tipo_cama"] == "beliche_baixo") { echo "selected"; } ?>>Beliche embaixo</option>
            <option value="solteiro" <?php if ($vaga["tipo_cama"] == "solteiro") { echo "selected"; } ?>>Solteiro</option>
        </select>
        <input type="checkbox" name="perto_porta" <?php if ($vaga["perto_porta"] == 1) { echo "checked"; } ?>> Perto da porta
        <input type="checkbox" name="perto_janela" <?php if ($vaga["perto_janela"] == 1) { echo "checked"; } ?>> Perto da janela
        Sol:
        <select name="sol">
            <option value="manha" <?php if ($vaga["sol"] == "manha") { echo "selected"; } ?>>Sol da manhã</option>
            <option value="tarde" <?php if ($vaga["sol"] == "tarde") { echo "selected"; } ?>>Sol da tarde</option>
            <option value="nenhum" <?php if ($vaga["sol"] == "nenhum") { echo "selected"; } ?>>Não pega sol</option>
        </select>
        Diária: <input type="text" name="preco_diaria" size="6" value="<?php echo $vaga["preco_diaria"]; ?>" required>
        Obs: <input type="text" name="observacoes" value="<?php echo $vaga["observacoes"]; ?>">
        <button type="submit" name="atualizar">Atualizar</button>
        <a href="vagas.php">Cancelar</a>
    </form>
</body>
</html>
