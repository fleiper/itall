<!-- linhas que não entendi -->

<?php
header('Content-type: application/json');
$info = "dados.json";
$banco = json_decode(file_get_contents($info), true) ?? [];  //essa
//Converte JSON em array PHP, “Se der erro ou vier vazio, usa array vazio”
$request = $_SERVER['REQUEST_METHOD'];

if ($request == 'GET') {
    if (isset($_GET['id'])) { //essa
    //Verifica se existe id na URL
        foreach ($banco as $b) {
            if ($b['id'] == $_GET['id']) { //essa
            //compara cada item do banco com o ID da URL
                echo json_encode($b);
                exit;
            }
        }
        http_response_code(404);
        echo json_encode(['erro' => 'esqueci o erro']);
        exit;
    }
    echo json_encode($banco);
} elseif ($request == 'POST') {
    $data = json_decode(file_get_contents('php://input'), true); //essa
    //pega o que o usuário enviou no POST/PUT” || dados do body json
    if (!isset($data['maquina']) || !isset($data['descricao'])) {
        http_response_code(400);
        echo json_encode(['erro' => 'precisa haver maquina e descrição']);
        exit;
    }
    $ids = array_column($banco, 'id');
    $newid = empty($ids) ? 1 : max($ids) + 1; //essa
    //ternaria verdade e falso, id novo vazio? add 1, já existe? maiorId+1
    $mais = [
        'id' => $newid,
        'maquina' => $data['maquina'],
        'descricao' => $data['descricao'],
        'status' => $data['status'] ?? 'pendente'
    ];
    $banco[] = $mais;

    file_put_contents($info, json_encode($banco, JSON_PRETTY_PRINT)); //essa
    //👉 salva no arquivo //transforma array PHP em JSON
    http_response_code(201);
    echo json_encode($mais);
} elseif ($request == 'PUT') {

    $data = json_decode(file_get_contents('php://input'), true); //essa
    $id = $data['id'] ?? null;
    if (!$id) {
        http_response_code(400);
        echo json_encode(['erro' > 'id invalido']);
        exit;
    }
    if (!$data) {
        http_response_code(400);
        echo json_encode(['erro' => 'dados invalidos']);
        exit;
    }
    foreach ($banco as &$b) {
        if ($b['id'] == $id) { //essa
            if (isset($data['maquina'])) $b['maquina'] = $data['maquina'];
            if (isset($data['descricao'])) $b['descricao'] = $data['descricao'];
            if (isset($data['status'])) $b['status'] = $data['status'];

            file_put_contents($info, json_encode($banco, JSON_PRETTY_PRINT)); //essa
            echo json_encode($b);
            exit;
        }
    }
    http_response_code(404);
    echo json_encode(['erro' => 'não encontrado']);
}
