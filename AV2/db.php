<?php
$conn = mysqli_connect("localhost", "root", "", "albergue");

if (!$conn) {
    die("Erro ao conectar: " . mysqli_connect_error());
}
?>
