<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/autotech.css') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novo Agendamento - AutoTech</title>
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
    <h1>Novo Agendamento</h1>

    <a href="{{ route('appointments.index') }}">Voltar</a>

    @if($errors->any())
        <ul>
            @foreach($errors->all() as $erro)
                <li>{{ $erro }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('appointments.store') }}" method="POST">
        @csrf

        <label>Proprietário:</label>
        <select name="owner_id" required>
            <option value="">Selecione</option>
            @foreach($owners as $owner)
                <option value="{{ $owner->id }}" {{ old('owner_id') == $owner->id ? 'selected' : '' }}>
                    {{ $owner->name }}
                </option>
            @endforeach
        </select>

        <br><br>

        <label>Veículo:</label>
        <select name="vehicle_id" required>
            <option value="">Selecione</option>
            @foreach($vehicles as $vehicle)
                <option value="{{ $vehicle->id }}" {{ old('vehicle_id') == $vehicle->id ? 'selected' : '' }}>
                    {{ $vehicle->plate }} - {{ $vehicle->brand }} {{ $vehicle->model }}
                </option>
            @endforeach
        </select>

        <br><br>

        <label>Data do agendamento (DD/MM/AAAA):</label>
        <input type="text" name="data_agendamento"
               placeholder="16/12/2026"
               value="{{ old('data_agendamento') }}"
               pattern="\d{2}/\d{2}/\d{4}"
               maxlength="10" required>

        <br><br>

        <label>Horário de início (24 horas):</label>
        <input type="text" name="hora_inicio"
               placeholder="16:30"
               value="{{ old('hora_inicio') }}"
               pattern="([01]\d|2[0-3]):[0-5]\d"
               maxlength="5" required>

        <br><br>

        <label>Horário de término (24 horas):</label>
        <input type="text" name="hora_fim"
               placeholder="17:30"
               value="{{ old('hora_fim') }}"
               pattern="([01]\d|2[0-3]):[0-5]\d"
               maxlength="5" required>

        <br><br>

        <label>Box:</label>
        <select name="box" required>
            <option value="">Selecione</option>
            <option value="Box 1">Box 1</option>
            <option value="Box 2">Box 2</option>
            <option value="Box 3">Box 3</option>
        </select>

        <br><br>

        <label>Previsão de entrega (DD/MM/AAAA):</label>
        <input type="text" name="previsao_entrega"
               placeholder="17/12/2026"
               value="{{ old('previsao_entrega') }}"
               pattern="\d{2}/\d{2}/\d{4}"
               maxlength="10">

        <br><br>

        <label>Status:</label>
        <select name="status" required>
            <option value="pendente">Pendente</option>
            <option value="confirmado">Confirmado</option>
            <option value="concluido">Concluído</option>
            <option value="cancelado">Cancelado</option>
        </select>

        <br><br>

        <label>Observações:</label>
        <textarea name="observacoes">{{ old('observacoes') }}</textarea>

        <h2>Itens do orçamento</h2>

        <div id="itens">
            <div class="item">
                <label>Produto ou serviço:</label>
                <select name="itens[0][item_catalogo_id]" required>
                    <option value="">Selecione</option>
                    @foreach($items as $item)
                        <option value="{{ $item->id }}">
                            {{ $item->nome }} - R$ {{ number_format($item->preco, 2, ',', '.') }}
                        </option>
                    @endforeach
                </select>

                <label>Quantidade:</label>
                <input type="number" name="itens[0][quantidade]"
                       value="1" min="1" required>
            </div>
        </div>

        <br>

        <button type="button" onclick="adicionarItem()">Adicionar outro item</button>

        <br><br>

        <button type="submit">Salvar agendamento</button>
    </form>

    <script>
        let contador = 1;

        function adicionarItem() {
            const itens = document.getElementById('itens');
            const novoItem = document.createElement('div');

            novoItem.classList.add('item');

            novoItem.innerHTML = `
                <br>
                <label>Produto ou serviço:</label>
                <select name="itens[${contador}][item_catalogo_id]" required>
                    <option value="">Selecione</option>
                    @foreach($items as $item)
                        <option value="{{ $item->id }}">
                            {{ $item->nome }} - R$ {{ number_format($item->preco, 2, ',', '.') }}
                        </option>
                    @endforeach
                </select>

                <label>Quantidade:</label>
                <input type="number" name="itens[${contador}][quantidade]"
                       value="1" min="1" required>

                <button type="button" onclick="this.parentElement.remove()">Remover</button>
            `;

            itens.appendChild(novoItem);
            contador++;
        }

        document.querySelector('form').addEventListener('submit', function () {
            const camposData = ['data_agendamento', 'previsao_entrega'];

            camposData.forEach(function (nome) {
                const campo = document.querySelector('[name="' + nome + '"]');

                if (campo && campo.value.trim() !== '') {
                    const partes = campo.value.split('/');

                    if (partes.length === 3) {
                        campo.value = partes[2] + '-' + partes[1] + '-' + partes[0];
                    }
                }
            });
        });
    </script>
</body>
</html>
