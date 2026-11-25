<?php

const DB_HOST = 'localhost';
const DB_NOME = 'faculdade';
const DB_USUARIO = 'root';
const DB_SENHA = '';

function responder(array $dados, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($dados, JSON_UNESCAPED_UNICODE);
    exit;
}

function erro(string $mensagem, int $status = 400): void
{
    responder(['sucesso' => false, 'erro' => $mensagem], $status);
}

function conectar(): PDO
{
    // O teste automático pode trocar o banco pela variável DB_DSN_TESTE.
    $dsn = getenv('DB_DSN_TESTE') ?: 'mysql:host=' . DB_HOST . ';dbname=' . DB_NOME . ';charset=utf8mb4';

    try {
        return new PDO($dsn, DB_USUARIO, DB_SENHA, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    } catch (PDOException $e) {
        erro('Não foi possível conectar ao banco de dados.', 500);
    }
}
