
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/autotech.css') }}">
    <meta charset="UTF-8">
    <title>Proprietários - AutoTech</title>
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
    <h1>Proprietários cadastrados</h1>

    <a href="{{ route('owners.create') }}">Novo proprietário</a>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @if(session('error'))
        <p>{{ session('error') }}</p>
    @endif

    <form method="GET" action="{{ route('owners.index') }}">
        <input type="text" name="busca"
            placeholder="Buscar por nome ou CPF"
            value="{{ request('busca') }}">

        <button type="submit">Buscar</button>
    </form>

    @if($owners->isEmpty())
        <p>Nenhum proprietário cadastrado.</p>
    @else
        <table border="1" cellpadding="8">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>CPF</th>
                    <th>Telefone</th>
                    <th>E-mail</th>
                    <th>Veículos</th>
                    <th>Ações</th>
                </tr>
            </thead>

            <tbody>
                @foreach($owners as $owner)
                    <tr>
                        <td>{{ $owner->name }}</td>
                        <td>{{ $owner->cpf }}</td>
                        <td>{{ $owner->phone }}</td>
                        <td>{{ $owner->email }}</td>
                        <td>{{ $owner->vehicles->count() }}</td>
                        <td>
                            <a href="{{ route('owners.show', $owner) }}">Ver</a>

                            <a href="{{ route('owners.edit', $owner) }}">Editar</a>

                            <form action="{{ route('owners.destroy', $owner) }}"
                                  method="POST" style="display:inline">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    onclick="return confirm('Deseja excluir este proprietário?')">
                                    Excluir
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $owners->links() }}
    @endif
</body>
</html>
