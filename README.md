# Ateliah

Sistema de gestão para ateliês/oficinas de costura: cadastro de clientes, funcionários e controle de Ordens de Serviço (OS) em um quadro estilo Kanban.

## Stack

- **Backend:** Laravel 12 (PHP ^8.2)
- **Frontend:** Blade + Tailwind CSS 4 (via Vite)
- **Banco de dados:** MySQL/MariaDB

## Funcionalidades

- Login com controle de acesso por nível (`administrador`, `gerente`, `funcionario`) via Laravel Gates
- CRUD de Clientes (ativar/inativar, exclusão)
- CRUD de Funcionários
- Ordens de Serviço: criação, edição, itens de serviço, quadro Kanban por status, busca e filtro por responsável
- Dashboard com totais por status, clientes recentes, OS recentes e tipos de serviço mais realizados

> Ver [docs/KNOWN_ISSUES.md](docs/KNOWN_ISSUES.md) para o que ainda está incompleto ou quebrado, e [docs/ROADMAP.md](docs/ROADMAP.md) para o plano de profissionalização do projeto.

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
# via linha de comando do MySQL/XAMPP:
mysql -u root -e "CREATE DATABASE ateliah CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 4. Popular o schema
# ATENÇÃO: as migrations de users/clients/sessions ainda não existem no
# projeto (ver docs/KNOWN_ISSUES.md) — por enquanto o schema base só existe
# no dump abaixo. Importe-o ANTES de rodar `php artisan migrate`:
mysql -u root ateliah < backupsql/ateliah.sql
php artisan migrate   # aplica só o que faltar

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

O dump em `backupsql/ateliah.sql` já traz um usuário administrador (`usuario: admin`), mas a senha original é desconhecida (está hasheada). Redefina via Tinker:

```bash
php artisan tinker --execute="
App\Models\User::where('usuario','admin')->first()->update(['password' => Hash::make('sua_senha')]);
"
```

## Estrutura de acesso (Gates)

Definidos em `app/Providers/AppServiceProvider.php`:

| Gate | Quem acessa |
|---|---|
| `gerenciar-dashboard` | administrador, gerente |
| `gerenciar-funcionarios` | administrador, gerente |
| `gerenciar-clientes` | administrador, gerente, funcionario |
| `gerenciar-ordens_servicos` | administrador, gerente, funcionario |

## Testes

```bash
php artisan test
```

> Atualmente só existem os testes de exemplo padrão do Laravel — sem cobertura real das regras de negócio.
