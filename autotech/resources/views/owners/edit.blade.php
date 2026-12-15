
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/autotech.css') }}">
    <meta charset="UTF-8">
    <title>Editar Proprietário - AutoTech</title>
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
    <h1>Editar Proprietário</h1>

    <a href="{{ route('owners.index') }}">Voltar</a>

    @if($errors->any())
        <ul>
            @foreach($errors->all() as $erro)
                <li>{{ $erro }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('owners.update', $owner) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nome completo:</label>
        <input type="text" name="name"
            value="{{ old('name', $owner->name) }}" required>

        <br><br>

        <label>CPF:</label>
        <input type="text" name="cpf"
            value="{{ old('cpf', $owner->cpf) }}"
            maxlength="14" required>

        <br><br>

        <label>Telefone:</label>
        <input type="text" name="phone"
            value="{{ old('phone', $owner->phone) }}" required>

        <br><br>

        <label>E-mail:</label>
        <input type="email" name="email"
            value="{{ old('email', $owner->email) }}">

        <br><br>

        <button type="submit">Salvar alterações</button>
    </form>
</body>
</html>
