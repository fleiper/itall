<?php
header('Content-Type: applicaton/json');

$arquivo = 'dados.json';
$tarefas = json_decode(file_get_contents($arquivo), true) ?? [];
$metodo = $_SERVER['REQUEST_METHOD'];

if ($metodo == 'GET') {
    if (isset($_GET['id'])) {
        foreach ($tarefas as $t) {
            if ($t['id'] == $_GET['id']) {
                echo json_encode($t);
                exit;
            }
        }
        http_response_code(404);
        echo json_encode(['erro' => 'Não encontrada']);
        exit;
    }
    echo json_encode($tarefas);
} 
elseif ($metodo == "POST") {
    $dados = json_decode(file_get_contents("php://input"), true);

    if (!isset($dados['maquina']) || !isset($dados['descricao'])) {
        http_response_code(400);
        echo json_encode(['Erro' => 'campos obrigatorios: maquina e descroção']);
        exit;
    }
    $ids = array_column($tarefas, 'id');
    $newId = empty($ids) ? 1 : max($ids);
    $novo = [
        "id" => $newId,
        "maquina" => $dados['maquina'],
        "descricao" => $dados['descricao'],
        "status" => $dados['status']
    ];
    $tarefas[] = $novo;
    file_put_contents($arquivo, json_encode($tarefas, JSON_PRETTY_PRINT));
    http_response_code(201);
    echo json_encode($novo);


} elseif ($metodo == 'PUT') {
    $dados = json_decode(file_get_contents("php://input"), true);
    $id = $dados['id'] ?? null;

    if (!$id) {
        http_response_code(400);
        echo json_encode(['Erro' => 'ID obrigatório']);
        exit;
    }
    if (!$dados) {
        http_response_code(400);
        echo json_encode(['erro' => 'Dados Invalidos']);
        exit;
    }
    foreach ($tarefas as &$t) {
        if ($t['id'] == $id) {

            if (isset($dados['maquina'])) $t['maquina'] = $dados['maquina'];
            if (isset($dados['descricao'])) $t['descricao'] = $dados['descricao'];
            if (isset($dados['status'])) $t['status'] = $dados['status'];
            file_put_contents($arquivo, json_encode($tarefas, JSON_PRETTY_PRINT));
            echo json_encode($t);
            exit;
        }
    }
        http_response_code(400);
        echo json_encode(['erro' => 'tarefa não encontrada']);
        exit;
    
}
