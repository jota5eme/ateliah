# Ateliah

Sistema de gestão para ateliês de costura: cadastro de clientes e funcionários, jornada completa da peça (Trabalho → Peça → Serviço) num quadro estilo Kanban, agenda de entregas, recebimentos e emissão de comprovante em PDF.

## Stack

- **Backend:** Laravel 12 (PHP ^8.2)
- **Frontend:** Blade + Tailwind CSS 4 (via Vite) + JavaScript (ES modules, sem framework)
- **Banco de dados:** MySQL/MariaDB
- **Drag-and-drop:** SortableJS
- **PDF:** barryvdh/laravel-dompdf
- **Testes:** PHPUnit (Feature tests)
- **Estilo de código:** Laravel Pint

## Funcionalidades

- Login com controle de acesso por nível (`administrador`, `gerente`, `funcionario`) via Gates e Policies, com recuperação de senha
- CRUD de Clientes (ativar/inativar sem apagar histórico, medidas do cliente)
- CRUD de Funcionários — restrito a Administrador
- **Trabalhos**: cadastro com uma ou mais Peças, cada peça com seus Serviços e fotos, sinal de adiantamento, quadro Kanban por status (Recebido → Em Produção → Pronto → Entregue), cancelamento e reabertura (Administrador), geração de PDF
- Catálogos de **Tipo de Peça** e **Tipo de Serviço** (Administrador/Gerente)
- Dados do Ateliê configuráveis (nome, dias de histórico exibidos)
- Meu Perfil — qualquer usuário logado edita nome/e-mail/senha/foto
- Agenda com as datas de entrega derivadas automaticamente dos Trabalhos
- Recebimentos: pagamentos parciais por Trabalho com cálculo automático do valor restante, gráficos de recebido
- Busca global (Clientes + Trabalhos) pelo cabeçalho
- Dashboard com indicadores do ateliê (trabalhos ativos, entregas próximas, recebido no mês)

> Ver [docs/documento-visao.html](docs/documento-visao.html) para o Documento de Visão (problema, stakeholders, escopo e prioridades), [docs/ateliah-documentacao.html](docs/ateliah-documentacao.html) para a documentação técnica completa (arquitetura, modelo de domínio, diagramas de entidade-relacionamento/classes/casos de uso/sequência, requisitos e decisões técnicas), e [docs/como-rodar.html](docs/como-rodar.html) para o guia de instalação em outra máquina (com ilustrações passo a passo).

## Como rodar localmente

### Pré-requisitos

- PHP 8.2+ com as extensões padrão do Laravel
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

> Guia detalhado, com screenshots reais de cada etapa: [docs/como-rodar.html](docs/como-rodar.html).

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

### Banco pronto (alternativa às migrations)

`backupsql/ateliah_setup.sql` é um dump com o schema completo já migrado + o usuário administrador (sem dados fictícios). Serve pra pular os passos 3-4 acima:

```bash
mysql -u root -e "CREATE DATABASE ateliah CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u root ateliah < backupsql/ateliah_setup.sql
```

## Estrutura de acesso

- **Gate** (`app/Providers/AppServiceProvider.php`): `gerenciar-dashboard` — administrador, gerente. Não mapeia pra um Model específico (Dashboard, catálogos de Tipo de Peça/Serviço, Dados do Ateliê).
- **Policies** (`app/Policies/`), auto-descobertas pelo Laravel:

| Policy | Model | Quem acessa |
|---|---|---|
| `ClientPolicy` | `Client` | administrador, gerente, funcionario |
| `UserPolicy` | `User` (funcionários) | administrador |
| `TrabalhoPolicy` | `Trabalho` | administrador, gerente, funcionario — exceto `reabrir`, restrito a administrador |

## Modelo de domínio

Onze entidades. O `Trabalho` é o centro: liga um `Client`, um `User` responsável, uma ou mais `Peca` (cada uma com seus `Servico` e `FotoPeca`) e um histórico de `Pagamento`. `TipoPeca` e `TipoServico` são catálogos; `Configuracao` é um singleton com os dados do ateliê. Detalhes completos, com diagrama de entidade-relacionamento e diagrama de classes, em [docs/ateliah-documentacao.html](docs/ateliah-documentacao.html).

## Testes

```bash
php artisan test
```

127 testes de feature (311 assertions), um arquivo por módulo — autenticação (incluindo recuperação de senha), CRUD de cliente/funcionário/medidas/tipos de peça/tipos de serviço, o ciclo de vida completo de um Trabalho (criar, editar, mudar status, reabrir, pagamentos, PDF, excluir), busca, dashboard, agenda e recebimentos.

## Qualidade de código

```bash
vendor/bin/pint          # formata o código
vendor/bin/pint --test   # só verifica, sem alterar (uso em CI)
```
