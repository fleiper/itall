<!-- seguindo o quea a prova pede -->

<?php
header('Content-Type: application/json');

$banco = 'dados.json';
$dadosBanco = json_decode(file_get_contents($banco), true) ?? [];

$requisicao = $_SERVER['REQUEST_METHOD'];


// ================= GET =================
if ($requisicao == 'GET') {

    if (!isset($_GET['id'])) {
        echo json_encode($dadosBanco);
        exit;
    }

    foreach ($dadosBanco as $d) {
        if ($d['id'] == $_GET['id']) {
            echo json_encode($d);
            exit;
        }
    }

    http_response_code(404);
    echo json_encode(['erro' => 'Tarefa não encontrada']);
}


// ================= POST =================
elseif ($requisicao == 'POST') {

    $dados = json_decode(file_get_contents('php://input'), true);

    if (!isset($dados['maquina']) || !isset($dados['descricao'])) {
        http_response_code(400);
        echo json_encode(['erro' => 'Máquina e descrição obrigatórios']);
        exit;
    }

    $ids = array_column($dadosBanco, 'id');
    $id = empty($ids) ? 1 : max($ids) + 1;

    $task = [
        'id' => $id,
        'maquina' => $dados['maquina'],
        'descricao' => $dados['descricao'],
        'status' => $dados['status'] ?? 'pendente'
    ];

    $dadosBanco[] = $task;

    file_put_contents($banco, json_encode($dadosBanco, JSON_PRETTY_PRINT));

    http_response_code(201);
    echo json_encode($task);
}


// ================= PUT =================
elseif ($requisicao == 'PUT') {

    $dados = json_decode(file_get_contents('php://input'), true);

    $id = $dados['id'] ?? null;

    if (!$id) {
        http_response_code(400);
        echo json_encode(['erro' => 'ID inválido']);
        exit;
    }

    foreach ($dadosBanco as &$d) {
        if ($d['id'] == $id) {

            if (isset($dados['maquina'])) $d['maquina'] = $dados['maquina'];
            if (isset($dados['descricao'])) $d['descricao'] = $dados['descricao'];
            if (isset($dados['status'])) $d['status'] = $dados['status'];

            file_put_contents($banco, json_encode($dadosBanco, JSON_PRETTY_PRINT));

            echo json_encode($d);
            exit;
        }
    }

    http_response_code(404);
    echo json_encode(['erro' => 'Tarefa não encontrada']);
}