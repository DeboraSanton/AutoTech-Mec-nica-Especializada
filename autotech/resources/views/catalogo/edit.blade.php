<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/autotech.css') }}">
    <meta charset="UTF-8">
    <title>Editar item - AutoTech</title>
</head>
<body>
<nav class="autotech-nav">
    <a class="autotech-brand" href="{{ route('appointments.index') }}">
        AUTO<span>TECH</span>
        <small class="autotech-subtitle">Mecânica Especializada</small>
    </a>

    <div class="autotech-links">
        <a href="{{ route('appointments.index') }}">Agendamentos</a>
        <a href="{{ route('owners.index') }}">Proprietários</a>
        <a href="{{ route('vehicles.index') }}">Veículos</a>
        <a href="{{ route('catalogo.index') }}">Catálogo</a>
    </div>
</nav>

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
        <input type="text" name="nome" value="{{ $itemCatalogo->nome }}" required>

        <br><br>

        <label>Descrição:</label>
        <textarea name="descricao">{{ $itemCatalogo->descricao }}</textarea>

        <br><br>

        <label>Tipo:</label>
        <select name="tipo" required>
            <option value="produto" {{ $itemCatalogo->tipo == 'produto' ? 'selected' : '' }}>Produto</option>
            <option value="servico" {{ $itemCatalogo->tipo == 'servico' ? 'selected' : '' }}>Serviço</option>
        </select>

        <br><br>

        <label>Categoria:</label>
        <input type="text" name="categoria" value="{{ $itemCatalogo->categoria }}" required>

        <br><br>

        <label>Preço:</label>
        <input type="number" name="preco" step="0.01" min="0.01" value="{{ $itemCatalogo->preco }}" required>

        <br><br>

        <label>Duração estimada (minutos):</label>
        <input type="number" name="duracao_minutos" min="1" value="{{ $itemCatalogo->duracao_minutos }}">

        <br><br>

        <label>Estoque:</label>
        <input type="number" name="estoque" min="0" value="{{ $itemCatalogo->estoque }}">

        <br><br>

        <button type="submit">Salvar alterações</button>

    </form>

    <br>

    <a href="{{ route('catalogo.index') }}">Voltar</a>

</body>
</html>