<?php
header('Content-type: application/json');
$info = "json.json";
$banco = json_decode(file_get_contents($info), true) ?? [];

$request = $_SERVER['REQUEST_METHOD'];

if ($request == 'GET') {
    if (isset($_GET['id'])) {
        foreach ($banco as $b) {
            if ($b['id'] == $_GET['id']) {
                echo json_encode($b);
                exit;
            }
        }
        http_response_code(400);
        echo json_encode(['erro' => 'id não encontrado']);
    }
    echo json_encode($banco);
} elseif ($request == 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    if (!isset($data['nome']) || !isset($data['setor'])) {
        http_response_code(400);
        echo json_encode(['erro' => 'precisa haver maquina e descrição']);
        exit;
    }
    $ids = array_column($banco, 'id');
    $newid = empty($ids) ? 1 : max($ids) + 1;
    $mais = [
        'id' => $newid,
        'nome' => $data['nome'],
        'setor' => $data['setor'],
        'status' => $data['status'] ?? 'pendente'
    ];
    $banco[] = $mais;

    file_put_contents($info, json_encode($banco, JSON_PRETTY_PRINT));
    http_response_code(201);
    echo json_encode($banco);
} elseif ($request == 'PUT') {

    $data = json_decode(file_get_contents('php://input'), true);
    $id = $_GET['id'] ?? $data['id'] ?? null;
    if (!$id) {
        http_response_code(400);
        echo json_encode(['erro' => 'id invalido']);
        exit;
    }
    if (!$data) {
        http_response_code(400);
        echo json_encode(['erro' => 'dados invalidos']);
        exit;
    }
    foreach ($banco as &$b) {
        if ($b['id'] == $id) {
            if (isset($data['nome'])) $b['nome'] = $data['nome'];
            if (isset($data['setor'])) $b['setor'] = $data['setor'];
            if (isset($data['status'])) $b['status'] = $data['status'];

            file_put_contents($info, json_encode($banco, JSON_PRETTY_PRINT));
            echo json_encode($b);
            exit;
        }
    }
    http_response_code(404);
    echo json_encode(['erro' => 'não encontrado']);
}
