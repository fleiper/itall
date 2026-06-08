# AuthSystem — Cadastro e Login com Laravel + React

Sistema completo de autenticação stateless usando **PHP/Laravel 11** no backend
e **React + Vite** no frontend. Autenticação via **JWT** (tymon/jwt-auth).

---

## 1. Estrutura de Pastas

```
auth-system/
│
├── backend/                          # Laravel 11
│   ├── app/
│   │   ├── Http/
│   │   │   ├── Controllers/
│   │   │   │   ├── AuthController.php       # POST /api/auth/login
│   │   │   │   └── UsuarioController.php    # POST /api/usuarios
│   │   │   └── Middleware/                  # (auth:api via jwt)
│   │   └── Models/
│   │       └── User.php                     # Eloquent + JWTSubject
│   ├── config/
│   │   ├── auth.php                         # guard api → jwt
│   │   └── jwt.php                          # config tymon/jwt-auth
│   ├── database/
│   │   ├── migrations/
│   │   │   └── ..._create_users_table.php   # id, nome, email, senha_hash
│   │   └── schema.sql                       # Script SQL manual (alternativo)
│   ├── routes/
│   │   └── api.php                          # rotas públicas e protegidas
│   ├── .env.example
│   └── composer.json                        # laravel, jwt-auth, tinker
│
└── frontend/                         # React + Vite
    ├── src/
    │   ├── pages/
    │   │   ├── Cadastro.jsx                 # Tela de cadastro
    │   │   ├── Login.jsx                    # Tela de login
    │   │   ├── Dashboard.jsx                # Tela pós-login
    │   │   ├── Auth.css                     # Estilos das telas de auth
    │   │   └── Dashboard.css
    │   ├── components/
    │   │   ├── InputField.jsx               # Campo reutilizável com erro
    │   │   └── Alerta.jsx                   # Banner de erro/sucesso
    │   ├── services/
    │   │   └── api.js                       # axios + interceptors JWT
    │   ├── hooks/
    │   │   └── useAuth.js                   # Hook de autenticação
    │   ├── App.jsx                          # Rotas + RotaProtegida
    │   ├── main.jsx                         # Ponto de entrada React
    │   └── index.css                        # Tokens CSS globais
    ├── index.html
    ├── vite.config.js                       # Proxy /api → Laravel :8000
    └── package.json                         # react, react-router-dom, axios
```

---

## 2. Pré-requisitos

| Ferramenta | Versão mínima |
|---|---|
| PHP | 8.2 |
| Composer | 2.x |
| Node.js | 18+ |
| MySQL | 8.0+ (ou MariaDB 10.6+) |

---

## 3. Configuração do Banco de Dados

### Opção A — Script SQL direto

```sql
-- Execute no MySQL:
SOURCE /caminho/para/auth-system/backend/database/schema.sql;
```

### Opção B — Migration do Laravel (recomendado)

```bash
# Crie o banco manualmente:
mysql -u root -p -e "CREATE DATABASE auth_system CHARACTER SET utf8mb4;"

# Configure .env (ver passo 4) e execute:
php artisan migrate
```

---

## 4. Backend — Laravel

```bash
cd auth-system/backend

# 1. Instalar dependências PHP
composer install

# 2. Copiar e editar .env
cp .env.example .env
# Edite DB_DATABASE, DB_USERNAME, DB_PASSWORD conforme seu MySQL

# 3. Gerar chave da aplicação
php artisan key:generate

# 4. Gerar secret JWT  ← OBRIGATÓRIO
php artisan jwt:secret

# 5. Publicar config do JWT
php artisan vendor:publish --provider="Tymon\JWTAuth\Providers\LaravelServiceProvider"

# 6. Rodar as migrations
php artisan migrate

# 7. Iniciar servidor
php artisan serve
# → http://localhost:8000
```

---

## 5. Frontend — React + Vite

```bash
cd auth-system/frontend

# 1. Instalar dependências Node
npm install

# 2. Iniciar servidor de desenvolvimento
npm run dev
# → http://localhost:5173
```

O Vite está configurado com proxy: qualquer chamada para `/api/*` é
redirecionada para `http://localhost:8000/api/*`, eliminando problemas de CORS
em desenvolvimento.

---

## 6. Endpoints da API

### POST /api/usuarios — Cadastrar

**Request:**
```json
{
  "nome": "Maria Silva",
  "email": "maria@exemplo.com",
  "senha": "segura123"
}
```

**Response 201:**
```json
{
  "sucesso": true,
  "mensagem": "Usuário cadastrado com sucesso.",
  "usuario": { "id": 1, "nome": "Maria Silva", "email": "maria@exemplo.com" }
}
```

**Response 422 (validação):**
```json
{
  "sucesso": false,
  "erros": { "email": ["Este e-mail já está cadastrado."] }
}
```

---

### POST /api/auth/login — Autenticar

**Request:**
```json
{
  "email": "maria@exemplo.com",
  "senha": "segura123"
}
```

**Response 200:**
```json
{
  "sucesso": true,
  "token": "eyJ0eXAiOiJKV1QiLCJhbGci...",
  "tipo": "Bearer",
  "expira_em": 3600,
  "usuario": { "id": 1, "nome": "Maria Silva", "email": "maria@exemplo.com" }
}
```

**Response 401:**
```json
{
  "sucesso": false,
  "mensagem": "E-mail ou senha incorretos."
}
```

---

### POST /api/auth/logout — (requer Authorization: Bearer {token})

### GET  /api/auth/me    — (requer Authorization: Bearer {token})

---

## 7. Fluxo Completo

```
Usuário       Frontend (React)          Backend (Laravel)        Banco
  |                  |                         |                    |
  |── cadastro ─────>|                         |                    |
  |                  |── POST /api/usuarios ──>|                    |
  |                  |                         |── INSERT users ───>|
  |                  |<── 201 Created ─────────|                    |
  |                  |                         |                    |
  |── login ────────>|                         |                    |
  |                  |── POST /api/auth/login ─>|                   |
  |                  |                         |── SELECT + bcrypt ─>|
  |                  |                         |<── user ───────────|
  |                  |<── { token: "eyJ..." } ─|                    |
  |                  |── salva no localStorage  |                    |
  |── /dashboard ───>|                         |                    |
  |                  |── RotaProtegida verifica token               |
  |<── dashboard ────|                         |                    |
```

---

## 8. Segurança

- Senhas armazenadas com **bcrypt** (custo 12 via `Hash::make()`)
- Tokens JWT com TTL de 60 min, refresh de 14 dias
- Blacklist de tokens habilitada no logout
- Validação de entrada em todas as rotas (Validator do Laravel)
- Email único no banco (constraint `UNIQUE`)
- Guard JWT configurado como padrão da API

---

## 9. Testando com Tinker

```bash
php artisan tinker

# Criar usuário manualmente:
App\Models\User::create([
    'nome' => 'Teste',
    'email' => 'teste@teste.com',
    'senha_hash' => Hash::make('123456'),
]);

# Verificar hash:
Hash::check('123456', App\Models\User::first()->senha_hash);
```
