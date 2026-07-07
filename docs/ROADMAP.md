# Roadmap de profissionalização

Plano em camadas para levar o projeto de "protótipo funcional" a uma base de código profissional. Cada camada destrava a próxima — não pule a Camada 1.

## Camada 1 — Fundação (fazer primeiro)

Sem isso, qualquer mudança maior é arriscada.

- [ ] Inicializar repositório git (`git init`), `.gitignore` revisado, primeiro commit.
- [ ] Recriar as migrations base que faltam (`create_users_table`, `create_clients_table`, `create_sessions_table`) a partir do schema em `backupsql/ateliah.sql`, para que `php artisan migrate:fresh` funcione do zero.
- [ ] Adicionar `ON DELETE CASCADE` ou `SET NULL` nas FKs `ordens.client_id` / `ordens.funcionario_id` (ou adotar soft delete em `Client`/`User` de forma consistente com `Ordem`/`ItemServico`).
- [ ] Corrigir os bugs listados em [KNOWN_ISSUES.md](KNOWN_ISSUES.md) (rota `show`, redirect `destroy`, `tailwind.config.js`).
- [ ] Criar `database/seeders` de desenvolvimento (dados fake via Faker) para não depender de um dump com dados de aparência real versionado no repo.

## Camada 2 — Qualidade de código

- [ ] Extrair validações repetidas (`store`/`update` de cada controller) para **Form Requests** (`php artisan make:request`).
- [ ] Trocar `Gate::define` genérico por **Policies** por model (`ClientPolicy`, `OrdemPolicy`, `UserPolicy`).
- [ ] Remover código morto: `ItemOrdensController` vazio, import fantasma `PageFuncionarioController`, método `updateStatus()` não roteado, views de 0 bytes, arquivos `.old`/`.html` legados.
- [ ] Unificar `OrdemController::index()` e `quadroKanban()` (hoje duplicados).
- [ ] Padronizar nomenclatura de métodos (`Ordemshow` → `show`, consistência PT/EN).
- [ ] Testes de feature para os fluxos críticos: login, CRUD de cliente, CRUD de funcionário, ciclo de vida de uma OS (criar → mudar status → finalizar).
- [ ] Adicionar Laravel Pint (`composer require laravel/pint --dev`, já vem no `composer.json` mas conferir se está sendo rodado) e, se possível, PHPStan/Larastan para análise estática.
- [ ] CI básico (GitHub Actions) rodando `php artisan test` e `pint --test` a cada push.

## Camada 3 — Produto

- [ ] Página de detalhes da OS (a "ficha" que falta).
- [ ] CRUD de tipos de serviço (hoje é um `enum` fixo no banco).
- [ ] Completar as regras de transição de status (blocos vazios em `updateOrdemStatus`).
- [ ] Relação `Client → ordens` para exibir histórico por cliente.
- [ ] Histórico de pagamentos parciais (hoje só um campo único de sinal/adiantamento).
- [ ] Emissão de PDF/impressão da OS para entregar ao cliente.
- [ ] Tela "esqueci minha senha" (precisa da tabela `password_reset_tokens`, hoje ausente).

## Camada 4 — Polimento (opcional, depois das anteriores)

- [ ] Trocar dependência de Font Awesome via CDN por pacote local (evita quebra se o CDN cair, melhora performance).
- [ ] Revisão de acessibilidade (labels, contraste, navegação por teclado).
- [ ] Auditoria de mudanças de status da OS (quem mudou, quando).
