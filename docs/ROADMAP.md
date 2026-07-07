# Roadmap de profissionalização

Plano em camadas para levar o projeto de "protótipo funcional" a uma base de código profissional. Cada camada destrava a próxima — não pule a Camada 1.

## Camada 1 — Fundação (fazer primeiro) ✅ concluída em 2026-07-07

- [x] Inicializar repositório git (`git init`), `.gitignore` revisado, primeiro commit.
- [x] Recriar as migrations base que faltam (`create_users_table`, `create_clients_table`, `create_sessions_table`) a partir do schema em `backupsql/ateliah.sql`, para que `php artisan migrate:fresh` funcione do zero.
- [x] Adotar soft delete em `Client`/`User`, consistente com `Ordem`/`ItemServico`.
- [x] Corrigir os bugs listados em [KNOWN_ISSUES.md](KNOWN_ISSUES.md) (rota `show`, redirect `destroy`, `tailwind.config.js`, coluna `data_finalizacao` ausente).
- [x] Criar `database/seeders` de desenvolvimento (dados fake via Faker) para não depender de um dump com dados de aparência real versionado no repo.

## Camada 2 — Qualidade de código ✅ concluída em 2026-07-07

- [x] Extrair validações repetidas (`store`/`update` de cada controller) para **Form Requests**.
- [x] Trocar `Gate::define` genérico por **Policies** por model (`ClientPolicy`, `OrdemPolicy`, `UserPolicy`).
- [x] Remover código morto: `ItemOrdensController` vazio, import fantasma `PageFuncionarioController`, métodos duplicados/não usados, views de 0 bytes, arquivos `.old`/`.html` legados.
- [x] Unificar `OrdemController::index()` e `quadroKanban()` (removido o duplicado não roteado).
- [x] Padronizar nomenclatura de métodos (`Ordemshow` → `show`).
- [x] Testes de feature para os fluxos críticos: login, CRUD de cliente, CRUD de funcionário, ciclo de vida de uma OS (criar → ver detalhes → mudar status → excluir). 18 testes.
- [x] Rodar Laravel Pint em todo o projeto.
- [ ] PHPStan/Larastan para análise estática (não feito).
- [ ] CI básico (GitHub Actions) rodando `php artisan test` e `pint --test` a cada push (não feito — precisa do primeiro `git push` antes de fazer sentido).

## Camada 3 — Produto ✅ concluída em 2026-07-07

- [x] ~~Página de detalhes da OS~~ — já construída na Camada 1, junto da correção do bug de rota.
- [x] **CRUD de Tipos de Serviço** — tabela `tipos_servico` + tela em Configurações. De brinde, achou e corrigiu um bug de segurança real no gate `gerenciar-dashboard` (nunca era aplicado). Ver [KNOWN_ISSUES.md](KNOWN_ISSUES.md).
- [x] **Transições de status da OS** — cancelar registra `data_cancelamento`, edição de OS finalizada/cancelada bloqueada no servidor.
- [x] **Histórico de OS por cliente** — página de detalhes do cliente com histórico de OS.
- [x] **Histórico de pagamentos parciais** — tabela `pagamentos`, registrável na tela de detalhes da OS.
- [x] **Emissão de PDF da OS** — `barryvdh/laravel-dompdf`, botão "Imprimir / PDF" na tela de detalhes.
- [x] **Tela "esqueci minha senha"** — fluxo padrão do Laravel, e-mail vai pro log por enquanto (`MAIL_MAILER=log`).

## Camada 4 — Polimento (opcional, depois das anteriores)

- [ ] Trocar dependência de Font Awesome via CDN por pacote local (evita quebra se o CDN cair, melhora performance).
- [ ] Revisão de acessibilidade (labels, contraste, navegação por teclado).
- [ ] Auditoria de mudanças de status da OS (quem mudou, quando).
