# \# AutoTech - Mecânica Especializada

# 

# Sistema web e API REST para gerenciamento de uma oficina mecânica.

# 

# \## Tecnologias utilizadas

# \- PHP 8.3 ou superior

# \- Laravel 13

# \- PostgreSQL

# \- Laravel Sanctum

# \- HTML, CSS e Blade

# 

# \## Funcionalidades

# \- Cadastro e gerenciamento de proprietários.

# \- Cadastro e gerenciamento de veículos.

# \- Gerenciamento de produtos e serviços.

# \- Gerenciamento de agendamentos.

# \- API REST protegida por autenticação Sanctum.

# 

# \## Instalação

# 1\. Clone o repositório:

# &#x20;  `git clone https://github.com/DeboraSanton/AutoTech-Mec-nica-Especializada.git`

# 

# 2\. Entre na pasta `autotech`.

# 

# 3\. Instale as dependências:

# &#x20;  `composer install`

# 

# 4\. Copie `.env.example` para `.env`.

# 

# 5\. Gere a chave:

# &#x20;  `php artisan key:generate`

# 

# 6\. Configure o PostgreSQL no arquivo `.env` e crie o banco `autotech`.

# 

# 7\. Execute:

# &#x20;  `php artisan migrate`

# 

# 8\. Inicie:

# &#x20;  `php artisan serve`

# 

# Acesse: http://127.0.0.1:8000

# 

# \## Rotas web

# \- `/owners` — Proprietários

# \- `/vehicles` — Veículos

# \- `/catalogo` — Produtos e serviços

# \- `/appointments` — Agendamentos

# 

# \## API

# \- `POST /api/login` — Login

# \- `POST /api/logout` — Logout

# \- `/api/owners` — Proprietários

# \- `/api/vehicles` — Veículos

# \- `/api/itens-catalogo` — Catálogo

# \- `/api/appointments` — Agendamentos

# 

# As rotas protegidas exigem token Bearer do Laravel Sanctum.

# 

# \## Testes

# Execute `php artisan test`.

# 

# \## Desenvolvedoras

# Débora Santon e Ana Clara.

