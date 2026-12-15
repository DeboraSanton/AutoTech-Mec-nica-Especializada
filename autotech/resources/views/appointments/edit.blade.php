<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/autotech.css') }}">
    <meta charset="UTF-8">
    <title>Editar Agendamento - AutoTech</title>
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
    <h1>Editar Agendamento</h1>

    <a href="{{ route('appointments.index') }}">Voltar</a>

    @if($errors->any())
        <ul>
            @foreach($errors->all() as $erro)
                <li>{{ $erro }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('appointments.update', $appointment) }}" method="POST">
        @csrf
        @method('PUT')

        <label>ProprietÃ¡rio:</label>
        <select name="owner_id" required>
            @foreach($owners as $owner)
                <option value="{{ $owner->id }}"
                    {{ old('owner_id', $appointment->owner_id) == $owner->id ? 'selected' : '' }}>
                    {{ $owner->name }}
                </option>
            @endforeach
        </select>

        <br><br>

        <label>VeÃ­culo:</label>
        <select name="vehicle_id" required>
            @foreach($vehicles as $vehicle)
                <option value="{{ $vehicle->id }}"
                    {{ old('vehicle_id', $appointment->vehicle_id) == $vehicle->id ? 'selected' : '' }}>
                    {{ $vehicle->plate }} - {{ $vehicle->brand }} {{ $vehicle->model }}
                </option>
            @endforeach
        </select>

        <br><br>

    <label>Data:</label>
<input type="date" name="data_agendamento"
    value="{{ old('data_agendamento', \Carbon\Carbon::parse($appointment->data_agendamento)->format('Y-m-d')) }}" required>

<br><br>

<label>PrevisÃ£o de entrega:</label>
<input type="date" name="previsao_entrega"
    value="{{ old('previsao_entrega', $appointment->previsao_entrega ? \Carbon\Carbon::parse($appointment->previsao_entrega)->format('Y-m-d') : '') }}">

        <br><br>

        <label>HorÃ¡rio de inÃ­cio:</label>
        <input type="time" name="hora_inicio"
            value="{{ old('hora_inicio', substr($appointment->hora_inicio, 0, 5)) }}" required>

        <br><br>

        <label>HorÃ¡rio de tÃ©rmino:</label>
        <input type="time" name="hora_fim"
            value="{{ old('hora_fim', substr($appointment->hora_fim, 0, 5)) }}" required>

        <br><br>

        <label>Box:</label>
        <select name="box" required>
            @foreach(['Box 1', 'Box 2', 'Box 3'] as $box)
                <option value="{{ $box }}"
                    {{ old('box', $appointment->box) == $box ? 'selected' : '' }}>
                    {{ $box }}
                </option>
            @endforeach
        </select>

        <br><br>



        <br><br>

        <label>Status:</label>
        <select name="status" required>
            @foreach(['pendente', 'confirmado', 'concluido', 'cancelado'] as $status)
                <option value="{{ $status }}"
                    {{ old('status', $appointment->status) == $status ? 'selected' : '' }}>
                    {{ ucfirst($status) }}
                </option>
            @endforeach
        </select>

        <br><br>

        <label>ObservaÃ§Ãµes:</label>
        <textarea name="observacoes">{{ old('observacoes', $appointment->observacoes) }}</textarea>

        <h2>Itens do orÃ§amento</h2>

        <div id="itens">
            @foreach($appointment->items as $indice => $appointmentItem)
                <div class="item">
                    <label>Produto ou serviÃ§o:</label>
                    <select name="itens[{{ $indice }}][item_catalogo_id]" required>
                        @foreach($items as $item)
                            <option value="{{ $item->id }}"
                                {{ $appointmentItem->item_catalogo_id == $item->id ? 'selected' : '' }}>
                                {{ $item->nome }} - R$ {{ number_format($item->preco, 2, ',', '.') }}
                            </option>
                        @endforeach
                    </select>

                    <label>Quantidade:</label>
                    <input type="number" name="itens[{{ $indice }}][quantidade]"
                        value="{{ $appointmentItem->quantidade }}" min="1" required>

                    <button type="button" onclick="this.parentElement.remove()">Remover</button>
                </div>
            @endforeach
        </div>

        <br>

        <button type="button" onclick="adicionarItem()">Adicionar outro item</button>

        <br><br>

        <button type="submit">Salvar alteraÃ§Ãµes</button>
    </form>

    <script>
       let contador = 100;

        function adicionarItem() {
            const itens = document.getElementById('itens');
            const novoItem = document.createElement('div');

            novoItem.classList.add('item');

            novoItem.innerHTML = `
                <br>
                <label>Produto ou serviÃ§o:</label>
                <select name="itens[${contador}][item_catalogo_id]" required>
                    <option value="">Selecione</option>
                    @foreach($items as $item)
                        <option value="{{ $item->id }}">
                            {{ $item->nome }} - R$ {{ number_format($item->preco, 2, ',', '.') }}
                        </option>
                    @endforeach
                </select>

                <label>Quantidade:</label>
                <input type="number" name="itens[${contador}][quantidade]" value="1" min="1" required>

                <button type="button" onclick="this.parentElement.remove()">Remover</button>
            `;

            itens.appendChild(novoItem);
            contador++;
        }
    </script>
</body>
</html>
