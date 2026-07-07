@extends('layout.app')

@section('title', 'Funcionários')
@section('page-title', 'Listagem de Funcionários') {{-- Título mais descritivo para a página --}}

@section('content')

<div class="min-h-screen bg-gray-100">
    <div class="flex flex-1"> {{-- Container principal flex --}}

        <!-- Sidebar Secundária (Funcionalidades) -->
        <aside class="hidden md:flex md:flex-col w-64 bg-white border-r border-gray-200 shadow-lg rounded-r-lg">
            <div class="px-6 py-4">
                <h3 class="text-lg font-semibold text-gray-700">Funcionalidades</h3>
            </div>
            <nav class="flex-1 px-4 py-2 space-y-1">
                <a href="{{ route('funcionarios.index') }}"
                   class="flex items-center px-3 py-2 text-sm font-medium rounded-md group
                          {{ request()->routeIs('funcionarios.index') ? 'bg-indigo-600 text-white shadow-md' : 'text-gray-600 hover:bg-indigo-50 hover:text-indigo-700' }}">
                    <svg class="mr-3 h-6 w-6 {{ request()->routeIs('funcionarios.index') ? 'text-white' : 'text-gray-400 group-hover:text-indigo-500' }}" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                    </svg>
                    <span class="truncate">Funcionários</span>
                </a>
                <a href="{{ route('funcionarios.cadastrar_funcionarios') }}"
                   class="flex items-center px-3 py-2 text-sm font-medium rounded-md group
                          {{ request()->routeIs('funcionarios.cadastrar_funcionarios') ? 'bg-indigo-600 text-white shadow-md' : 'text-gray-600 hover:bg-indigo-50 hover:text-indigo-700' }}">
                    <svg class="mr-3 h-6 w-6 {{ request()->routeIs('funcionarios.cadastrar_funcionarios') ? 'text-white' : 'text-gray-400 group-hover:text-indigo-500' }}" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a1.875 1.875 0 011.875-1.875h.375c1.02 0 1.875.83 1.875 1.875v.375c0 1.02-.83 1.875-1.875 1.875h-.375A1.875 1.875 0 0112 11.25v-.375zM6.375 15.375c0-1.02.83-1.875 1.875-1.875h.375c1.02 0 1.875.83 1.875 1.875v.375c0 1.02-.83 1.875-1.875 1.875h-.375A1.875 1.875 0 016.375 15.375V15.375z" />
                    </svg>
                    <span class="truncate">Novo Funcionário</span>
                </a>
                
            </nav>
        </aside>

        <!-- Conteúdo Principal -->
        <main class="flex-1 p-6 md:p-10 overflow-x-auto"> {{-- Adicionado overflow-x-auto para tabelas largas --}}

            {{-- Mensagens de Sucesso/Erro --}}
            @if (session('success'))
                <div class="mb-6 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-md shadow-md" role="alert">
                    <p class="font-bold">Sucesso!</p>
                    <p>{{ session('success') }}</p>
                </div>
            @endif
            @if (session('error'))
                <div class="mb-6 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-md shadow-md" role="alert">
                    <p class="font-bold">Erro!</p>
                    <p>{{ session('error') }}</p>
                </div>
            @endif

            {{-- Se você removeu with('user', $user) do redirect, esta parte não é necessária --}}
            {{-- @if (session('user'))
                <?php $user_session = session('user'); ?>
                <div class="mb-6 bg-blue-100 border-l-4 border-blue-500 text-blue-700 p-4 rounded-md shadow-md">
                    <p>Funcionário recém-cadastrado: <strong>{{ $user_session->name }}</strong> ({{ $user_session->email }})</p>
                </div>
            @endif --}}

            <!-- Cabeçalho da Lista e Ações -->
            <div class="mb-6 flex flex-col sm:flex-row items-center justify-between gap-4">
                
                <div class="flex items-center space-x-3 w-full sm:w-auto">
                    {{-- Formulário de Busca (funcionalidade de backend não incluída aqui) --}}
                    <form action="{{ route('funcionarios.index') }}" method="GET" class="relative flex-grow sm:flex-grow-0">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}"
                               class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md leading-5 bg-white placeholder-gray-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                               placeholder="Buscar Funcionário...">
                    </form>
                    @can('create', \App\Models\User::class) {{-- Protege o botão de cadastro --}}
                    <a href="{{ route('funcionarios.cadastrar_funcionarios') }}"
                       class="inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 whitespace-nowrap">
                        <svg class="mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z" />
                        </svg>
                        Novo Funcionário
                    </a>
                    @endcan
                </div>
            </div>

            <!-- Lista de Funcionários -->
            <div class="bg-white shadow-xl overflow-hidden sm:rounded-lg">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Funcionário
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Contato
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Cargo / Nível
                                </th>
                                
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Admissão
                                </th>
                                <th scope="col" class="relative px-6 py-3">
                                    <span class="sr-only">Ações</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($funcionarios as $funcionario)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-10 w-10">
                                                @if($funcionario->photo)
                                                    <img class="h-10 w-10 rounded-full object-cover" src="{{ asset('storage/' . $funcionario->photo) }}" alt="{{ $funcionario->name }}">
                                                @else
                                                    <span class="inline-flex items-center justify-center h-10 w-10 rounded-full bg-gray-300">
                                                        <span class="text-sm font-medium leading-none text-white">{{ strtoupper(substr($funcionario->name, 0, 1)) }}</span>
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900">{{ $funcionario->name }}</div>
                                                <div class="text-sm text-gray-500">{{ $funcionario->usuario }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ $funcionario->email }}</div>
                                        <div class="text-sm text-gray-500">{{ $funcionario->telefone ?? 'N/A' }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        <div>{{ $funcionario->cargo ?? 'N/A' }}</div>
                                        <div class="text-xs text-indigo-600 font-semibold">{{ ucfirst($funcionario->nivel_acesso) }}</div>
                                    </td>
                                    
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $funcionario->data_admissao ? \Carbon\Carbon::parse($funcionario->data_admissao)->format('d/m/Y') : 'N/A' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                     
                                        <a href="{{ route('funcionarios.show', $funcionario->id) }}" class="text-indigo-600 hover:text-indigo-900" title="Ver Detalhes">
                                            <svg class="inline h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                <path d="M10 12.5a2.5 2.5 0 100-5 2.5 2.5 0 000 5z" />
                                                <path fill-rule="evenodd" d="M.664 10.59a1.651 1.651 0 010-1.186A10.004 10.004 0 0110 3c4.257 0 7.893 2.66 9.336 6.41.147.381.146.804 0 1.186A10.004 10.004 0 0110 17c-4.257 0-7.893-2.66-9.336-6.41zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd" />
                                            </svg>
                                        </a>
                                        

                                        @can('update', $funcionario) {{-- Protege ações de edição/exclusão --}}
                                        <a href="{{ route('funcionarios.editar_funcionarios', $funcionario->id) }}" class="text-blue-600 hover:text-blue-900" title="Editar">
                                            <svg class="inline h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                <path d="M2.695 14.763l-1.262 3.154a.5.5 0 00.65.65l3.155-1.262a4 4 0 001.343-.885L17.5 5.5a2.121 2.121 0 00-3-3L3.58 13.42a4 4 0 00-.885 1.343z" />
                                            </svg>
                                        </a>
                                        <form action="{{ route('funcionarios.destroy', $funcionario->id) }}" method="POST" class="inline" onsubmit="return confirm('Tem certeza que deseja excluir este funcionário? Esta ação não pode ser desfeita.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900" title="Excluir">
                                                <svg class="inline h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                    <path fill-rule="evenodd" d="M8.75 1A2.75 2.75 0 006 3.75v.443c-.795.077-1.58.177-2.365.298a.75.75 0 10.23 1.482l.149-.022.841 10.518A2.75 2.75 0 007.596 19h4.807a2.75 2.75 0 002.742-2.53l.841-10.52.149.023a.75.75 0 00.23-1.482A41.03 41.03 0 0014 4.193V3.75A2.75 2.75 0 0011.25 1h-2.5zM10 4c.84 0 1.673.025 2.5.075V3.75c0-.69-.56-1.25-1.25-1.25h-2.5c-.69 0-1.25.56-1.25 1.25v.325C8.327 4.025 9.16 4 10 4zM8.58 7.72a.75.75 0 00-1.5.06l.3 7.5a.75.75 0 101.5-.06l-.3-7.5zm4.34.06a.75.75 0 10-1.5-.06l-.3 7.5a.75.75 0 101.5.06l.3-7.5z" clip-rule="evenodd" />
                                                </svg>
                                            </button>
                                        </form>
                                        @endcan
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center">
                                        <div class="text-center">
                                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                                <path vector-effect="non-scaling-stroke" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m-9 1V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z" />
                                            </svg>
                                            <h3 class="mt-2 text-sm font-medium text-gray-900">Nenhum funcionário encontrado</h3>
                                            <p class="mt-1 text-sm text-gray-500">
                                                @if(request('search'))
                                                    Nenhum funcionário corresponde à sua busca "{{ request('search') }}".
                                                @else
                                                    Cadastre o primeiro funcionário para começar.
                                                @endif
                                            </p>
                                            @can('create', \App\Models\User::class)
                                            <div class="mt-6">
                                                <a href="{{ route('funcionarios.cadastrar_funcionarios') }}"
                                                   class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                                    <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                        <path d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z" />
                                                    </svg>
                                                    Novo Funcionário
                                                </a>
                                            </div>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Paginação -->
                @if ($funcionarios->hasPages())
                <div class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6">
                    {{ $funcionarios->links() }} 
                </div>
                @endif
            </div>
        </main>
    </div>
</div>
@endsection

@section('scripts')
{{-- Se precisar de JS específico para esta página (ex: para modais mais complexos) --}}
@endsection