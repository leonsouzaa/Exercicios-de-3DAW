<?php
include "conexao.php";
$mensagem = "";

if (isset($_POST["reservar"])) {
    $vaga_id = intval($_POST["vaga_id"]);
    $inicio = $_POST["inicio"];
    $dias = intval($_POST["dias"]);
    $nome = mysqli_real_escape_string($conn, $_POST["nome"]);
    $email = mysqli_real_escape_string($conn, $_POST["email"]);
    $cartao = $_POST["cartao"];

 
    $fim = date("Y-m-d", strtotime("$inicio +$dias days"));

    $res = mysqli_query($conn, "SELECT preco_diaria FROM vagas WHERE id = $vaga_id");
    $vaga = mysqli_fetch_assoc($res);
    $valor = $vaga["preco_diaria"] * $dias;

    $cartao_final = substr($cartao, -4);

    $sql = "INSERT INTO reservas (vaga_id, cliente_nome, cliente_email, data_inicio, dias, data_fim, valor, cartao_final)
            VALUES ($vaga_id, '$nome', '$email', '$inicio', $dias, '$fim', $valor, '$cartao_final')";
    mysqli_query($conn, $sql);
    $mensagem = "Reserva feita! Valor: R$ $valor";
}

if (isset($_GET["cancelar"])) {
    $id = intval($_GET["cancelar"]);
    $res = mysqli_query($conn, "SELECT * FROM reservas WHERE id = $id");
    $reserva = mysqli_fetch_assoc($res);

    $limite = strtotime($reserva["data_inicio"] . " 12:00:00") - (3 * 24 * 60 * 60);

    if (time() <= $limite) {
        mysqli_query($conn, "UPDATE reservas SET status = 'cancelada' WHERE id = $id");
        $mensagem = "Reserva cancelada.";
    } else {
        $mensagem = "Não dá mais para cancelar (só até 3 dias antes).";
    }
}

if (isset($_POST["atualizar"])) {
    $id = intval($_POST["id"]);
    $nome = mysqli_real_escape_string($conn, $_POST["nome"]);
    $email = mysqli_real_escape_string($conn, $_POST["email"]);
    mysqli_query($conn, "UPDATE reservas SET cliente_nome = '$nome', cliente_email = '$email' WHERE id = $id");
    $mensagem = "Reserva atualizada.";
}

$livres = null;
if (isset($_GET["inicio"])) {
    $inicio = $_GET["inicio"];
    $dias = intval($_GET["dias"]);
    $fim = date("Y-m-d", strtotime("$inicio +$dias days"));
    $banheiro = $_GET["banheiro"];

    $sql = "SELECT vagas.*, quartos.nome AS quarto, quartos.tem_banheiro
            FROM vagas INNER JOIN quartos ON quartos.id = vagas.quarto_id
            WHERE vagas.id NOT IN (
                SELECT vaga_id FROM reservas
                WHERE status = 'ativa' AND data_inicio < '$fim' AND data_fim > '$inicio'
            )";
    if ($banheiro != "") {
        $sql = $sql . " AND quartos.tem_banheiro = " . intval($banheiro);
    }
    $livres = mysqli_query($conn, $sql);
}

