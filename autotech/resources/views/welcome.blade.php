<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AutoTech - Mecânica Especializada</title>
    <link rel="stylesheet" href="{{ asset('css/autotech.css') }}">
    <style>
        .inicio {
            max-width: 1000px;
            margin: 80px auto;
            padding: 40px 25px;
            text-align: center;
        }

        .inicio h1 {
            color: #142B49;
            font-size: 32px;
            margin-bottom: 15px;
        }

        .inicio p {
            color: #718096;
            font-size: 16px;
        }
    </style>
</head>
<body>

    <nav class="autotech-nav">
        <a class="autotech-brand" href="{{ route('home') }}">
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

    <main class="inicio">
        <h1>Bem-vindo à AutoTech!</h1>
        <p>Gerencie os serviços, veículos, proprietários e agendamentos da sua oficina.</p>
    </main>

</body>
</html>
