# Problemas conhecidos

Levantamento feito em revisão de código e teste manual do projeto, com correções ao longo de 2026-07-07 (Camadas 1 e 2 do [ROADMAP.md](ROADMAP.md)). Serve como backlog — itens marcados como corrigidos já foram resolvidos nesta base de código.

## Corrigidos

- [x] **Login retornava 500** — `resources/views/login.blade.php` usava `Vite::asset('resources/img/login.png')` para uma imagem nunca declarada como entrada do Vite. Corrigido usando `asset('img/login.png')`.
- [x] **Dashboard retornava 500 após login** — `resources/css/kanban.css` era referenciado no Vite mas o arquivo não existia. Criado e assets rebuildados.
- [x] **Banco de dados não existia** — schema recriado importando `backupsql/ateliah.sql`.
- [x] **Projeto não estava sob controle de versão** — repositório git inicializado, remote configurado.
- [x] **Migrations base ausentes** — `create__clients_table`, `add_ativo_to_clients`, `create_users_table`, `create_sessions_table` recriadas com os timestamps/nomes originais (extraídos da tabela `migrations` do dump). `php artisan migrate:fresh` agora recria o schema completo do zero.
- [x] **Exclusão de cliente/funcionário com OS vinculada quebrava** — `Client` e `User` agora usam `SoftDeletes` (mesmo padrão de `Ordem`/`ItemServico`).
- [x] **Rota `ordens_servicos.show` quebrada** — método renomeado de `Ordemshow` para `show`. View `show.blade.php` (antes vazia) agora é uma página de detalhes real (cliente, itens, valores, status). Link "Ver Detalhes" destravado em `index.blade.php`.
- [x] **`OrdemController::destroy()` redirecionava para rota inexistente** (`ordens.index` → `ordens_servicos.index`).
- [x] **`tailwind.config.js` com chave `theme` duplicada** — mesclado em um único bloco; customização de `fontFamily.sans` (Inter) volta a funcionar.
- [x] **Coluna `data_finalizacao` ausente na tabela `ordens`** — existia no dump e era usada pelo código (`Ordem::$fillable`, `updateOrdemStatus()`), mas nunca foi incluída na migration `create_ordens_table`. Rebuildar o schema só a partir das migrations (sem importar o dump) quebrava ao finalizar uma OS com `SQLSTATE[42S22]: Column not found`. Corrigido com uma migration nova. Encontrado pelos testes de feature.
- [x] **`OrdemController::store()` redirecionava para uma URL com `?1` na query string** — passava `$ordem` como parâmetro pra rota `ordens_servicos.index`, que não espera parâmetros. Encontrado pelos testes de feature.
- [x] **Código morto removido**: `ItemOrdensController` (stub vazio), import fantasma `PageFuncionarioController`, método `updateStatus()` duplicado, método `quadroKanban()` (idêntico a `index()`, não roteado), método privado `getStatusKeys()` (não usado), views de 0 bytes (`funcionarios/excluir_funcionarios`, `ordens_servicos/cadastrar_tipo_servicos`, `ordens_servicos/excluir_ordem`), arquivos legados (`dashboard_home.old.blade.php`, `login.blade.old.html`, `historico.html`).
- [x] **Validação inline duplicada** — extraída para Form Requests (`StoreClientRequest`, `UpdateClientRequest`, `StoreFuncionarioRequest`, `UpdateFuncionarioRequest`, `StoreOrdemRequest`, `UpdateOrdemRequest`) em `app/Http/Requests`.
- [x] **`Gate::define` genérico no `AppServiceProvider`** — migrado para Policies por model (`ClientPolicy`, `UserPolicy`, `OrdemPolicy` em `app/Policies`), auto-descobertas pelo Laravel. `gerenciar-dashboard` continua como Gate (não mapeia pra um Model). Gate morto `gerenciar-ordens` (sem `_servicos`, nunca usado) removido.
- [x] **`.env.example` desalinhado** (`sqlite` vs `mysql` real) — corrigido.
- [x] **Sem cobertura de testes** — 18 testes de feature cobrindo login/logout, CRUD de cliente e funcionário (incluindo soft delete), e ciclo de vida de OS (criar, ver detalhes, mudar status, excluir).
- [x] **`README.md` era o boilerplate padrão do Laravel** — reescrito com instruções reais de setup.

## Limitações conhecidas (não são bugs, mas valem registro)

- [ ] **Índices únicos + soft delete**: `cpf`/`email`/`usuario` continuam com `UNIQUE` simples. Depois que um cliente/funcionário é soft-deletado, o valor continua "ocupado" no banco até restaurar ou apagar de vez o antigo. Resolver exigiria índice único composto (`cpf` + `deleted_at`).
- [ ] **Tabelas padrão do Laravel ausentes no banco**: `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `password_reset_tokens`. Não usadas hoje (nenhum código chama `Cache::`/filas), mas vão quebrar assim que alguém usar, ou ao tentar "esqueci minha senha".

## Pendentes — Camada 3 (produto), ver [ROADMAP.md](ROADMAP.md)

- [ ] Blocos de transição de status vazios em `updateOrdemStatus()` (`pronta_retirada → finalizada`, `cancelada`) — lógica de negócio planejada mas nunca escrita.
- [ ] Tipos de serviço são um `enum` fixo no banco — não há CRUD para gerenciá-los.
- [ ] `Client` não tem relação `hasMany` para `Ordem` — não dá pra listar o histórico de OS de um cliente a partir do cliente.
- [ ] Sem geração de PDF/impressão da OS.
- [ ] Sem histórico de pagamentos parciais (só um campo único de sinal/adiantamento).
- [ ] Sem tela de "esqueci minha senha" (depende da tabela `password_reset_tokens`, ver limitação acima).
