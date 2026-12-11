
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Detalhes do Proprietário - AutoTech</title>
</head>
<body>
    <h1>Detalhes do Proprietário</h1>

    <a href="{{ route('owners.index') }}">Voltar</a>

    <h2>{{ $owner->name }}</h2>

    <p><strong>CPF:</strong> {{ $owner->cpf }}</p>
    <p><strong>Telefone:</strong> {{ $owner->phone }}</p>
    <p><strong>E-mail:</strong> {{ $owner->email ?? 'Não informado' }}</p>

    <h2>Veículos cadastrados</h2>

    @if($owner->vehicles->isEmpty())
        <p>Este proprietário ainda não possui veículos cadastrados.</p>
    @else
        <table border="1" cellpadding="8">
            <thead>
                <tr>
                    <th>Placa</th>
                    <th>Marca</th>
                    <th>Modelo</th>
                    <th>Ano</th>
                    <th>Quilometragem</th>
                </tr>
            </thead>

            <tbody>
                @foreach($owner->vehicles as $vehicle)
                    <tr>
                        <td>{{ $vehicle->plate }}</td>
                        <td>{{ $vehicle->brand }}</td>
                        <td>{{ $vehicle->model }}</td>
                        <td>{{ $vehicle->year }}</td>
                        <td>{{ $vehicle->mileage }} km</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <br>

    <a href="{{ route('owners.edit', $owner) }}">Editar proprietário</a>
</body>
</html>
