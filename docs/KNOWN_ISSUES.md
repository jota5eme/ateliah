# Problemas conhecidos

Levantamento feito em revisão de código e teste manual do projeto (2026-07-07). Serve como backlog — itens marcados como corrigidos já foram resolvidos nesta base de código.

## Corrigidos

- [x] **Login retornava 500** — `resources/views/login.blade.php` usava `Vite::asset('resources/img/login.png')` para uma imagem nunca declarada como entrada do Vite. Corrigido usando `asset('img/login.png')` (arquivo estático já existia em `public/img`).
- [x] **Dashboard retornava 500 após login** — `resources/css/kanban.css` era referenciado em `vite.config.js` e `layout/app.blade.php`, mas o arquivo não existia no projeto. Criado (vazio) e assets rebuildados.
- [x] **Banco de dados não existia** — schema recriado importando `backupsql/ateliah.sql`.

## Pendentes — bugs que quebram funcionalidades existentes

- [ ] **Rota `ordens_servicos.show` quebrada** — `routes/web.php` aponta para o método `show`, mas `OrdemController` só define `Ordemshow` (nome diferente). O link já está comentado em `ordens_servicos/index.blade.php` como gambiarra. A view `ordens_servicos/show.blade.php` também está vazia (0 bytes) — a "ficha da OS" nunca foi implementada de fato.
- [ ] **`OrdemController::destroy()` redireciona para rota inexistente** — usa `route('ordens.index')`, o nome correto é `ordens_servicos.index`. Excluir uma OS gera `RouteNotFoundException`.
- [ ] **Exclusão de cliente/funcionário com OS vinculada quebra** — as FKs `ordens.client_id` e `ordens.funcionario_id` não têm `ON DELETE CASCADE`/`SET NULL`, e os models não usam soft delete. `ClientController::destroy()` e `FuncionarioController::destroy()` fazem `->delete()` puro, gerando `SQLSTATE[23000]` (violação de integridade referencial) sempre que o registro tiver ordens associadas.
- [ ] **`tailwind.config.js` com chave `theme` duplicada** — o segundo bloco `theme` sobrescreve o primeiro; a customização de `fontFamily.sans` (Inter) nunca é aplicada, só as cores customizadas.

## Pendentes — funcionalidades incompletas

- [ ] `ItemOrdensController` é um stub vazio, não usado em nenhuma rota.
- [ ] `updateOrdemStatus()` em `OrdemController` tem blocos de transição de status vazios (`pronta_retirada → finalizada`, `cancelada`) — lógica de negócio planejada mas nunca escrita.
- [ ] Existe um método `updateStatus()` não roteado, duplicando parte da responsabilidade de `updateOrdemStatus()` (que é o de fato usado via `PATCH`).
- [ ] Tipos de serviço são um `enum` fixo no banco (`ajuste, confeccao, reparo, customizacao, outro`) — não há CRUD para gerenciá-los. View `cadastrar_tipo_servicos.blade.php` está vazia.
- [ ] `Client` não tem relação `hasMany` para `Ordem` (só um comentário de exemplo no model) — não dá para listar o histórico de OS de um cliente a partir do cliente.
- [ ] Sem geração de PDF/impressão da OS.
- [ ] Sem histórico de pagamentos parciais (só um campo único de sinal/adiantamento).
- [ ] View `funcionarios/excluir_funcionarios.blade.php` está vazia (0 bytes) — a exclusão hoje é feita via modal de confirmação inline em outras telas.

## Pendentes — infraestrutura / configuração

- [ ] **Projeto não está sob controle de versão** (sem repositório git).
- [ ] **Migrations base ausentes**: `create_users_table`, `create__clients_table`, `add_ativo_to_clients`, `create_sessions_table` existem apenas como registros já aplicados dentro do dump `backupsql/ateliah.sql` — os arquivos `.php` dessas migrations não estão no repositório. `php artisan migrate:fresh` não recria o schema completo.
- [ ] **Tabelas padrão do Laravel ausentes no banco**: `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `password_reset_tokens`. Não usadas hoje, mas vão quebrar assim que alguém usar `Cache::`, filas, ou "esqueci minha senha".
- [ ] `.env.example` estava desalinhado do ambiente real (`sqlite` vs `mysql`) — corrigido.
- [ ] `routes/web.php` importa `PageFuncionarioController`, classe que não existe em `app/Http/Controllers` (import não utilizado, mas quebraria se alguém tentasse usá-lo).
- [ ] Sem cobertura de testes real — só os `ExampleTest` padrão do Laravel.
- [ ] Arquivos legados soltos em `resources/views` (`dashboard_home.old.blade.php`, `login.blade.old.html`, `historico.html`) não referenciados por nenhuma rota.
