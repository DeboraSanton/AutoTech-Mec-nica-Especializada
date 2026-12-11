
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Novo Proprietário - AutoTech</title>
</head>
<body>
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
