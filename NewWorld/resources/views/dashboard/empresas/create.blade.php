@extends('layouts.forms')
<h1>Pagina de adição de empresas</h1>

@section('content')


<form action="/Brasil_moduloB/empresas" method="POST">
    @csrf
    <label for="nome">Nome</label>
    <input type="text" name="nome" placeholder="Digite o nome da empresa...">

    <label for="endereco">Endereço</label>
    <input type="text" name="endereco" placeholder="Digite o endereco da empresa...">

    <label for="telefone">Telefone</label>
    <input type="text" name="telefone" placeholder="Digite o telefone da empresa...">

    <label for="email">Email</label>
    <input type="text" name="email" placeholder="Digite o email da empresa...">

    <label for="nome_dono">Nome do Dono</label>
    <input type="text" name="nome_dono" placeholder="Digite o nome do dono da empresa...">

    <label for="email_dono">Email do Dono</label>
    <input type="text" name="email_dono" placeholder="Digite o email do dono da empresa...">

    <label for="telefone_dono">Telefone do Dono</label>
    <input type="text" name="telefone_dono" placeholder="Digite o telefone do dono da empresa...">

    <label for="nomne_contato">Nome do Contato</label>
    <input type="text" name="nome_contato" placeholder="Digite o nome do contato da empresa...">

    <label for="telefone_contato">Telefone do Contato</label>
    <input type="text" name="telefone_contato" placeholder="Digite o telefone do contato da empresa...">

    <label for="email_contato">Email do Contato</label>
    <input type="text" name="email_contato" placeholder="Digite o email do contato da empresa...">

    <div class="btn">
        <button type="submit">Enviar</button>
        <a href="/Brasil_moduloB/dashboard" class="btn-cancelar">
            Cancelar
        </a>
    </div>
</form>
@endsection