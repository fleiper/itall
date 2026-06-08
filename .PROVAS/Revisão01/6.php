<!-- linhas que esqueci -->

<?php
header('Content-type: application/json');
$puxardados = 'dados.json';
$query = json_decode(file_get_contents($puxardados), true) ?? [];
$servidor = $_SERVER['REQUEST_METHOD'];

if ($servidor == 'GET') {
    if (isset($_GET['id'])) { //essa
        foreach ($query as $Q) {
            if ($Q['id'] == $_GET['id']) { //essa
                echo json_encode($Q);
                exit;
            }
        }
        http_response_code(400);
        echo json_encode(['erro' => 'id não encontrado']);
    }
    echo json_encode($query);
} elseif ($servidor == 'POST') {
    $segundaquery = json_decode(file_get_contents('php://input'), true);
    if (!isset($segundaquery['maquina']) || !isset($segundaquery['descricao'])) {
        http_response_code(400);
        echo json_encode('Maquina e/ou descrição não inserido(as)');
    }
    $ids = array_column($query, 'id');
    $newId = empty($ids) ? 1 : max($ids) + 1;
    $novas = [
        'id' => $newId,
        'maquina' => $segundaquery['maquina'],
        'descricao' => $segundaquery['descricao'],
        'status' => $segundaquery['status'] ?? 'pendente'
    ];
    $query[] = $novas;
    file_put_contents($puxardados, json_encode($query, JSON_PRETTY_PRINT)); //essa
    echo json_encode($novas);
} elseif ($servidor == 'PUT') {
    $segundaquery = json_decode(file_get_contents('php://input'), true);
    $id = $segundaquery['id'] ?? null; //essa
    if (!$id) {
        http_response_code(400);
        echo json_encode('id invalido');
        exit;
    }
    if (!$segundaquery) {
        http_response_code(400);
        echo json_encode('informações invalidas');
        exit;
    }
    foreach ($segundaquery as &$Q) {
        if ($Q['id'] == $id) { //essa
            if (isset($segundaquery['maquina'])) $Q['maquina'] = $segundaquery['maquina'];
            if (isset($segundaquery['descricao'])) $Q['descricao'] = $segundaquery['descricao'];
            if (isset($segundaquery['status'])) $Q['status'] = $segundaquery['status'];

            file_put_contents($puxardados, json_encode($query, JSON_PRETTY_PRINT)); //essa
            echo json_encode($Q);
            exit;
        }
    }
    http_response_code(400);
    echo json_encode('não encontrado');
}
