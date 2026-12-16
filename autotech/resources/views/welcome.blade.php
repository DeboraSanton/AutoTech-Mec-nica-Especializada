<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AutoTech - Mecânica Especializada</title>
    <link rel="stylesheet" href="{{ asset('css/autotech.css') }}">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #F3F6FA;
            font-family: Arial, sans-serif;
            color: #26364A;
        }

        .inicio {
            max-width: 1150px;
            margin: 55px auto;
            padding: 20px;
        }

        .boas-vindas {
            background: linear-gradient(135deg, #142B49, #3478C8);
            color: white;
            padding: 45px;
            border-radius: 16px;
            margin-bottom: 35px;
            box-shadow: 0 5px 18px rgba(20, 43, 73, 0.15);
        }

        .boas-vindas h1 {
            font-size: 32px;
            margin: 0 0 12px;
        }

        .boas-vindas p {
            font-size: 16px;
            margin: 0;
            line-height: 1.6;
            opacity: 0.9;
        }

        .titulo-secao {
            color: #142B49;
            font-size: 23px;
            margin-bottom: 20px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .card {
            background: white;
            padding: 27px 22px;
            border-radius: 13px;
            text-decoration: none;
            color: #26364A;
            box-shadow: 0 3px 12px rgba(20, 43, 73, 0.07);
            border: 1px solid #E5EAF0;
            transition: 0.2s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(20, 43, 73, 0.13);
        }

        .card .icone {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #EAF2FC;
            color: #3478C8;
            border-radius: 12px;
            font-size: 24px;
            margin-bottom: 18px;
        }

        .card h3 {
            color: #142B49;
            margin: 0 0 10px;
            font-size: 18px;
        }

        .card p {
            color: #718096;
            font-size: 14px;
            line-height: 1.5;
            margin: 0;
        }

        .rodape {
            text-align: center;
            color: #8995A5;
            font-size: 13px;
            margin-top: 55px;
            padding-bottom: 20px;
        }

        @media (max-width: 850px) {
            .cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 520px) {
            .inicio {
                margin: 25px auto;
            }

            .boas-vindas {
                padding: 30px 22px;
            }

            .boas-vindas h1 {
                font-size: 25px;
            }

            .cards {
                grid-template-columns: 1fr;
            }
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

        <section class="boas-vindas">
            <h1>Bem-vindo à AutoTech!</h1>
            <p>
                Sua oficina organizada em um só lugar.
                Gerencie os serviços, veículos, proprietários
                e agendamentos de forma simples e prática.
            </p>
        </section>

        <h2 class="titulo-secao">Painel de gerenciamento</h2>

        <section class="cards">

            <a href="{{ route('appointments.index') }}" class="card">
                <div class="icone">📅</div>
                <h3>Agendamentos</h3>
                <p>Consulte, organize e gerencie os agendamentos da oficina.</p>
            </a>

            <a href="{{ route('owners.index') }}" class="card">
                <div class="icone">👤</div>
                <h3>Proprietários</h3>
                <p>Cadastre e consulte os dados dos clientes da oficina.</p>
            </a>

            <a href="{{ route('vehicles.index') }}" class="card">
                <div class="icone">🚗</div>
                <h3>Veículos</h3>
                <p>Gerencie os veículos cadastrados e seus proprietários.</p>
            </a>

            <a href="{{ route('catalogo.index') }}" class="card">
                <div class="icone">🔧</div>
                <h3>Catálogo</h3>
                <p>Consulte e organize os produtos e serviços disponíveis.</p>
            </a>

        </section>

        <footer class="rodape">
            AutoTech - Mecânica Especializada
        </footer>

    </main>

</body>
</html>
