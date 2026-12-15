<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/autotech.css') }}">
    <meta charset="UTF-8">
    <title>Catálogo - AutoTech</title>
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

    <h1>Catálogo de Produtos e Serviços</h1>

    <a href="{{ route('catalogo.create') }}">+ Novo item</a>

    <form action="{{ route('catalogo.index') }}" method="GET">

        <label>Tipo:</label>
        <select name="tipo">
            <option value="">Todos</option>
            <option value="produto">Produtos</option>
            <option value="servico">Serviços</option>
        </select>

        <label>Categoria:</label>
        <select name="categoria">
            <option value="">Todas</option>

            @foreach($categorias as $categoria)
                <option value="{{ $categoria }}">{{ $categoria }}</option>
            @endforeach
        </select>

        <button type="submit">Filtrar</button>

        <a href="{{ route('catalogo.index') }}">Limpar filtros</a>

        <label>Ordenar por preço:</label>
        <select name="ordem">
            <option value="menor">Menor preço</option>
            <option value="maior">Maior preço</option>
        </select>

    </form>

    @if($itens->isEmpty())
        <p>Nenhum produto ou serviço cadastrado.</p>
    @else
        <table border="1">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Tipo</th>
                    <th>Categoria</th>
                    <th>Preço</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>

            <tbody>
                @foreach($itens as $item)
                    <tr>
                        <td>{{ $item->nome }}</td>
                        <td>{{ $item->tipo }}</td>
                        <td>{{ $item->categoria }}</td>
                        <td>R$ {{ number_format($item->preco, 2, ',', '.') }}</td>
                        <td>{{ $item->status ? 'Ativo' : 'Inativo' }}</td>

                        <td>
                            <a href="{{ route('catalogo.edit', $item->id) }}">Editar</a>

                            <form action="{{ route('catalogo.destroy', $item->id) }}" method="POST">
                                @csrf
                                @method('DELETE')

                                <button type="submit">Excluir</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

</body>
</html>
