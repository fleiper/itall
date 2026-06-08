<?php

/**
 * Configuração de CORS.
 *
 * Permite que o frontend React (Vite em localhost:5173) consuma
 * a API Laravel sem bloqueio de navegador.
 *
 * Este arquivo substitui config/cors.php padrão do Laravel.
 */

return [

    /*
    |--------------------------------------------------------------------------
    | Rotas cobertas pelo CORS
    |--------------------------------------------------------------------------
    */
    'paths' => ['api/*'],

    /*
    |--------------------------------------------------------------------------
    | Métodos HTTP permitidos
    |--------------------------------------------------------------------------
    */
    'allowed_methods' => ['GET', 'POST', 'OPTIONS'],

    /*
    |--------------------------------------------------------------------------
    | Origens permitidas
    |--------------------------------------------------------------------------
    | Em produção, substitua pelo domínio real do frontend.
    */
    'allowed_origins' => [
        'http://localhost:5173',   // Vite dev server (React)
        'http://127.0.0.1:5173',
    ],

    'allowed_origins_patterns' => [],

    /*
    |--------------------------------------------------------------------------
    | Cabeçalhos permitidos
    |--------------------------------------------------------------------------
    */
    'allowed_headers' => ['Content-Type', 'Accept', 'X-Requested-With'],

    /*
    |--------------------------------------------------------------------------
    | Cabeçalhos expostos ao navegador
    |--------------------------------------------------------------------------
    */
    'exposed_headers' => [],

    /*
    |--------------------------------------------------------------------------
    | Cache de preflight (em segundos)
    |--------------------------------------------------------------------------
    */
    'max_age' => 0,

    /*
    |--------------------------------------------------------------------------
    | Credenciais (cookies / Authorization header)
    |--------------------------------------------------------------------------
    | Manter false pois a aplicação não possui autenticação.
    */
    'supports_credentials' => false,

];