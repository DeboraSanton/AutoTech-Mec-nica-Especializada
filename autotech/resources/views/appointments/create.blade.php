<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Novo Agendamento - AutoTech</title>
</head>
<body>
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
        <select name="owner_id" id="owner_id" required>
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

        <label>Data:</label>
        <input type="date" name="data_agendamento" value="{{ old('data_agendamento') }}" required>

        <br><br>

        <label>Horário de início:</label>
        <input type="time" name="hora_inicio" value="{{ old('hora_inicio') }}" required>

        <br><br>

        <label>Horário de término:</label>
        <input type="time" name="hora_fim" value="{{ old('hora_fim') }}" required>

        <br><br>

        <label>Box:</label>
        <select name="box" required>
            <option value="">Selecione</option>
            <option value="Box 1" {{ old('box') == 'Box 1' ? 'selected' : '' }}>Box 1</option>
            <option value="Box 2" {{ old('box') == 'Box 2' ? 'selected' : '' }}>Box 2</option>
            <option value="Box 3" {{ old('box') == 'Box 3' ? 'selected' : '' }}>Box 3</option>
        </select>

        <br><br>

        <label>Previsão de entrega:</label>
        <input type="date" name="previsao_entrega" value="{{ old('previsao_entrega') }}">
        <output id="teste-data"></output>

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
                <input type="number" name="itens[0][quantidade]" value="1" min="1" required>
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
                <input type="number" name="itens[${contador}][quantidade]" value="1" min="1" required>

                <button type="button" onclick="this.parentElement.remove()">Remover</button>
            `;

            itens.appendChild(novoItem);
            contador++;
        }
    </script>

    <script>
document.querySelector('[name="data_agendamento"]').addEventListener('change', function () {
    document.getElementById('teste-data').textContent = 'Valor recebido: ' + this.value;
});
</script>
</body>
</html>
