<?php
header('Content-Type: application/json');

$arquivo = 'dados.json';
$tarefas = json_decode(file_get_contents($arquivo), true) ?? [];

$metodo = $_SERVER['REQUEST_METHOD'];


if ($metodo === 'GET') {
    echo json_encode($tarefas);
}

elseif ($metodo === 'POST') {

    $dados = json_decode(file_get_contents("php://input"), true);
    $novo = [
        'id' => count($tarefas) + 1,
        'maquina' => $dados['maquina'],
        'descricao' => $dados['descricao'],
        'status' => $dados['status'] ?? 'pendente'
    ];
    $tarefas[] = $novo;
    file_put_contents($arquivo, json_encode($tarefas, JSON_PRETTY_PRINT));
    echo json_encode($novo);
}
elseif ($metodo === 'PUT') {

    $dados = json_decode(file_get_contents("php://input"), true);
    $id = $dados['id'];

    foreach ($tarefas as &$t) {
        if ($t['id'] == $id) {

            $t = array_merge($t, $dados);

            file_put_contents($arquivo, json_encode($tarefas, JSON_PRETTY_PRINT));

            echo json_encode($t);
            break;
        }
    }
}