<?php
date_default_timezone_set('America/Recife');

$pdo = new PDO('mysql:host=localhost;dbname=albergue;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function topo($titulo) {
    echo '<!DOCTYPE html><html lang="pt-br"><head><meta charset="utf-8">'
       . '<meta name="viewport" content="width=device-width,initial-scale=1">'
       . '<title>' . h($titulo) . '</title><link rel="stylesheet" href="style.css"></head><body>'
       . '<nav><a href="index.html">Início</a><a href="reservas.php">Reservas</a>'
       . '<a href="quartos.php">Quartos</a><a href="vagas.php">Vagas</a></nav>'
       . '<main><h1>' . h($titulo) . '</h1>';
}

function rodape() { echo '</main><script src="script.js"></script></body></html>'; }
