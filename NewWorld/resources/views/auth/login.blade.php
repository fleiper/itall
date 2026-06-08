<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
    <link rel="stylesheet" href="{{  asset('css/dashboard.css') }}">
</head>

<body>
    <main class="container">
        <section class="card-login">
            <div class="login-header">
                <h1>Admin Login</h1>
                <form action="/Brasil_moduloB/login" method="Post">
                    @csrf
            </div>
            <div class="campo">
                <label class="padrao" for="password">Senha</label>
                <input type="password" name="password" placeholder="Digite sua senha">
                <button class="btn" type="submit">Entrar</button>

            </div>

            </form>
        </section>
    </main>
</body>

</html>