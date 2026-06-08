<?php
header('Content-Type: application/json'); // avisa json “o que eu vou retornar é JSON”

$arquivo = 'dados.json'; //banco fake, onde as tarefas serão armazenadas
$tarefas = json_decode(file_get_contents($arquivo), true) ?? [];// file_get_contents($arquivo) → lê o arquivo JSON ||
// json_decode(..., true) → transforma JSON em array PHP || ?? [] → se der erro ou vier vazio, vira array vazio
$metodo = $_SERVER['REQUEST_METHOD']; //👉 Descobre qual tipo de requisição veio:


if ($metodo === 'GET') {

    if (isset($_GET['id'])) { //Verifica se veio ?id=alguma_coisa na URL
        foreach ($tarefas as $t) { // Percorre todas as tarefas
            if ($t['id'] == $_GET['id']) { //Se achar o ID igual
                echo json_encode($t); //Retorna aquela tarefa em JSON
                exit;
            }
        }
        http_response_code(404);
        echo json_encode(['erro' => 'Não encontrada']);
        exit;
    }
    echo json_encode($tarefas);
}
elseif ($metodo === 'POST') {

    $dados = json_decode(file_get_contents("php://input"), true);
    //pega o body da requisição (o JSON que você manda no Postman)→ lê esse conteúdo e  transforma JSON em array PH

    if (!isset($dados['maquina']) || !isset($dados['descricao'])) { //👉 Valida campos obrigatórios
        http_response_code(400);
        echo json_encode(['erro' => 'Campos obrigatórios: maquina e descricao']);
        exit;
    }

    $ids = array_column($tarefas, 'id'); // Pega todos os IDs existentes
    $novoId = empty($ids) ? 1 : max($ids); //Cria novo ID: se não tiver nenhum → 1 senão → maior ID + 1

    $novo = [ //👉 Cria novo objeto
        'id' => $novoId,
        'maquina' => $dados['maquina'],
        'descricao' => $dados['descricao'],
        'status' => $dados['status'] ?? 'pendente' //👉 Se não mandar status → vira “pendente”
    ];

    $tarefas[] = $novo; //$tarefas[] = $novo;

    file_put_contents($arquivo, json_encode($tarefas, JSON_PRETTY_PRINT));

    http_response_code(201);
    echo json_encode($novo);
}
elseif ($metodo === 'PUT') {

    $dados = json_decode(file_get_contents("php://input"), true);

    $id = $dados['id'] ?? null;  //👉 Pega o ID enviado (se não tiver → null)

    if (!$id) {
        http_response_code(400);
        echo json_encode(['erro' => 'ID obrigatório']); //Se não tem ID
        exit;
    }

    if (!$dados) { //Se body veio vazio ou inválido
        http_response_code(400);
        echo json_encode(['erro' => 'Dados inválidos']);
        exit;
    }

    foreach ($tarefas as &$t) { //👉 Percorre tarefas ⚠️ & significa: altera direto no array original
        if ($t['id'] == $id) {  //Se achar o ID

            if (isset($dados['maquina'])) $t['maquina'] = $dados['maquina']; //Atualiza só se veio no JSON (mesma lógica pra descricao e status)
            if (isset($dados['descricao'])) $t['descricao'] = $dados['descricao']; if (isset($dados['maquina'])) $t['maquina'] = $dados['maquina'];//Atualiza só se veio no JSON (mesma lógica pra descricao e status)
            if (isset($dados['status'])) $t['status'] = $dados['status'];//Atualiza só se veio no JSON (mesma lógica pra descricao e status)

            file_put_contents($arquivo, json_encode($tarefas, JSON_PRETTY_PRINT)); //file_put_contents($arquivo, json_encode($tarefas, JSON_PRETTY_PRINT));

            echo json_encode($t); //Retorna o atualizado
            exit;
        }
    }

    http_response_code(404);
    echo json_encode(['erro' => 'Não encontrada']);
}