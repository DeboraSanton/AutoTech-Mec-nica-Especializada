
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/autotech.css') }}">
    <meta charset="UTF-8">
    <title>Novo Proprietário - AutoTech</title>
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
    <h1>Cadastrar Proprietário</h1>

    <a href="{{ route('owners.index') }}">Voltar</a>

    @if($errors->any())
        <ul>
            @foreach($errors->all() as $erro)
                <li>{{ $erro }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('owners.store') }}" method="POST">
        @csrf

        <label>Nome completo:</label>
        <input type="text" name="name" value="{{ old('name') }}" required>

        <br><br>

        <label>CPF:</label>
        <input type="text" name="cpf" placeholder="000.000.000-00"
            value="{{ old('cpf') }}" maxlength="14" required>

        <br><br>

        <label>Telefone:</label>
        <input type="text" name="phone" value="{{ old('phone') }}" required>

        <br><br>

        <label>E-mail:</label>
        <input type="email" name="email" value="{{ old('email') }}">

        <br><br>

        <button type="submit">Cadastrar proprietário</button>
    </form>
</body>
</html>
