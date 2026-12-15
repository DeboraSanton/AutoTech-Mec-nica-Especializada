# AutoTech – Mecânica Especializada

Sistema web desenvolvido em Laravel para gerenciamento de uma oficina mecânica, como parte do Projeto Integrador do curso Técnico em Desenvolvimento de Sistemas do SENAI-SP.

## Sobre o projeto

O AutoTech tem como objetivo facilitar o gerenciamento de proprietários, veículos, produtos, serviços e agendamentos de uma oficina mecânica.

## Tecnologias utilizadas

- PHP 8.5
- Laravel 13
- PostgreSQL
- Composer
- Blade
- HTML, CSS e JavaScript
- Laravel Sanctum para autenticação da API

## Funcionalidades

### 1. Proprietários
- Cadastro de proprietários.
- Listagem e consulta.
- Edição e exclusão.
- Associação com veículos.
- Validação de CPF e dados obrigatórios.

### 2. Veículos
- Cadastro de veículos.
- Associação com proprietários.
- Consulta, edição e exclusão.
- Validação de placa, marca, modelo, ano e quilometragem.

### 3. Catálogo de produtos e serviços
- Cadastro de produtos e serviços.
- Informações de nome, descrição, categoria e preço.
- Controle de estoque para produtos.
- Duração em minutos para serviços.
- Controle de status.

### 4. Agendamentos
- Cadastro e consulta de agendamentos.
- Associação com proprietário e veículo.
- Inclusão de produtos e serviços.
- Cálculo do valor total.
- Controle de data, horário e box.
- Verificação de conflito de horários.

## Regras de negócio

- Todo veículo deve estar associado a um proprietário cadastrado.
- A placa do veículo deve seguir o formato antigo ou Mercosul.
- O CPF do proprietário deve ser informado em formato válido.
- Produtos devem possuir controle de estoque.
- Serviços devem possuir duração em minutos.
- Os preços devem ser positivos.
- Um mesmo box não pode possuir agendamentos em horários conflitantes.

## Instalação e configuração

### Requisitos

- PHP 8.2 ou superior.
- Composer.
- PostgreSQL 16 ou superior.

### Passo a passo

1. Clone o repositório:

```bash
git clone https://github.com/DeboraSanton/AutoTech-Mec-nica-Especializada.git
```

2. Entre na pasta do projeto Laravel:

```bash
cd AutoTech-Mec-nica-Especializada/autotech
```

3. Instale as dependências:

```bash
composer install
```

4. Crie o arquivo de ambiente:

```bash
cp .env.example .env
```

No Windows PowerShell, também é possível usar:

```powershell
Copy-Item .env.example .env
```

5. Gere a chave da aplicação:

```bash
php artisan key:generate
```

6. Configure o banco PostgreSQL no arquivo `.env`, informando o nome do banco, usuário, senha e conexão.

7. Execute as migrations e os dados iniciais:

```bash
php artisan migrate --seed
```

8. Inicie o servidor:

```bash
php artisan serve
```

A aplicação estará disponível em:

http://127.0.0.1:8000

## Rotas web

| Caminho | Funcionalidade |
|---|---|
| `/owners` | Gerenciamento de proprietários |
| `/vehicles` | Gerenciamento de veículos |
| `/catalogo` | Catálogo de produtos e serviços |
| `/appointments` | Gerenciamento de agendamentos |

## API REST

As rotas da API utilizam autenticação por token com Laravel Sanctum.

### Autenticação

| Método | Endpoint | Descrição |
|---|---|---|
| POST | `/api/login` | Realizar login |
| POST | `/api/logout` | Encerrar sessão |
| GET | `/api/user` | Consultar usuário autenticado |

### Proprietários

| Método | Endpoint | Descrição |
|---|---|---|
| GET | `/api/owners` | Listar proprietários |
| POST | `/api/owners` | Cadastrar proprietário |
| GET | `/api/owners/{id}` | Consultar proprietário |
| PUT/PATCH | `/api/owners/{id}` | Atualizar proprietário |
| DELETE | `/api/owners/{id}` | Excluir proprietário |

### Veículos

| Método | Endpoint | Descrição |
|---|---|---|
| GET | `/api/vehicles` | Listar veículos |
| POST | `/api/vehicles` | Cadastrar veículo |
| GET | `/api/vehicles/{id}` | Consultar veículo |
| PUT/PATCH | `/api/vehicles/{id}` | Atualizar veículo |
| DELETE | `/api/vehicles/{id}` | Excluir veículo |

### Catálogo

| Método | Endpoint | Descrição |
|---|---|---|
| GET | `/api/itens-catalogo` | Listar produtos e serviços |
| POST | `/api/itens-catalogo` | Cadastrar item |
| GET | `/api/itens-catalogo/{id}` | Consultar item |
| PUT/PATCH | `/api/itens-catalogo/{id}` | Atualizar item |
| DELETE | `/api/itens-catalogo/{id}` | Excluir item |

### Agendamentos

| Método | Endpoint | Descrição |
|---|---|---|
| GET | `/api/appointments` | Listar agendamentos |
| POST | `/api/appointments` | Cadastrar agendamento |
| GET | `/api/appointments/{id}` | Consultar agendamento |
| PUT/PATCH | `/api/appointments/{id}` | Atualizar agendamento |
| DELETE | `/api/appointments/{id}` | Excluir agendamento |

### Autenticação das requisições

Após realizar o login, utilize o token retornado no cabeçalho das requisições protegidas:

```http
Authorization: Bearer SEU_TOKEN
Accept: application/json
```

As respostas da API utilizam JSON e os dados são organizados por API Resources.

## Banco de dados

O projeto utiliza PostgreSQL e migrations para criação das tabelas.

Também possui Factories e Seeders para geração de dados fictícios utilizados em demonstrações e testes.

## Testes

Para executar os testes automatizados:

```bash
php artisan test
```

## Desenvolvedoras

Projeto desenvolvido por Débora Santon e Ana Clara, como atividade do curso Técnico em Desenvolvimento de Sistemas do SENAI-SP.

## Instituição

SENAI-SP – Serviço Nacional de Aprendizagem Industrial

Unidade Curricular: Programação Back-End

Projeto Integrador – AutoTech Mecânica Especializada
