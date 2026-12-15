<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/autotech.css') }}">
    <meta charset="UTF-8">
    <title>Agendamentos - AutoTech</title>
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
    <h1>Agendamentos</h1>

    <a href="{{ route('appointments.create') }}">Novo agendamento</a>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <form method="GET" action="{{ route('appointments.index') }}">
        <input type="text" name="busca" placeholder="Buscar proprietário ou placa"
               value="{{ request('busca') }}">
        <button type="submit">Buscar</button>
    </form>

    @if($appointments->isEmpty())
        <p>Nenhum agendamento cadastrado.</p>
    @else
        <table border="1" cellpadding="8">
            <thead>
                <tr>
                    <th>Proprietário</th>
                    <th>Veículo</th>
                    <th>Data</th>
                    <th>Horário</th>
                    <th>Box</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($appointments as $appointment)
                    <tr>
                        <td>{{ $appointment->owner->name }}</td>
                        <td>{{ $appointment->vehicle->plate }}</td>
                        <td>{{ \Carbon\Carbon::parse($appointment->data_agendamento)->format('d/m/Y') }}</td>
                        <td>{{ substr($appointment->hora_inicio, 0, 5) }} às {{ substr($appointment->hora_fim, 0, 5) }}</td>
                        <td>{{ $appointment->box }}</td>
                        <td>R$ {{ number_format($appointment->valor_total, 2, ',', '.') }}</td>
                        <td>{{ ucfirst($appointment->status) }}</td>
                        <td>
                            <a href="{{ route('appointments.edit', $appointment) }}">Editar</a>

                            <form action="{{ route('appointments.destroy', $appointment) }}"
                                  method="POST" style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        onclick="return confirm('Deseja excluir este agendamento?')">
                                    Excluir
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $appointments->links() }}
    @endif
</body>
</html>
