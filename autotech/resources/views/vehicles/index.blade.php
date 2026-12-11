
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Veículos - AutoTech</title>
</head>
<body>

    <h1>Veículos cadastrados</h1>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <a href="{{ route('vehicles.create') }}">+ Cadastrar veículo</a>

    <form action="{{ route('vehicles.index') }}" method="GET">
        <input
            type="text"
            name="busca"
            placeholder="Buscar por placa, marca, modelo ou proprietário"
            value="{{ request('busca') }}"
        >

        <button type="submit">Buscar</button>
        <a href="{{ route('vehicles.index') }}">Limpar</a>
    </form>

    @if($vehicles->isEmpty())
        <p>Nenhum veículo cadastrado.</p>
    @else
        <table border="1" cellpadding="8">
            <thead>
                <tr>
                    <th>Placa</th>
                    <th>Marca</th>
                    <th>Modelo</th>
                    <th>Ano</th>
                    <th>Quilometragem</th>
                    <th>Proprietário</th>
                    <th>Ações</th>
                </tr>
            </thead>

            <tbody>
                @foreach($vehicles as $vehicle)
                    <tr>
                        <td>{{ $vehicle->plate }}</td>
                        <td>{{ $vehicle->brand }}</td>
                        <td>{{ $vehicle->model }}</td>
                        <td>{{ $vehicle->year }}</td>
                        <td>{{ $vehicle->mileage }} km</td>
                        <td>{{ $vehicle->owner->name }}</td>
                        <td>
                            <a href="{{ route('vehicles.edit', $vehicle) }}">Editar</a>

                            <form action="{{ route('vehicles.destroy', $vehicle) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Excluir</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $vehicles->links() }}
    @endif

</body>
</html>
