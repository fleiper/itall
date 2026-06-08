<?php
header('Content-type: application/json');
$info = 'dados.json';
$banco = json_decode(file_get_contents($info), true) ?? [];
$request = $_SERVER['REQUEST_METHOD'];
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);//KEVIN
$query = parse_url($_SERVER['REQUEST_URI'], PHP_URL_QUERY);//KEVIN


if ($request == "GET") {
    if (isset($_GET['id'])) {
        foreach ($banco as $b) {
            if ($b['id'] == $_GET['id']) {
                echo json_encode($b);
                exit;
            }
        }
        http_response_code(400);
        echo json_encode("invalido");
        exit;
    }
    echo json_encode($banco);
} elseif ($request == "POST") {
    $body = json_decode(file_get_contents('php://input'), true);
    if (!isset($body['nome']) || !isset($body['setor'])) {
        http_response_code(400);
        echo json_encode(['erro' => 'dados ausentes']);
        exit;
    }
    $ids = array_column($banco, 'id');
    $novo = empty($ids) ? 1 : max($ids) + 1;
    $mais = [
        'id' => $novo,
        'nome' => $body['nome'],
        'setor' => $body['setor'],
        'status' => $body['setor'] ?? "ativo"
    ];
    $banco[] = $mais;
    file_put_contents($info, json_encode($banco, JSON_PRETTY_PRINT));
    echo json_encode($banco);
} elseif ($request == 'PUT') {
    $body = json_decode(file_get_contents('php://input'), true);
       if (!isset($body['id'])) {
        http_response_code(400);
        echo json_encode(['erro' => 'id invalido']);
        exit;
    }

    if (!$body) {
        http_response_code(400);
        echo json_encode(['erro' => 'dados invalidos']);
        exit;
    }

 
    foreach ($banco as &$b) {
        if ($b['id'] == $body['id']) {
            if (isset($body['nome'])) $b['nome'] = $body['nome'];
            if (isset($body['setor'])) $b['setor'] = $body['setor'];
            if (isset($body['status'])) $b['status'] = $body['status'];

            file_put_contents($info, json_encode($banco, JSON_PRETTY_PRINT));
            echo json_encode($b);
            exit;
        }
    }

    http_response_code(404);
    echo json_encode(['erro' => 'id não encontrado']);
}
