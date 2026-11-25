<?php

require_once __DIR__ . '/conexao.php';

$pdo = conectar();
$metodo = $_SERVER['REQUEST_METHOD'];

if ($metodo === 'GET') {
    $lista = $pdo->query('SELECT id, sigla, nome, carga_horaria FROM disciplina ORDER BY sigla')->fetchAll();
    responder(['sucesso' => true, 'disciplinas' => $lista]);
}

if ($metodo !== 'POST') {
    erro('Método não permitido.', 405);
}

$entrada = json_decode(file_get_contents('php://input'), true);
if (!is_array($entrada)) {
    erro('Requisição inválida: envie um JSON.', 400);
}

$sigla = strtoupper(trim((string) ($entrada['sigla'] ?? '')));
$nome = trim((string) ($entrada['nome'] ?? ''));
$carga = $entrada['carga_horaria'] ?? '';

if ($sigla === '' || mb_strlen($sigla) > 10 || !preg_match('/^[A-Z0-9]+$/', $sigla)) {
    erro('A sigla é obrigatória, com até 10 letras ou números (sem espaços).', 422);
}
if ($nome === '' || mb_strlen($nome) > 100) {
    erro('O nome é obrigatório e deve ter até 100 caracteres.', 422);
}
if (filter_var($carga, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 1000]]) === false) {
    erro('A carga horária deve ser um número inteiro entre 1 e 1000.', 422);
}
$carga = (int) $carga;

$existe = $pdo->prepare('SELECT 1 FROM disciplina WHERE sigla = :sigla');
$existe->execute([':sigla' => $sigla]);
if ($existe->fetch()) {
    erro('Já existe uma disciplina com essa sigla.', 422);
}

$inserir = $pdo->prepare(
    'INSERT INTO disciplina (sigla, nome, carga_horaria) VALUES (:sigla, :nome, :carga)'
);
$inserir->execute([':sigla' => $sigla, ':nome' => $nome, ':carga' => $carga]);

responder([
    'sucesso' => true,
    'mensagem' => 'Disciplina cadastrada com sucesso.',
    'disciplina' => [
        'id' => (int) $pdo->lastInsertId(),
        'sigla' => $sigla,
        'nome' => $nome,
        'carga_horaria' => $carga,
    ],
], 201);