$reservas = mysqli_query($conn, "SELECT reservas.*, vagas.numero, quartos.nome AS quarto
                                 FROM reservas
                                 INNER JOIN vagas ON vagas.id = reservas.vaga_id
                                 INNER JOIN quartos ON quartos.id = vagas.quarto_id");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <title>Reservas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <a href="index.html">Voltar</a>
    <h1>Reservas</h1>
    <p><?php echo $mensagem; ?></p>

    <h2>1. Consultar vagas livres</h2>
    <p>Entrada e saída sempre ao meio-dia.</p>
    <form method="get">
        Início: <input type="date" name="inicio" required>
        Dias: <input type="number" name="dias" min="1" value="1" required>
        Banheiro:
        <select name="banheiro">
            <option value="">Tanto faz</option>
            <option value="1">Com banheiro</option>
            <option value="0">Sem banheiro</option>
        </select>
        <button type="submit">Consultar</button>
    </form>

    <?php if ($livres != null) { ?>
    <h2>2. Escolha a vaga</h2>
    <form method="post">
        <input type="hidden" name="inicio" value="<?php echo $_GET["inicio"]; ?>">
        <input type="hidden" name="dias" value="<?php echo $_GET["dias"]; ?>">
        <table border="1">
            <tr>
                <th></th><th>Quarto</th><th>Banheiro</th><th>Nº</th><th>Cama</th>
                <th>Porta</th><th>Janela</th><th>Sol</th><th>Obs</th><th>Diária</th>
            </tr>
            <?php while ($v = mysqli_fetch_assoc($livres)) { ?>
            <tr>
                <td><input type="radio" name="vaga_id" value="<?php echo $v["id"]; ?>" required></td>
                <td><?php echo $v["quarto"]; ?></td>
                <td><?php if ($v["tem_banheiro"] == 1) { echo "Sim"; } else { echo "Não"; } ?></td>
                <td><?php echo $v["numero"]; ?></td>
                <td><?php echo $v["tipo_cama"]; ?></td>
                <td><?php if ($v["perto_porta"] == 1) { echo "Sim"; } else { echo "Não"; } ?></td>
                <td><?php if ($v["perto_janela"] == 1) { echo "Sim"; } else { echo "Não"; } ?></td>
                <td><?php echo $v["sol"]; ?></td>
                <td><?php echo $v["observacoes"]; ?></td>
                <td><?php echo $v["preco_diaria"]; ?></td>
            </tr>
            <?php } ?>
        </table>

        <h2>3. Seus dados</h2>
        Nome: <input type="text" name="nome" required>
        E-mail: <input type="email" name="email" required>
        Cartão: <input type="text" name="cartao" required>
        <button type="submit" name="reservar">Reservar</button>
    </form>
    <?php } ?>

    <?php
    // se clicou em editar, mostra o formulario de edicao
    if (isset($_GET["editar"])) {
        $id = intval($_GET["editar"]);
        $res = mysqli_query($conn, "SELECT * FROM reservas WHERE id = $id");
        $r = mysqli_fetch_assoc($res);
    ?>
    <h2>Editar reserva</h2>
    <form method="post">
        <input type="hidden" name="id" value="<?php echo $r["id"]; ?>">
        Nome: <input type="text" name="nome" value="<?php echo $r["cliente_nome"]; ?>" required>
        E-mail: <input type="email" name="email" value="<?php echo $r["cliente_email"]; ?>" required>
        <button type="submit" name="atualizar">Atualizar</button>
    </form>
    <?php } ?>

    <h2>Todas as reservas</h2>
    <table border="1">
        <tr>
            <th>ID</th><th>Cliente</th><th>Quarto</th><th>Vaga</th><th>Entrada</th>
            <th>Saída</th><th>Valor</th><th>Status</th><th>Ações</th>
        </tr>
        <?php while ($r = mysqli_fetch_assoc($reservas)) { ?>
        <tr>
            <td><?php echo $r["id"]; ?></td>
            <td><?php echo $r["cliente_nome"]; ?></td>
            <td><?php echo $r["quarto"]; ?></td>
            <td><?php echo $r["numero"]; ?></td>
            <td><?php echo $r["data_inicio"]; ?></td>
            <td><?php echo $r["data_fim"]; ?></td>
            <td><?php echo $r["valor"]; ?></td>
            <td><?php echo $r["status"]; ?></td>
            <td>
                <?php if ($r["status"] == "ativa") { ?>
                    <a href="reservas.php?editar=<?php echo $r["id"]; ?>">Editar</a>
                    <a href="reservas.php?cancelar=<?php echo $r["id"]; ?>" onclick="return confirm('Cancelar?')">Cancelar</a>
                <?php } ?>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
