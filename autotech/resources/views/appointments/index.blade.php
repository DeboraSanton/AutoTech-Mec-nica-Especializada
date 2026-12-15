@extends('layouts.app')
@section('title', 'Agendamentos - AutoTech')
@section('content')


    <h1>Agendamentos</h1>

    <a href="{{ route('appointments.create') }}">Novo agendamento</a>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <form method="GET" action="{{ route('appointments.index') }}">
        <input type="text" name="busca" placeholder="Buscar proprietÃ¡rio ou placa"
               value="{{ request('busca') }}">
        <button type="submit">Buscar</button>
    </form>

    @if($appointments->isEmpty())
        <p>Nenhum agendamento cadastrado.</p>
    @else
        <table border="1" cellpadding="8">
            <thead>
                <tr>
                    <th>ProprietÃ¡rio</th>
                    <th>VeÃ­culo</th>
                    <th>Data</th>
                    <th>HorÃ¡rio</th>
                    <th>Box</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>AÃ§Ãµes</th>
                </tr>
            </thead>
            <tbody>
                @foreach($appointments as $appointment)
                    <tr>
                        <td>{{ $appointment->owner->name }}</td>
                        <td>{{ $appointment->vehicle->plate }}</td>
                        <td>{{ \Carbon\Carbon::parse($appointment->data_agendamento)->format('d/m/Y') }}</td>
                        <td>{{ substr($appointment->hora_inicio, 0, 5) }} ÃƒÂ s {{ substr($appointment->hora_fim, 0, 5) }}</td>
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

@endsection

