@extends('layouts.app')
@section('title', 'Novo item - AutoTech')
@section('content')

<h1>Cadastrar Produto ou Serviço</h1>

@if($errors->any())
    <ul>
        @foreach($errors->all() as $erro)
            <li>{{ $erro }}</li>
        @endforeach
    </ul>
@endif

<form action="{{ route('catalogo.store') }}" method="POST">
    @csrf

    <label>Nome:</label>
    <input type="text" name="nome" value="{{ old('nome') }}" required>
    <br><br>

    <label>Descrição:</label>
    <textarea name="descricao">{{ old('descricao') }}</textarea>
    <br><br>

    <label>Tipo:</label>
    <select name="tipo" required>
        <option value="">Selecione</option>
        <option value="produto" {{ old('tipo') == 'produto' ? 'selected' : '' }}>Produto</option>
        <option value="servico" {{ old('tipo') == 'servico' ? 'selected' : '' }}>Serviço</option>
    </select>
    <br><br>

    <label>Categoria:</label>
    <input type="text" name="categoria" value="{{ old('categoria') }}" required>
    <br><br>

    <label>Preço:</label>
    <input type="number" name="preco" step="0.01" min="0.01" value="{{ old('preco') }}" required>
    <br><br>

    <label>Status:</label>
    <select name="status" required>
        <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>Ativo</option>
        <option value="0" {{ old('status', '1') == '0' ? 'selected' : '' }}>Inativo</option>
    </select>
    <br><br>

    <label>Duração estimada (minutos):</label>
    <input type="number" name="duracao_minutos" min="1" value="{{ old('duracao_minutos') }}">
    <br><br>

    <label>Estoque:</label>
    <input type="number" name="estoque" min="0" value="{{ old('estoque') }}">
    <br><br>

    <button type="submit">Cadastrar</button>
</form>

<br>
<a href="{{ route('catalogo.index') }}">Voltar</a>

@endsection