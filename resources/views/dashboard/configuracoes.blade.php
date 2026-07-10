@extends('layout.app')

@section('title', 'Configurações - Ateliah')
@section('page-title', 'Configurações')
@section('page-subtitle', 'Seus dados de acesso' . (auth()->user()->can('gerenciar-dashboard') ? ' e o catálogo de serviços do ateliê.' : '.'))

@section('content')
    <div class="space-y-6 max-w-5xl">

        @if (session('success'))
            <div class="bg-success/10 border border-success text-success p-4 rounded-xl" role="alert">
                {{ session('success') }}
            </div>
        @endif

        {{-- Meu perfil --}}
        <section class="bg-white border border-border rounded-2xl shadow-soft p-6">
            <h3 class="text-base font-semibold text-ateliah-900 mb-1">Meu perfil</h3>
            <p class="text-sm text-gray-500 mb-5">Seu nome, e-mail e senha de acesso ao sistema.</p>

            <form method="POST" action="{{ route('perfil.update') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')

                <div class="flex items-center gap-x-4 pb-2">
                    <img id="preview" src="{{ auth()->user()->photo ? asset('storage/' . auth()->user()->photo) : asset('img/user.png') }}" alt="Sua foto"
                        class="w-20 h-20 rounded-full object-cover border-2 border-border" />
                    <div>
                        <input type="file" id="photo" name="photo" accept="image/*" class="hidden"
                            data-current="{{ auth()->user()->photo ? asset('storage/' . auth()->user()->photo) : asset('img/user.png') }}"
                            data-placeholder="{{ asset('img/user.png') }}"
                            data-empty-text="Manter foto atual">
                        <label for="photo"
                            class="px-4 py-2 border border-border rounded-lg shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 cursor-pointer">
                            <i class="fas fa-upload mr-2"></i>Alterar Foto
                        </label>
                        <span id="file-name" class="block mt-2 text-sm text-gray-600">Manter foto atual</span>
                    </div>
                    @error('photo') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="perfil_name" class="block text-sm font-medium text-gray-700">Nome <span class="text-error">*</span></label>
                        <input type="text" id="perfil_name" name="name" value="{{ old('name', auth()->user()->name) }}" required
                            class="mt-1 block w-full h-11 px-3 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                        @error('name') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="perfil_email" class="block text-sm font-medium text-gray-700">E-mail <span class="text-error">*</span></label>
                        <input type="email" id="perfil_email" name="email" value="{{ old('email', auth()->user()->email) }}" required
                            class="mt-1 block w-full h-11 px-3 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                        @error('email') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="pt-4 border-t border-border">
                    <p class="text-sm font-medium text-gray-700 mb-3">Trocar senha <span class="font-normal text-gray-400">(deixe em branco pra manter a atual)</span></p>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label for="perfil_senha_atual" class="block text-sm font-medium text-gray-700">Senha atual</label>
                            <input type="password" id="perfil_senha_atual" name="senha_atual" autocomplete="current-password"
                                class="mt-1 block w-full h-11 px-3 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                            @error('senha_atual') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="perfil_password" class="block text-sm font-medium text-gray-700">Nova senha</label>
                            <input type="password" id="perfil_password" name="password" autocomplete="new-password"
                                class="mt-1 block w-full h-11 px-3 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                            @error('password') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="perfil_password_confirmation" class="block text-sm font-medium text-gray-700">Confirmar nova senha</label>
                            <input type="password" id="perfil_password_confirmation" name="password_confirmation" autocomplete="new-password"
                                class="mt-1 block w-full h-11 px-3 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                        </div>
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit"
                        class="h-11 px-5 rounded-xl bg-primary text-white text-sm font-medium shadow-sm hover:bg-primary-dark">
                        Salvar alterações
                    </button>
                </div>
            </form>
        </section>

        {{-- Atalho pra gestão de funcionários --}}
        @can('viewAny', \App\Models\User::class)
            <a href="{{ route('funcionarios.index') }}"
                class="flex items-center justify-between bg-white border border-border rounded-2xl shadow-soft p-6 hover:bg-ateliah-50 transition">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-ateliah-100 text-primary flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-id-badge"></i>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-ateliah-900">Funcionários</p>
                        <p class="text-xs text-gray-500">Cadastrar, editar e gerenciar acesso da equipe do ateliê.</p>
                    </div>
                </div>
                <i class="fas fa-chevron-right text-gray-300"></i>
            </a>
        @endcan

        {{-- Dados do Ateliê --}}
        @can('gerenciar-dashboard')
            <section class="bg-white border border-border rounded-2xl shadow-soft p-6">
                <h3 class="text-base font-semibold text-ateliah-900 mb-1">Dados do Ateliê</h3>
                <p class="text-sm text-gray-500 mb-5">
                    Nome e contato aparecem no PDF de Trabalho enviado ao cliente. O prazo de histórico controla há
                    quantos dias um Trabalho entregue continua visível na coluna "Entregues" do Kanban.
                </p>

                <form method="POST" action="{{ route('dashboard.configuracoes.atelie.update') }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label for="atelie_nome" class="block text-sm font-medium text-gray-700">Nome do ateliê <span class="text-error">*</span></label>
                            <input type="text" id="atelie_nome" name="nome" value="{{ old('nome', $atelie->nome) }}" required
                                class="mt-1 block w-full h-11 px-3 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                            @error('nome') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="atelie_endereco" class="block text-sm font-medium text-gray-700">Endereço</label>
                            <input type="text" id="atelie_endereco" name="endereco" value="{{ old('endereco', $atelie->endereco) }}" placeholder="Rua, número, bairro"
                                class="mt-1 block w-full h-11 px-3 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                            @error('endereco') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="atelie_telefone" class="block text-sm font-medium text-gray-700">Telefone</label>
                            <input type="text" id="atelie_telefone" name="telefone" value="{{ old('telefone', $atelie->telefone) }}" placeholder="(00) 00000-0000"
                                class="mt-1 block w-full h-11 px-3 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                            @error('telefone') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="max-w-xs">
                        <label for="atelie_dias" class="block text-sm font-medium text-gray-700">Dias de histórico de "Entregues"</label>
                        <input type="number" id="atelie_dias" name="dias_historico_entregues" min="0" max="365"
                            value="{{ old('dias_historico_entregues', $atelie->dias_historico_entregues) }}" required
                            class="mt-1 block w-full h-11 px-3 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                        @error('dias_historico_entregues') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="pt-2">
                        <button type="submit"
                            class="h-11 px-5 rounded-xl bg-primary text-white text-sm font-medium shadow-sm hover:bg-primary-dark">
                            Salvar alterações
                        </button>
                    </div>
                </form>
            </section>
        @endcan

        {{-- Catálogos: Tipos de Serviço + Tipos de Peça lado a lado (mesmo padrão de card/tabela) --}}
        @can('gerenciar-dashboard')
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
                <section class="bg-white border border-border rounded-2xl shadow-soft p-6">
                    <h3 class="text-base font-semibold text-ateliah-900 mb-1">Tipos de Serviço</h3>
                    <p class="text-sm text-gray-500 mb-5">
                        Usados ao cadastrar serviços num Trabalho. Tipos inativos deixam de aparecer nos formulários
                        de novo Trabalho, mas continuam visíveis em trabalhos antigos que já os usam.
                    </p>

                    <form method="POST" action="{{ route('dashboard.configuracoes.tipos_servico.store') }}"
                        class="flex items-end gap-3 mb-5">
                        @csrf
                        <div class="flex-1">
                            <label for="nome" class="block text-sm font-medium text-gray-700">Novo tipo de serviço</label>
                            <input type="text" name="nome" id="nome" required placeholder="Ex: Bordado"
                                class="mt-1 block w-full h-11 px-3 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                        </div>
                        <button type="submit"
                            class="h-11 px-5 rounded-xl bg-primary text-white text-sm font-medium shadow-sm hover:bg-primary-dark">
                            Adicionar
                        </button>
                    </form>

                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead>
                                <tr class="text-left text-gray-500 border-b border-border">
                                    <th class="py-2 px-2">Nome</th>
                                    <th class="py-2 px-2">Status</th>
                                    <th class="py-2 px-2 text-right">Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($tiposServico as $tipo)
                                    <tr class="border-b border-border">
                                        <td class="py-2.5 px-2">
                                            <form method="POST" action="{{ route('dashboard.configuracoes.tipos_servico.update', $tipo->id) }}"
                                                class="flex items-center gap-2">
                                                @csrf
                                                @method('PUT')
                                                <input type="text" name="nome" value="{{ $tipo->nome }}" required
                                                    class="h-9 px-2.5 border border-border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                                                <button type="submit" class="text-primary hover:text-primary-dark" title="Salvar nome">
                                                    <i class="fas fa-save"></i>
                                                </button>
                                            </form>
                                        </td>
                                        <td class="py-2.5 px-2">
                                            @if ($tipo->ativo)
                                                <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-success/10 text-success">Ativo</span>
                                            @else
                                                <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-gray-100 text-gray-600">Inativo</span>
                                            @endif
                                        </td>
                                        <td class="py-2.5 px-2 text-right">
                                            @if ($tipo->ativo)
                                                <form method="POST" action="{{ route('dashboard.configuracoes.tipos_servico.inativar', $tipo->id) }}">
                                                    @csrf
                                                    @method('PUT')
                                                    <button type="submit" class="text-gray-500 hover:text-gray-700">Inativar</button>
                                                </form>
                                            @else
                                                <form method="POST" action="{{ route('dashboard.configuracoes.tipos_servico.ativar', $tipo->id) }}">
                                                    @csrf
                                                    @method('PUT')
                                                    <button type="submit" class="text-success hover:opacity-70">Ativar</button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="py-8 text-center text-gray-400">Nenhum tipo de serviço cadastrado.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

                <section class="bg-white border border-border rounded-2xl shadow-soft p-6">
                    <h3 class="text-base font-semibold text-ateliah-900 mb-1">Tipos de Peça</h3>
                    <p class="text-sm text-gray-500 mb-5">
                        Usados no passo 2 do cadastro de Trabalho. Um tipo novo só ganha ilustração própria se um
                        arquivo <code class="text-[11px]">img/pecas/{slug}.png</code> for adicionado depois; até lá,
                        aparece com um ícone padrão.
                    </p>

                    <form method="POST" action="{{ route('dashboard.configuracoes.tipos_peca.store') }}"
                        class="flex items-end gap-3 mb-5">
                        @csrf
                        <div class="flex-1">
                            <label for="nome_peca" class="block text-sm font-medium text-gray-700">Novo tipo de peça</label>
                            <input type="text" name="nome" id="nome_peca" required placeholder="Ex: Colete"
                                class="mt-1 block w-full h-11 px-3 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                        </div>
                        <button type="submit"
                            class="h-11 px-5 rounded-xl bg-primary text-white text-sm font-medium shadow-sm hover:bg-primary-dark">
                            Adicionar
                        </button>
                    </form>

                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead>
                                <tr class="text-left text-gray-500 border-b border-border">
                                    <th class="py-2 px-2">Nome</th>
                                    <th class="py-2 px-2">Status</th>
                                    <th class="py-2 px-2 text-right">Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($tiposPeca as $tipo)
                                    <tr class="border-b border-border">
                                        <td class="py-2.5 px-2">
                                            <form method="POST" action="{{ route('dashboard.configuracoes.tipos_peca.update', $tipo->id) }}"
                                                class="flex items-center gap-2">
                                                @csrf
                                                @method('PUT')
                                                <input type="text" name="nome" value="{{ $tipo->nome }}" required
                                                    class="h-9 px-2.5 border border-border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                                                <button type="submit" class="text-primary hover:text-primary-dark" title="Salvar nome">
                                                    <i class="fas fa-save"></i>
                                                </button>
                                            </form>
                                        </td>
                                        <td class="py-2.5 px-2">
                                            @if ($tipo->ativo)
                                                <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-success/10 text-success">Ativo</span>
                                            @else
                                                <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-gray-100 text-gray-600">Inativo</span>
                                            @endif
                                        </td>
                                        <td class="py-2.5 px-2 text-right">
                                            @if ($tipo->ativo)
                                                <form method="POST" action="{{ route('dashboard.configuracoes.tipos_peca.inativar', $tipo->id) }}">
                                                    @csrf
                                                    @method('PUT')
                                                    <button type="submit" class="text-gray-500 hover:text-gray-700">Inativar</button>
                                                </form>
                                            @else
                                                <form method="POST" action="{{ route('dashboard.configuracoes.tipos_peca.ativar', $tipo->id) }}">
                                                    @csrf
                                                    @method('PUT')
                                                    <button type="submit" class="text-success hover:opacity-70">Ativar</button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="py-8 text-center text-gray-400">Nenhum tipo de peça cadastrado.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>
        @endcan
    </div>
@endsection
