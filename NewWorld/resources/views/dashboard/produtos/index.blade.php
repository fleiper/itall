@extends('layouts.admin')
@section('content')
<div class="topo-dashboard">

    <a href="produtos/create">Adicionar Produto</a>

    <h1>Dashboard</h1>

    <a href="empresas/create">Cadastrar Empresa</a>

</div>
<div class="pai-empresa">
    <section class="empresas">
        <h2>Empresas Ativas</h2>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Ações</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($empresas as $empresa)
                @if ($empresa->ativo)
                <tr>
                    <td>{{ $empresa->nome }}</td>
                    <td>{{ $empresa->email }}</td>
                    <td>Ativa</td>
                    <td>
                        <a href="/produtos/editar">Editar</a>
                        <a href="/produtos/">Ocultar</a>
                    </td>

                </tr>
                @endif
                @endforeach
            </tbody>
        </table>
    </section>

    <section class="empresas">
        <h2>Empresas Desativadas</h2>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($empresas as $empresa)
                @if (!$empresa->ativo)
                <tr>
                    <td>{{ $empresa->nome }}</td>
                    <td>{{ $empresa->email }}</td>
                    <td>Desativada</td>
                    <td>
                        <a href="/produtos/editar">Editar</a>
                        <a href="/produtos/">Ocultar</a>
                    </td>
                </tr>
                @endif
                @endforeach
            </tbody>
        </table>
    </section>
</div>

<div class="pai-empresa">

    <section class="produtos">
        <h2>Produtos Visíveis</h2>
        <table>
            <thead>
                <tr>
                    <th>English name</th>
                    <th>France name</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($produtos as $produto)
                @if(!$produto->oculto)

                <tr>
                    <td>{{ $produto->nome_en }}</td>
                    <td>{{ $produto->nome_fr }}</td>
                    <td>Visível</td>
                    <td>
                        <a href="/produtos/editar">Editar</a>
                        <a href="/produtos/">Ocultar</a>
                    </td>
                </tr>
                @endif
                @endforeach
            </tbody>
        </table>
    </section>

    <section class="produtos">
        <h2>Produtos Ocultos</h2>
        <table>
            <thead>
                <tr>
                    <th>English name</th>
                    <th>France name</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($produtos as $produto)
                @if($produto->oculto)
                <tr>
                    <td>{{ $produto->nome_en }}</td>
                    <td>{{ $produto->nome_fr }}</td>
                    <td>Oculto</td>
                    <td>
                        <a href="/produtos/editar">Editar</a>
                        <a href="/produtos/">Ocultar</a>
                    </td>
                </tr>
                @endif
                @endforeach
            </tbody>
        </table>
    </section>
</div>
@endsection