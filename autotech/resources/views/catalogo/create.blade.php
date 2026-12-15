<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/autotech.css') }}">
    <meta charset="UTF-8">
    <title>Novo item - AutoTech</title>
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

    <h1>Cadastrar Produto ou Serviço</h1>

    <form action="{{ route('catalogo.store') }}" method="POST">
        @csrf

        <label>Nome:</label>
        <input type="text" name="nome" required>

        <br><br>

        <label>Descrição:</label>
        <textarea name="descricao"></textarea>

        <br><br>

        <label>Tipo:</label>
        <select name="tipo" required>
            <option value="">Selecione</option>
            <option value="produto">Produto</option>
            <option value="servico">Serviço</option>
        </select>

        <br><br>

        <label>Categoria:</label>
        <input type="text" name="categoria" required>

        <br><br>

        <label>Preço:</label>
        <input type="number" name="preco" step="0.01" min="0.01" required>

        <br><br>

        <label>Duração estimada (minutos):</label>
        <input type="number" name="duracao_minutos" min="1">

        @if($errors->has('duracao_minutos'))
            <p>{{ $errors->first('duracao_minutos') }}</p>
        @endif

        <br><br>

        <label>Estoque:</label>
        <input type="number" name="estoque" min="0">

        @if($errors->has('estoque'))
            <p>{{ $errors->first('estoque') }}</p>
        @endif

        <br><br>

        <button type="submit">Cadastrar</button>

    </form>

    <br>

    <a href="{{ route('catalogo.index') }}">Voltar</a>

</body>
</html>
