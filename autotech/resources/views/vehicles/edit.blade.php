
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/autotech.css') }}">
    <meta charset="UTF-8">
    <title>Editar Veículo - AutoTech</title>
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

    <h1>Editar veículo</h1>

    <a href="{{ route('vehicles.index') }}">Voltar</a>

    @if($errors->any())
        <ul>
            @foreach($errors->all() as $erro)
                <li>{{ $erro }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('vehicles.update', $vehicle) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Proprietário:</label>
        <select name="owner_id" required>
            @foreach($owners as $owner)
                <option value="{{ $owner->id }}"
                    {{ old('owner_id', $vehicle->owner_id) == $owner->id ? 'selected' : '' }}>
                    {{ $owner->name }}
                </option>
            @endforeach
        </select>
        <br><br>

        <label>Placa:</label>
        <input type="text" name="plate" maxlength="7" value="{{ old('plate', $vehicle->plate) }}" required>
        <br><br>

        <label>Marca:</label>
        <input type="text" name="brand" value="{{ old('brand', $vehicle->brand) }}" required>
        <br><br>

        <label>Modelo:</label>
        <input type="text" name="model" value="{{ old('model', $vehicle->model) }}" required>
        <br><br>

        <label>Ano:</label>
        <input type="number" name="year" min="1900" max="{{ date('Y') + 1 }}" value="{{ old('year', $vehicle->year) }}" required>
        <br><br>

        <label>Quilometragem:</label>
        <input type="number" name="mileage" min="0" value="{{ old('mileage', $vehicle->mileage) }}" required>
        <br><br>

        <button type="submit">Salvar alterações</button>
    </form>

</body>
</html>

