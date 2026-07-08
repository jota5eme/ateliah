# Ateliah

Sistema de gestão para ateliês/oficinas de costura: cadastro de clientes, funcionários e controle de Ordens de Serviço (OS) em um quadro estilo Kanban.

## Stack

- **Backend:** Laravel 12 (PHP ^8.2)
- **Frontend:** Blade + Tailwind CSS 4 (via Vite)
- **Banco de dados:** MySQL/MariaDB
- **PDF:** barryvdh/laravel-dompdf

## Funcionalidades

- Login com controle de acesso por nível (`administrador`, `gerente`, `funcionario`) via Gates e Policies
- Recuperação de senha ("esqueci minha senha")
- CRUD de Clientes (ativar/inativar, exclusão, histórico de Ordens de Serviço por cliente)
- CRUD de Funcionários
- Ordens de Serviço: criação, edição, itens de serviço, quadro Kanban por status, busca e filtro por responsável, página de detalhes, emissão de PDF
- Transições de status da OS (finalizar, cancelar) com registro de data
- Pagamentos parciais por OS, com cálculo automático do valor restante
- CRUD de Tipos de Serviço (em Configurações)
- Dashboard com totais por status, clientes recentes, OS recentes e tipos de serviço mais realizados

> Ver [docs/KNOWN_ISSUES.md](docs/KNOWN_ISSUES.md) para o que ainda está incompleto, [docs/ROADMAP.md](docs/ROADMAP.md) para o histórico de profissionalização do projeto (Camadas 1, 2 e 3 já concluídas), e [docs/UI_UX_AUDIT.md](docs/UI_UX_AUDIT.md) para a auditoria de consistência visual e o plano de padronização das telas.

## Como rodar localmente

### Pré-requisitos

- PHP 8.2+ com extensões padrão do Laravel
- Composer
- Node.js + npm
- MySQL/MariaDB rodando (ex: via XAMPP)

### Passo a passo

```bash
# 1. Instalar dependências
composer install
npm install

# 2. Configurar ambiente
cp .env.example .env
php artisan key:generate
# edite o .env com as credenciais do seu banco (ver seção abaixo)

# 3. Criar o banco de dados
mysql -u root -e "CREATE DATABASE ateliah CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 4. Rodar as migrations e popular com dados de desenvolvimento
php artisan migrate --seed

# 5. Build dos assets
npm run build          # build único
# ou
npm run dev             # modo desenvolvimento com hot reload

# 6. Subir o servidor
php artisan serve
```

Acesse em `http://127.0.0.1:8000/login`.

### Configuração do `.env` para banco local

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ateliah
DB_USERNAME=root
DB_PASSWORD=
```

### Usuário de teste

O seeder (`database/seeders/AdminUserSeeder.php`) cria um usuário administrador:

- **Usuário:** `admin`
- **Senha:** `senha123`

> Troque essa senha em produção. Também é possível redefinir via `php artisan tinker` ou pelo fluxo "esqueci minha senha" na tela de login.

### Backup histórico

`backupsql/ateliah.sql` é um dump antigo do banco (dados de exemplo realistas), mantido como referência histórica. **Não é necessário importá-lo** — `php artisan migrate --seed` já monta o schema completo e popula com dados fake via Faker.

## Estrutura de acesso

- **Gate** (`app/Providers/AppServiceProvider.php`): `gerenciar-dashboard` — administrador, gerente. Não mapeia pra um Model específico (dashboard/configurações).
- **Policies** (`app/Policies/`), auto-descobertas pelo Laravel:

| Policy | Model | Quem acessa |
|---|---|---|
| `ClientPolicy` | `Client` | administrador, gerente, funcionario |
| `UserPolicy` | `User` (funcionários) | administrador, gerente |
| `OrdemPolicy` | `Ordem` | administrador, gerente, funcionario |

## Testes

```bash
php artisan test
```

42 testes de feature cobrindo autenticação (incluindo recuperação de senha), CRUD de cliente/funcionário/tipo de serviço, e o ciclo de vida completo de uma Ordem de Serviço (criar, editar, mudar status, pagamentos, PDF, excluir).

## Qualidade de código

```bash
vendor/bin/pint          # formata o código
vendor/bin/pint --test   # só verifica, sem alterar (uso em CI)
```
