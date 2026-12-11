
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Editar Proprietário - AutoTech</title>
</head>
<body>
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
