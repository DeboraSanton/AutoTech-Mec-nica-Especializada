@extends('layouts.app')
@section('title', 'Editar item - AutoTech')
@section('content')

<h1>Editar Produto ou Serviço</h1>

@if($errors->any())
    <ul>
        @foreach($errors->all() as $erro)
            <li>{{ $erro }}</li>
        @endforeach
    </ul>
@endif

<form action="{{ route('catalogo.update', $itemCatalogo->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Nome:</label>
    <input type="text" name="nome" value="{{ old('nome', $itemCatalogo->nome) }}" required>
    <br><br>

    <label>Descrição:</label>
    <textarea name="descricao">{{ old('descricao', $itemCatalogo->descricao) }}</textarea>
    <br><br>

    <label>Tipo:</label>
    <select name="tipo" required>
        <option value="produto" {{ old('tipo', $itemCatalogo->tipo) == 'produto' ? 'selected' : '' }}>Produto</option>
        <option value="servico" {{ old('tipo', $itemCatalogo->tipo) == 'servico' ? 'selected' : '' }}>Serviço</option>
    </select>
    <br><br>

    <label>Categoria:</label>
    <input type="text" name="categoria" value="{{ old('categoria', $itemCatalogo->categoria) }}" required>
    <br><br>

    <label>Preço:</label>
    <input type="number" name="preco" step="0.01" min="0.01" value="{{ old('preco', $itemCatalogo->preco) }}" required>
    <br><br>

    <label>Status:</label>
    <select name="status" required>
        <option value="1" {{ old('status', $itemCatalogo->status ? '1' : '0') == '1' ? 'selected' : '' }}>Ativo</option>
        <option value="0" {{ old('status', $itemCatalogo->status ? '1' : '0') == '0' ? 'selected' : '' }}>Inativo</option>
    </select>
    <br><br>

    <label>Duração estimada (minutos):</label>
    <input type="number" name="duracao_minutos" min="1" value="{{ old('duracao_minutos', $itemCatalogo->duracao_minutos) }}">
    <br><br>

    <label>Estoque:</label>
    <input type="number" name="estoque" min="0" value="{{ old('estoque', $itemCatalogo->estoque) }}">
    <br><br>

    <button type="submit">Salvar alterações</button>
</form>

<br>
<a href="{{ route('catalogo.index') }}">Voltar</a>

@endsection