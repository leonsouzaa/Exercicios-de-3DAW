<?php
include "conexao.php";

if (isset($_POST["salvar"])) {
    $quarto_id = intval($_POST["quarto_id"]);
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

    $sql = "INSERT INTO vagas (quarto_id, numero, tipo_cama, perto_porta, perto_janela, sol, observacoes, preco_diaria)
            VALUES ($quarto_id, '$numero', '$tipo_cama', $porta, $janela, '$sol', '$obs', $preco)";
    mysqli_query($conn, $sql);
}

if (isset($_GET["excluir"])) {
    $id = intval($_GET["excluir"]);
    mysqli_query($conn, "DELETE FROM vagas WHERE id = $id");
}

$quartos = mysqli_query($conn, "SELECT * FROM quartos");
$vagas = mysqli_query($conn, "SELECT vagas.*, quartos.nome AS quarto
                              FROM vagas INNER JOIN quartos ON quartos.id = vagas.quarto_id");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <title>Vagas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <a href="index.html">Voltar</a>
    <h1>Vagas</h1>

    <form method="post">
        Quarto:
        <select name="quarto_id">
            <?php while ($q = mysqli_fetch_assoc($quartos)) { ?>
                <option value="<?php echo $q["id"]; ?>"><?php echo $q["nome"]; ?></option>
            <?php } ?>
        </select>
        Número: <input type="text" name="numero" size="4" required>
        Cama:
        <select name="tipo_cama">
            <option value="beliche_cima">Beliche em cima</option>
            <option value="beliche_baixo">Beliche embaixo</option>
            <option value="solteiro">Solteiro</option>
        </select>
        <input type="checkbox" name="perto_porta"> Perto da porta
        <input type="checkbox" name="perto_janela"> Perto da janela
        Sol:
        <select name="sol">
            <option value="manha">Sol da manhã</option>
            <option value="tarde">Sol da tarde</option>
            <option value="nenhum">Não pega sol</option>
        </select>
        Diária: <input type="text" name="preco_diaria" size="6" required>
        Obs: <input type="text" name="observacoes">
        <button type="submit" name="salvar">Salvar</button>
    </form>

    <table border="1">
        <tr>
            <th>Quarto</th><th>Nº</th><th>Cama</th><th>Porta</th><th>Janela</th>
            <th>Sol</th><th>Diária</th><th>Obs</th><th>Ações</th>
        </tr>
        <?php while ($v = mysqli_fetch_assoc($vagas)) { ?>
        <tr>
            <td><?php echo $v["quarto"]; ?></td>
            <td><?php echo $v["numero"]; ?></td>
            <td><?php echo $v["tipo_cama"]; ?></td>
            <td><?php if ($v["perto_porta"] == 1) { echo "Sim"; } else { echo "Não"; } ?></td>
            <td><?php if ($v["perto_janela"] == 1) { echo "Sim"; } else { echo "Não"; } ?></td>
            <td><?php echo $v["sol"]; ?></td>
            <td><?php echo $v["preco_diaria"]; ?></td>
            <td><?php echo $v["observacoes"]; ?></td>
            <td>
                <a href="editar_vaga.php?id=<?php echo $v["id"]; ?>">Editar</a>
                <a href="vagas.php?excluir=<?php echo $v["id"]; ?>" onclick="return confirm('Excluir?')">Excluir</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
