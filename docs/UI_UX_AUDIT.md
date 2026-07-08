# Auditoria de UI/UX e padronização

> **Nota (2026-07-08):** esta auditoria é história anterior à **Reformulação 2.0** (ver [ROADMAP.md](ROADMAP.md#camada-5--reformulação-20-concluída-em-2026-07-08)), que substituiu a identidade visual inteira (paleta, sidebar, telas) pela nova "Ateliah Design System v1". Achados sobre telas de `ordens_servicos/*` descrevem código que não existe mais — mantidos intactos como registro histórico do TCC.

**Status: padronização implementada em 2026-07-07** (mesmo dia da auditoria). Todos os 10 achados abaixo foram corrigidos — ver marcação `[x]` em cada um e a seção [O que mudou](#o-que-mudou-na-padronização) no final. Fica como registro histórico do que foi encontrado e como foi resolvido, no mesmo espírito do [KNOWN_ISSUES.md](KNOWN_ISSUES.md).

Auditoria original: leitura de código (classes Tailwind, cores, componentes) em todas as 21 views do projeto + screenshots reais (desktop 1440px e mobile 390px, via Playwright, logado como admin) de 17 telas navegáveis.

## Metodologia

- **Código**: `grep` em `resources/views/**/*.blade.php` por cores (`bg-indigo-*`, `#6C4AB6`, tokens do `tailwind.config.js`), `rounded-*`, `shadow-*`, padrões de tabela/formulário.
- **Visual**: screenshot de cada tela roteada (login, esqueci senha, dashboard, dashboard/clientes, configurações, funcionários index/cadastrar/editar/detalhes, clientes cadastrar/editar/detalhes/excluir, ordens kanban/cadastrar/editar/detalhes) em desktop; subconjunto representativo também em mobile.
- Todas as telas testadas estavam **funcionando** (sem erro 500/404) — esta auditoria é sobre consistência visual e estrutural, não sobre bugs de funcionalidade (esses ficam no [KNOWN_ISSUES.md](KNOWN_ISSUES.md), exceto os achados aqui que eram inconsistência-que-vira-bug).

## Achados

### [x] 1. Existe um design system definido, mas nunca é usado (achado mais importante)

`tailwind.config.js` define tokens de cor customizados — `primary` (#6C4AB6), `secondary`, `surface`, `text`, `border`, `success`, `error` — claramente pensados para serem a paleta oficial da marca "Ateliah". Busca em todas as 21 views por `bg-primary`, `text-primary`, `bg-secondary`, `bg-surface`, `bg-success`, `bg-error`: **zero ocorrências**. Nenhuma tela usava o design system que já existia.

**Causa raiz encontrada na implementação**: o projeto usa Tailwind v4 (`@import 'tailwindcss'` em `app.css`), que **não lê `tailwind.config.js` automaticamente** — isso é uma mudança de comportamento da v3 pra v4. Sem a diretiva `@config`, o arquivo de configuração inteiro era ignorado silenciosamente; os tokens nunca existiram como classes utilizáveis, mesmo que alguém tivesse tentado usar `bg-primary` antes. Corrigido adicionando `@config '../../tailwind.config.js';` em `resources/css/app.css:2`. Esse foi o bug real por trás do achado — não só falta de disciplina em usar os tokens, e sim os tokens nunca terem funcionado.

Com o `@config` ativo, todas as ocorrências de `bg-indigo-600`/`text-indigo-600`/`hover:bg-indigo-700`/etc. em todas as 21 views (exceto `funcionarios/detalhes.blade.php`, reescrita à parte no achado #4) foram trocadas pelos tokens (`bg-primary`, `text-primary`, `hover:bg-primary-dark` — token novo adicionado ao `tailwind.config.js`). Flash de sucesso/erro trocou `bg-green-100`/`bg-red-100` por `bg-success/10`/`bg-error/10` com os modificadores de opacidade do Tailwind 4.

**Exemplo que motivou o achado**: o botão de login (`login.blade.php`) e o botão de "Enviar link de redefinição" (`auth/esqueci_senha.blade.php`) — duas telas adjacentes do mesmo fluxo — tinham cores visivelmente diferentes. Agora ambos usam `bg-primary hover:bg-primary-dark` e são visualmente idênticos.

### [x] 2. Três padrões de cabeçalho de card competindo entre si

Existiam 3+ estilos de "cabeçalho de seção/card" sem critério aparente: banner sólido (Configurações, formulários), card branco com ícone inline sem banner (Dashboard), banner gradiente com avatar (Funcionário detalhes), banner sólido sem avatar (Cliente detalhes), sem banner nenhum (exclusão de Cliente).

Padronizado em torno do banner sólido `bg-primary` + ícone branco, que já era o mais usado:
- As 3 seções do Dashboard ("Ordens de Serviço Recentes", "Clientes Recentes", "Serviços Mais Realizados") ganharam o banner.
- A tela de detalhes de Funcionário perdeu o banner gradiente + avatar circular (achado #4).

### [x] 3. Funcionários: formulário de cadastro e edição divergiam estruturalmente — e isso já era um bug de dados

`cadastrar_funcionarios.blade.php` tinha 7 campos de endereço (Logradouro, Número, Complemento, Bairro, Cidade, Estado, CEP); `editar_funcionarios.blade.php` tinha só 4 (Endereço Completo, Cidade, Estado, CEP). A tabela `users` só tem a coluna `endereco` (string única, sem `numero`/`complemento`/`bairro`) — os 3 campos extras do cadastro eram **descartados silenciosamente** pelo `FuncionarioController::store()`, que só lê `$request->endereco`. Confirmado ao vivo: a tela de detalhes mostrava "Bairro: Não informado" mesmo após preenchido no cadastro.

Corrigido: `cadastrar_funcionarios.blade.php` simplificado pra um único campo "Endereço Completo", igual `editar_funcionarios.blade.php` já fazia (opção mais simples e de menor risco, em vez de migrar a tabela `users`). `editar_funcionarios.blade.php` foi reescrito por completo pra usar a mesma estrutura de `<fieldset>`/`<legend>` com ícone do cadastro (antes usava `<div>`/`<h4>` sem ícone). Nav "Funcionalidades" alinhado: "Funcionários Cadastrados" (com acento) e "Novo Funcionário"/"Editar Funcionário" (nunca mais "Perfil") nas duas telas. Teste de regressão `test_creating_a_funcionario_persists_endereco` adicionado em `FuncionarioTest.php`.

**Bug extra encontrado no processo**: a opção "Atendente" do `<select name="nivel_acesso">` tinha `value="funcionário"` (com acento) em ambos os formulários, enquanto todo o resto do código (`User::NIVEL_FUNCIONARIO`, Policies, `UserFactory`, regras de validação) usa `funcionario` sem acento — selecionar "Atendente" falhava a validação. Corrigido nos dois formulários.

### [x] 4. Telas de "detalhe" (show) não tinham um padrão comum entre entidades

Funcionário, Cliente e Ordem de Serviço tinham 3 layouts de tela de detalhe diferentes (sidebar de ações + avatar-gradiente / nav lateral + banner sólido / banner sólido com badge).

`funcionarios/detalhes.blade.php` foi reescrita do zero seguindo a estrutura de `clientes/detalhes.blade.php`: banner sólido `bg-primary` com nome + cargo (sem avatar, sem gradiente), seções em `<fieldset>`/`<legend>` com ícone, botões "Voltar"/"Editar" no rodapé (sem botão de excluir aqui, mesma decisão já usada em Cliente — exclusão acontece pela listagem).

### [x] 5. Confirmação de exclusão: 2 padrões diferentes para a mesma ação

Cliente tinha uma tela dedicada de confirmação (`clientes/excluir_clientes.blade.php`); Funcionário e Ordem de Serviço usavam `confirm()` simples via `data-confirm`.

Padronizado no `confirm()` simples (já era o padrão em 2 das 3 entidades). O aviso detalhado que só existia na tela dedicada de Cliente (dados pessoais, histórico de serviços, dados de faturamento) foi incorporado na própria mensagem do `data-confirm`. Removidos: a view `clientes/excluir_clientes.blade.php`, o método `ClientController::excluirCliente()`, a rota `clientes.excluir_clientes`. De brinde, o botão de excluir em `dashboard/clientes.blade.php` tinha HTML malformado (`<a>` fechando antes do `<button>` que abria depois dele) — corrigido junto ao trocar pelo `<form>` com `@method('DELETE')`.

### [x] 6. Status badges: às vezes traduzidos, às vezes valor cru do banco

O Kanban formatava status via `$colunaConfig['titulo']`, mas o Dashboard imprimia `{{ $ordemServicoRecente->status }}` cru (`em_andamento`, `aberta`).

Criado `Ordem::getStatusLabelAttribute()` (accessor `$ordem->status_label`) centralizando os 7 rótulos em português. Aplicado em `dashboard/index.blade.php`, e também substituiu os arrays `$statusLabels` que já estavam duplicados inline em `ordens_servicos/show.blade.php` e `clientes/detalhes.blade.php` — 3 lugares reduzidos a 1 fonte de verdade.

### [x] 7. Responsividade: tabelas quebravam em mobile em 2 telas

- `funcionarios/index.blade.php`: a tabela cortava/ficava ilegível em mobile mesmo com `overflow-x-auto` no wrapper. **Causa raiz**: o `<main>` que envolve a tabela é item de um container flex e não tinha `min-w-0` — sem isso, flexbox usa `min-width: auto` por padrão e o item cresce pra caber o conteúdo em vez de encolher e deixar o overflow interno funcionar; como o layout global (`layout/app.blade.php`) tem `overflow-hidden` nos containers ancestrais, o excesso de largura era cortado sem nenhuma barra de rolagem visível. Corrigido adicionando `min-w-0` ao `<main>`. Confirmado ao vivo via Playwright: `scrollWidth`/`clientWidth` do wrapper da tabela agora divergem como esperado e o conteúdo rola horizontalmente.
- `dashboard/clientes.blade.php`: a tabela não tinha nenhum wrapper `overflow-x-auto` — adicionado.

### [x] 8. Fonte carregada de duas formas, uma delas morta

`app.css` importava a Inter via CDN do Google Fonts enquanto um `@font-face` local (usando arquivos `.woff2` já presentes em `public/fonts/inter/`) ficava comentado.

Descomentado o `@font-face` local, removido o `@import` do Google Fonts. Confirmado via Playwright: zero requisições pra `fonts.googleapis.com`/`fonts.gstatic.com` no carregamento da página, fonte segue aplicada (`getComputedStyle(document.body).fontFamily` retorna `Inter, ...`).

### [x] 9. Terminologia inconsistente

"Funcionario" sem acento vs "Funcionário" com acento; "Novo Perfil" vs "Novo Funcionário" pro mesmo link. Resolvido junto do achado #3 (rótulos do nav "Funcionalidades" alinhados nas duas telas de Funcionário).

### [x] 10. Achados menores / limpeza

- CSS morto (`.sidebar-main`, `.sidebar-main h1`, `.sidebar-main nav a`, ~30 linhas) removido de `resources/css/kanban.css`.
- Métodos mortos do `DashboardController` (`exibirOrdensDeServico`, `exibirCadastrarFuncionario`, `exibirCadastrarOrdemDeServico`, `exibirCadastrarConfiguracoes`, nenhum roteado) removidos, junto da view órfã `dashboard/ordens_de_servicos.blade.php`.

## O que já funcionava bem (usado como referência)

- Login e "Esqueci senha" tinham a identidade visual mais forte do sistema (logo, foto de fundo do ateliê, cartão translúcido) — mantidos como estão.
- Formulários de Cliente e de Ordem de Serviço (cadastrar/editar) já eram internamente consistentes entre si — usados como modelo pra corrigir Funcionário.
- O quadro Kanban já se adaptava bem ao mobile — usado como referência de responsividade.
- Ícones de ação com cor consistente em toda listagem (olho azul/lápis azul/lixeira vermelha) — mantidos.

## O que mudou na padronização

Implementado em 7 fases, cada uma com build (`npm run build`), suite completa (`php artisan test`), `vendor/bin/pint --test` e verificação visual/manual via Playwright antes de avançar pra próxima:

1. Token `primary-dark` adicionado ao `tailwind.config.js`; diretiva `@config` adicionada a `app.css` (bug raiz do achado #1).
2. Cores genéricas (`indigo-*`, `green-100`/`red-100`) trocadas pelos tokens do design system em todas as views.
3. Formulários de Funcionário corrigidos e alinhados (bug de dados + estrutura + nav + `nivel_acesso`).
4. Cabeçalhos do Dashboard padronizados pro banner `bg-primary`.
5. Tela de detalhes de Funcionário reescrita seguindo o padrão de Cliente.
6. Confirmação de exclusão de Cliente padronizada pro `data-confirm`; tela dedicada removida.
7. Extras: `status_label` centralizado, `overflow-x-auto` em tabelas, fix de `min-w-0` pro clipping mobile, fonte local, limpeza de CSS/controller morto.

Testes: suite foi de 46 pra 47 (novo teste de regressão do bug de endereço de Funcionário). Nenhuma tela perdeu funcionalidade — cada fase foi verificada com screenshot antes/depois e, quando aplicável, teste manual do fluxo (preview de foto, confirmação de exclusão, drag-and-drop do Kanban).
