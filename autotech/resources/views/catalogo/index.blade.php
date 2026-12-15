@extends('layouts.app')
@section('title', 'Catálogo - AutoTech')
@section('content')

<h1>Catálogo de Produtos e Serviços</h1>

<a href="{{ route('catalogo.create') }}">+ Novo item</a>

@if(session('success'))
    <p>{{ session('success') }}</p>
@endif

<form action="{{ route('catalogo.index') }}" method="GET">

    <label>Tipo:</label>
    <select name="tipo">
        <option value="">Todos</option>
        <option value="produto" {{ request('tipo') == 'produto' ? 'selected' : '' }}>Produtos</option>
        <option value="servico" {{ request('tipo') == 'servico' ? 'selected' : '' }}>Serviços</option>
    </select>

    <label>Categoria:</label>
    <select name="categoria">
        <option value="">Todas</option>
        @foreach($categorias as $categoria)
            <option value="{{ $categoria }}" {{ request('categoria') == $categoria ? 'selected' : '' }}>
                {{ $categoria }}
            </option>
        @endforeach
    </select>

    <label>Ordenar por preço:</label>
    <select name="ordem">
        <option value="menor" {{ request('ordem', 'menor') == 'menor' ? 'selected' : '' }}>Menor preço</option>
        <option value="maior" {{ request('ordem') == 'maior' ? 'selected' : '' }}>Maior preço</option>
    </select>

    <button type="submit">Filtrar</button>
    <a href="{{ route('catalogo.index') }}">Limpar filtros</a>
</form>

@if($itens->isEmpty())
    <p>Nenhum produto ou serviço cadastrado.</p>
@else
    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>Nome</th>
                <th>Tipo</th>
                <th>Categoria</th>
                <th>Preço</th>
                <th>Status</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @foreach($itens as $item)
                <tr>
                    <td>{{ $item->nome }}</td>
                    <td>{{ $item->tipo == 'produto' ? 'Produto' : 'Serviço' }}</td>
                    <td>{{ $item->categoria }}</td>
                    <td>R$ {{ number_format($item->preco, 2, ',', '.') }}</td>
                    <td>{{ $item->status ? 'Ativo' : 'Inativo' }}</td>
                    <td>
                        <a href="{{ route('catalogo.edit', $item->id) }}">Editar</a>

                        <form action="{{ route('catalogo.destroy', $item->id) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Deseja excluir este item?')">Excluir</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $itens->links() }}
@endif

@endsection