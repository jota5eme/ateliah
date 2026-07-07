@extends('layout.app')

@section('title', 'Detalhes do Funcionário - ' . $funcionario->name)
@section('page-title', 'Funcionários') {{-- Mantendo "Funcionários" como page-title principal --}}

@section('content')

<div class="flex flex-1 overflow-hidden">

    <!-- Sidebar Secundária (Funcionalidades) -->
    <aside class="hidden md:flex md:flex-col w-72 border-r border-gray-200 bg-white rounded-lg shadow-lg mr-6"> {{-- Largura e margem ajustadas --}}
        <div class="pt-6 pb-2 px-4">
            <h3 class="text-lg font-semibold text-gray-800"><i class="fas fa-cogs mr-2 text-indigo-600"></i>Ações</h3> {{-- Título da sidebar --}}
        </div>
        <nav class="flex-1 px-4 py-2 space-y-1">
            <a href="{{ route('funcionarios.index') }}"
               class="flex items-center px-3 py-2 text-sm font-medium rounded-md group text-gray-700 hover:bg-indigo-100 hover:text-indigo-600">
                <i class="fas fa-arrow-left mr-3 text-gray-500 group-hover:text-indigo-500"></i>
                <span>Voltar para Lista</span>
            </a>
            @can('gerenciar-funcionarios', $funcionario) {{-- Assumindo que você usa Gates/Policies --}}
            <a href="{{ route('funcionarios.editar_funcionarios', $funcionario->id) }}"
               class="flex items-center px-3 py-2 text-sm font-medium rounded-md group text-gray-700 hover:bg-indigo-100 hover:text-indigo-600">
                <i class="fas fa-edit mr-3 text-gray-500 group-hover:text-indigo-500"></i>
                <span>Editar Funcionário</span>
            </a>
            <form action="{{ route('funcionarios.destroy', $funcionario->id) }}" method="POST" class="w-full" onsubmit="return confirm('Tem certeza que deseja excluir este funcionário? Esta ação não pode ser desfeita.');">
                @csrf
                @method('DELETE')
                <button type="submit"
                   class="w-full flex items-center px-3 py-2 text-sm font-medium rounded-md group text-red-600 hover:bg-red-100 hover:text-red-700">
                    <i class="fas fa-trash-alt mr-3 text-red-500 group-hover:text-red-600"></i>
                    <span>Excluir Funcionário</span>
                </button>
            </form>
            @endcan
            {{-- Adicionar mais links de ação relacionados ao funcionário aqui, se necessário --}}
        </nav>
    </aside>

    <!-- Conteúdo Principal -->
    <main class="flex-1 overflow-y-auto p-6"> {{-- Padding ajustado --}}
        <div class="bg-white shadow-xl rounded-lg">
            <!-- Header do Perfil com Foto -->
            <div class="bg-gradient-to-r from-indigo-600 to-purple-700 p-6 sm:p-8 rounded-t-lg">
                <div class="flex flex-col sm:flex-row items-center sm:items-start space-y-4 sm:space-y-0 sm:space-x-6">
                    <div class="flex-shrink-0">
                        @if($funcionario->photo)
                            <img class="h-28 w-28 md:h-32 md:w-32 rounded-full object-cover border-4 border-white shadow-md" src="{{ asset('storage/' . $funcionario->photo) }}" alt="Foto de {{ $funcionario->name }}">
                        @else
                            <div class="flex items-center justify-center h-28 w-28 md:h-32 md:w-32 rounded-full bg-indigo-400 border-4 border-white shadow-md text-white text-5xl font-semibold">
                                {{ strtoupper(substr($funcionario->name, 0, 1)) }}
                            </div>
                        @endif
                    </div>
                    <div class="text-center sm:text-left flex-grow">
                        <h1 class="text-2xl md:text-3xl font-bold text-white leading-tight">{{ $funcionario->name }}</h1>
                        <p class="text-md text-indigo-200">{{ $funcionario->cargo ?? 'Cargo não especificado' }}</p>
                        <p class="text-sm text-indigo-300 mt-1"><i class="fas fa-envelope mr-1.5"></i>{{ $funcionario->email }}</p>
                        @if($funcionario->telefone)
                            <p class="text-sm text-indigo-300 mt-1"><i class="fas fa-phone mr-1.5"></i>{{ $funcionario->telefone }}</p>
                        @endif
                    </div>
                    <div class="flex-shrink-0 text-center sm:text-right">
                         <p class="text-xs text-indigo-200 mt-2">Membro desde: {{ $funcionario->created_at->format('d/m/Y') }}</p>
                    </div>
                </div>
            </div>

            <!-- Detalhes do Funcionário em Seções -->
            <div class="p-6 space-y-8">

                <!-- Seção: Informações Pessoais -->
                <section>
                    <div class="flex items-center mb-4">
                        <i class="fas fa-id-card-alt text-xl text-indigo-600 mr-3"></i>
                        <h2 class="text-xl font-semibold text-gray-800">Informações Pessoais</h2>
                    </div>
                    <dl class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-6 bg-gray-50 p-4 rounded-md border border-gray-200">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Nome de Usuário (Login)</dt>
                            <dd class="mt-1 text-sm text-gray-900 font-medium">{{ $funcionario->usuario }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">CPF</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $funcionario->cpf ?? 'Não informado' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Data de Nascimento</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $funcionario->data_nascimento ? \Carbon\Carbon::parse($funcionario->data_nascimento)->format('d/m/Y') : 'Não informada' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Gênero</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $funcionario->genero ? ucfirst($funcionario->genero) : 'Não informado' }}</dd>
                        </div>
                    </dl>
                </section>

                <!-- Seção: Endereço -->
                <section>
                    <div class="flex items-center mb-4">
                        <i class="fas fa-map-marked-alt text-xl text-indigo-600 mr-3"></i>
                        <h2 class="text-xl font-semibold text-gray-800">Endereço</h2>
                    </div>
                    <dl class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-6 bg-gray-50 p-4 rounded-md border border-gray-200">
                        <div class="lg:col-span-3"> {{-- Endereço completo ocupando mais espaço --}}
                            <dt class="text-sm font-medium text-gray-500">Logradouro e Número</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $funcionario->endereco ?? 'Não informado' }}{{ $funcionario->numero_endereco ? ', ' . $funcionario->numero_endereco : '' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Complemento</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $funcionario->complemento_endereco ?? 'N/A' }}</dd>
                        </div>
                         <div>
                            <dt class="text-sm font-medium text-gray-500">Bairro</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $funcionario->bairro ?? 'Não informado' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Cidade</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $funcionario->cidade ?? 'Não informada' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Estado</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $funcionario->estado ?? 'Não informado' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">CEP</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $funcionario->cep ?? 'Não informado' }}</dd>
                        </div>
                    </dl>
                </section>

                <!-- Seção: Informações Profissionais -->
                <section>
                    <div class="flex items-center mb-4">
                        <i class="fas fa-briefcase text-xl text-indigo-600 mr-3"></i>
                        <h2 class="text-xl font-semibold text-gray-800">Informações Profissionais</h2>
                    </div>
                    <dl class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-6 bg-gray-50 p-4 rounded-md border border-gray-200">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Cargo</dt>
                            <dd class="mt-1 text-sm text-gray-900 font-medium">{{ $funcionario->cargo ?? 'Não informado' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Departamento</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $funcionario->departamento ?? 'Não informado' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Data de Admissão</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $funcionario->data_admissao ? \Carbon\Carbon::parse($funcionario->data_admissao)->format('d/m/Y') : 'Não informada' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Salário</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $funcionario->salario ? 'R$ ' . number_format($funcionario->salario, 2, ',', '.') : 'Não informado' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Nível de Acesso</dt>
                            <dd class="mt-1 text-sm text-gray-900 font-semibold text-indigo-700">{{ $funcionario->nivel_acesso ? ucfirst($funcionario->nivel_acesso) : 'Não definido' }}</dd>
                        </div>
                    </dl>
                </section>

                <!-- Botões de Ação no final da página -->
                <div class="mt-10 pt-6 border-t border-gray-200 flex flex-col sm:flex-row items-center justify-end space-y-3 sm:space-y-0 sm:space-x-4">
                     @can('gerenciar-funcionarios', $funcionario)
                    <a href="{{ route('funcionarios.editar_funcionarios', $funcionario->id) }}"
                       class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-2.5 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        <i class="fas fa-pencil-alt -ml-1 mr-2"></i>
                        Editar Funcionário
                    </a>
                     @endcan
                     <a href="{{ route('funcionarios.index') }}"
                       class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-2.5 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        <i class="fas fa-list-ul -ml-1 mr-2"></i>
                        Voltar para Lista
                    </a>
                </div>
            </div>
        </div>
    </main>
</div>
@endsection