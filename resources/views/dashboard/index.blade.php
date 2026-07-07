@extends('layout.app')

@section('title', 'Dashboard - Ateliah')
@section('page-title', 'Dashboard')

@section('content')
    <!-- Main content area -->
    <main class="flex-1 overflow-y-auto p-6 space-y-8">

        <!-- Seção de Cards de Estatísticas Rápidas -->
        <section>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                {{-- Card: Ordens em Aberto --}}
                <div class="bg-white shadow-xl rounded-lg p-5 transform hover:scale-105 transition-transform duration-300 ease-out">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 p-3 mr-4 bg-indigo-100 rounded-lg">
                            <i class="fas fa-scroll text-2xl text-indigo-600"></i> {{-- Sugestão: Pergaminho/Lista de Pedidos --}}
                            {{-- Alternativas: fas fa-clipboard-list, fas fa-book-open --}}
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Ordens em Aberto</p>
                            <p class="text-3xl font-bold text-gray-800">{{$grupoStatus['aberta']}}</p>
                        </div>
                    </div>
                </div>
                {{-- Card: Finalizadas Hoje --}}
                <div class="bg-white shadow-xl rounded-lg p-5 transform hover:scale-105 transition-transform duration-300 ease-out">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 p-3 mr-4 bg-green-100 rounded-lg">
                            <i class="fas fa-gift text-2xl text-green-600"></i> {{-- Sugestão: Presente/Pacote pronto --}}
                            {{-- Alternativas: fas fa-check-circle (mais genérico), fas fa-star (qualidade) --}}
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Finalizadas Hoje</p>
                            <p class="text-3xl font-bold text-gray-800">{{$grupoStatus['finalizada']}}</p>
                        </div>
                    </div>
                </div>
                {{-- Card: Prazo Próximo --}}
                <div class="bg-white shadow-xl rounded-lg p-5 transform hover:scale-105 transition-transform duration-300 ease-out">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 p-3 mr-4 bg-orange-100 rounded-lg"> 
                            <i class="far fa-clock text-2xl text-orange-600"></i> {{-- Sugestão: Relógio (outline para suavidade) --}}
                            {{-- Alternativas: fas fa-hourglass-half --}}
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Aguardando Material</p>
                            <p class="text-3xl font-bold text-gray-800">{{$grupoStatus['aguardando_material']}}</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Seção de Ordens Recentes -->
        <section class="bg-white shadow-xl rounded-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h3 class="text-xl font-semibold text-gray-800 flex items-center">
                    <i class="fas fa-stream mr-3 text-indigo-600"></i> {{-- Sugestão: Fluxo/Lista --}}
                    {{-- Alternativas: fas fa-list-alt --}}
                    Ordens de Serviço Recentes
                </h3>
                <a href="{{ route('ordens_servicos.index')}}" class="text-sm font-medium text-indigo-600 hover:text-indigo-800 transition-colors duration-300">
                    Ver Todas <i class="fas fa-long-arrow-alt-right ml-1 text-xs"></i> {{-- Seta mais suave --}}
                </a>
            </div>
            <div class="divide-y divide-gray-200">
                <ul>
                    {{-- Item OS Recente 1 --}}
                    
                    @foreach ($ordensRecentes as $ordemServicoRecente)
                    <li class="hover:bg-gray-50 transition-colors duration-150">
                        <a href="#" class="block px-6 py-4">
                            <div class="flex items-center justify-between">
                                <div class="flex-1 min-w-0">
                                    <p class="text-md font-semibold text-indigo-700 truncate">{{$ordemServicoRecente->numero_os}} - 
                                        
                                        {{--$ordemServicoRecente->ItemServico->descricao--}}</p>

                                    <p class="mt-1 text-sm text-gray-600"><span class="font-medium">Cliente:</span> {{$ordemServicoRecente->Client->name}}</p>
                                    <p class="mt-1 text-xs text-gray-500"><span class="font-medium">Prazo:</span> 05/05/2025</p>
                                </div>
                                <div class="ml-4 flex-shrink-0">
                                    <span class="px-3 py-1 text-xs font-semibold leading-5 rounded-full bg-green-100 text-green-800">
                                        {{ $ordemServicoRecente->status }}
                                    </span>
                                </div>
                            </div>
                        </a>
                    </li>
                    @endforeach
                    
                </ul>
            </div>
             @if(false)
            <div class="px-6 py-3 bg-gray-50 text-right">
                <a href="#" class="text-sm font-medium text-indigo-600 hover:text-indigo-800">
                    Carregar mais ordens...
                </a>
            </div>
            @endif
        </section>

        <!-- Seção de Clientes Recentes e Serviços Populares (Grid) -->
        <section class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            {{-- Card: Clientes Recentes --}}
            <div class="bg-white shadow-xl rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-xl font-semibold text-gray-800 flex items-center">
                        <i class="fas fa-users  mr-3 text-indigo-600"></i> 
                        {{-- Alternativas: far fa-user-circle, fas fa-users --}}
                        Clientes Recentes
                    </h3>
                </div>
                <ul class="divide-y divide-gray-200">
                    @foreach ($clientesRecemCriados as $clienteRecente)
                    <li class="px-6 py-4 hover:bg-gray-50 transition-colors duration-150">
                        <a href="#" class="flex items-center space-x-4">
                            
                            <div class="flex-1">
                                <p class="text-sm font-semibold text-gray-900">{{$clienteRecente->name}}</p>
                                <p class="text-xs text-gray-500">{{ $clienteRecente->created_at->format('d/m/Y') }}</p>
                            </div>
                            <i class="fas fa-angle-right text-gray-400 text-xs"></i> {{-- Seta ângulo mais suave --}}
                        </a>
                    </li>
                    
                    @endforeach
                </ul>
                 @if(true)
                <div class="px-6 py-3 bg-gray-50 border-t border-gray-200 text-center">
                    <a href="{{ route('dashboard.clientes')}}" class="text-sm font-medium text-indigo-600 hover:text-indigo-800">
                        Ver todos os clientes <i class="fas fa-long-arrow-alt-right ml-1 text-xs"></i>
                    </a>
                </div>
                @endif
            </div>

            {{-- Card: Serviços Populares --}}
            <div class="bg-white shadow-xl rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-xl font-semibold text-gray-800 flex items-center">
                        <i class="fas fa-palette mr-3 text-indigo-600"></i> {{-- Sugestão: Paleta de cores/Criatividade --}}
                       
                        Serviços Mais Realizados
                    </h3>
                </div>
                
                <div class="p-6 space-y-5">
                    @foreach ($percentualServicos as $servico)
                    <div>
                        <div class="flex justify-between items-center mb-1">
                            <h4 class="text-sm font-medium text-gray-800">{{ Illuminate\Support\Str::limit($servico['nome'], 30) }}</h4>
                            <span class="text-xs font-semibold text-indigo-600">{{ $servico['percentual'] }}</span>
                        </div>
                        <div class="w-full h-2.5 bg-indigo-100 rounded-full"> 
                            <div class="h-2.5 bg-gradient-to-r from-indigo-500 to-purple-500 rounded-full" style="width: 75%"></div>
                        </div>
                    </div>
                  
                 @endforeach                                        
                </div>
                
            </div>
        </section>

    </main>
@endsection

@section('js')
    <script>
        
    </script>
@endsection