@extends('layouts.admin')
@section('content')

<section class="table-sections">
    <table>
        <thead>
            <tr>
                <th>GTIN</th>
                <th>Produto</th>
                <th>Marca</th>
                
            </tr>
        </thead>
        <tbody>
            @foreach ($produtos as $produto)

            <tr>
                <td>{{ $produto->gtin }}</td>
                <td>{{ $produto->produto }}</td>
                <td>{{ $produto->marca }}</td>

            </tr>

            @endforeach
        </tbody>
    </table>
</section>
@endsection