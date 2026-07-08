# Roadmap de profissionalização

> **Nota (2026-07-08):** as Camadas 1-4 abaixo são história anterior à **Reformulação 2.0** (ver [Camada 5](#camada-5--reformulação-20-concluída-em-2026-07-08)), que trocou o domínio de "Ordem de Serviço" para "Trabalho → Peça → Serviço". Terminologia como `Ordem`, `ItemServico`, `ordens_servicos` nas seções abaixo reflete o código como ele era *na época* — mantido intacto como registro histórico do TCC, não como documentação do estado atual.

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

## Camada 5 — Reformulação 2.0 ✅ concluída em 2026-07-08

Reformulação de domínio e identidade visual completa, a partir de `prototipo/conceito.md` + `prototipo1.png`/`prototipo2.png`. Não é mais um reskin: o sistema deixou de girar em torno de "Ordem de Serviço" (cadastro + item de serviço genérico) e passou a girar em torno da **jornada da peça**.

Modelo de domínio novo: `Cliente → Trabalho (pedido/atendimento) → N Peças → N Serviços por peça`, com `Pagamento` no nível do Trabalho. Vocabulário: ~~Ordem de Serviço~~ → **Trabalho**; ~~Item~~ → **Peça** (objeto físico) + **Serviço** (ação nela).

- [x] **Fase 1 — Identidade visual**: paleta "Ateliah Design System v1" (bordô/rosa, `tailwind.config.js` com tokens exatos do protótipo), logo cursivo, login e sidebar reformulados.
- [x] **Fase 2 — Novo modelo de domínio**: `ordens`/`itemservicos` → `trabalhos`/`pecas`/`servicos`/`fotos_peca` (rename estrutural completo — models, controllers, requests, policy, rotas, views, testes).
- [x] **Fase 3 — Wizard "Novo Trabalho"**: peças e serviços dinâmicos (adicionar/remover, N peças por trabalho), fotos por peça.
- [x] **Fase 4 — "Meu Ateliê"**: dashboard reformulado (peças em produção, entregas próximas, atrasados, recebido no mês, "precisa de atenção").
- [x] **Fase 5 — Kanban "Trabalhos"**: 4 colunas (Recebido/Em Produção/Pronto/Entregue), card por Trabalho (não por peça) com lista de peças; detalhe com linha do tempo + sub-cards por peça + pagamento no nível do Trabalho.
- [x] **Fase 6 — Cliente: Medidas**: tabela `medidas_cliente` (chave-valor livre), seção na página de detalhes do cliente.
- [x] **Fase 7 — Agenda**: módulo novo, sem tabela própria — grid semanal derivado de `Trabalho.data_entrega_prevista`/`data_prova`.
- [x] **Fase 8 — Recebimentos**: módulo novo, agrega `Pagamento` + sinal do Trabalho por mês, mais lista de trabalhos com saldo pendente.
- [x] **Fase 9 — Regressão e fechamento**: suíte de testes (72 testes), Pint e build verdes; docs atualizados. Após uma primeira entrega, comparação lado a lado com `prototipo1.png`/`prototipo2.png` revelou várias divergências visuais/estruturais (dashboard com 4 cards em vez de 3 + CTA "Novo trabalho", nav "Receber" em vez de "Recebimentos", tipo de peça em `<select>` em vez de blocos com ícone, cliente sem abas, login sem fundo rosado) — todas corrigidas numa segunda rodada de ajuste fino.
