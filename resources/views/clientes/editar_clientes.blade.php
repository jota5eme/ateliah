@extends('layout.app')

@section('title', 'Editar Cliente - Ateliah')
@section('page-title', 'Clientes') {{-- Mantendo "Clientes" como título da página principal para consistência --}}

@section('content')

    <!-- Main content -->
    <div class="flex flex-1 overflow-hidden">
        <!-- Sidebar secundário (Funcionalidades) -->
        <div class="hidden md:flex md:flex-col w-72 border-r border-gray-200 bg-white rounded-lg shadow-lg mr-6">
            <div class="pt-6 pb-2 px-4">
                <h3 class="text-lg font-semibold text-gray-800"><i class="fas fa-cogs mr-2 text-indigo-600"></i>Funcionalidades</h3>
            </div>
            <div class="flex-1 px-4 py-2 overflow-y-auto">
                <nav class="space-y-1">
                    <a href="{{ route('dashboard.clientes') }}"
                        class="flex items-center px-3 py-2 text-sm font-medium text-gray-700 rounded-md hover:bg-indigo-100 hover:text-indigo-600 group">
                        <i class="fas fa-list-ul mr-3 text-gray-500 group-hover:text-indigo-500"></i>
                        <span>Clientes Cadastrados</span>
                    </a>
                    <a href="{{ route('clientes.cadastrar_clientes') }}"
                        class="flex items-center px-3 py-2 text-sm font-medium text-gray-700 rounded-md hover:bg-indigo-100 hover:text-indigo-600 group">
                        <i class="fas fa-user-plus mr-3 text-gray-500 group-hover:text-indigo-500"></i>
                        <span>Novo Cliente</span>
                    </a>
                    {{-- O link "Editar Cliente" pode ser dinâmico ou removido se a navegação for sempre a partir da lista --}}
                    <a href="{{ route('clientes.editar_clientes', $cliente->id) }}" {{-- Link para a própria página de edição, se necessário --}}
                        class="flex items-center px-3 py-2 text-sm font-medium text-white bg-indigo-600 rounded-md group"> {{-- Link ativo --}}
                        <i class="fas fa-edit mr-3"></i>
                        <span>Editar Cliente</span>
                    </a>
                </nav>
            </div>
        </div>

        <!-- Área principal do formulário -->
        <div class="flex-1 overflow-y-auto">
            <div class="bg-white shadow-xl rounded-lg">
                <!-- Cabeçalho do Formulário -->
                <div class="px-6 py-4 bg-indigo-600 rounded-t-lg flex justify-between items-center">
                    <h3 class="text-xl font-semibold text-white"><i class="fas fa-edit mr-2"></i>Editar Cliente: {{ $cliente->name }}</h3>
                    {{-- <p class="text-sm text-indigo-200">Atualize os dados do cliente.</p> --}}
                </div>

                <form class="p-6 space-y-8" method="POST" action="{{ route('clientes.update', $cliente->id) }}">
                    @csrf
                    @method('PUT')

                    <!-- Seção: Dados Pessoais -->
                    <fieldset class="border border-gray-300 p-4 rounded-md shadow-sm">
                        <legend class="text-lg font-semibold text-indigo-700 px-2"><i class="fas fa-id-card mr-2"></i>Dados Pessoais</legend>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                            <!-- Nome completo -->
                            <div class="md:col-span-2">
                                <label for="name" class="block text-sm font-medium text-gray-700">Nome Completo <span class="text-red-500">*</span></label>
                                <input type="text" name="name" id="name" value="{{ old('name', $cliente->name) }}" required
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5">
                                @error('name')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p> {{-- text-xs para erros --}}
                                @enderror
                            </div>

                            <!-- CPF -->
                            <div>
                                <label for="cpf" class="block text-sm font-medium text-gray-700">CPF</label>
                                <input type="text" name="cpf" id="cpf" placeholder="000.000.000-00" value="{{ old('cpf', $cliente->cpf) }}"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5">
                                @error('cpf')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Telefone -->
                            <div>
                                <label for="telefone" class="block text-sm font-medium text-gray-700">Telefone <span class="text-red-500">*</span></label>
                                <input type="tel" name="telefone" id="telefone" placeholder="(00) 00000-0000" value="{{ old('telefone', $cliente->telefone) }}" required
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5">
                                @error('telefone')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div class="md:col-span-2">
                                <label for="email" class="block text-sm font-medium text-gray-700">E-mail</label>
                                <input type="email" name="email" id="email" value="{{ old('email', $cliente->email) }}" placeholder="exemplo@dominio.com"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5">
                                @error('email')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </fieldset>

                    <!-- Seção: Endereço -->
                    <fieldset class="border border-gray-300 p-4 rounded-md shadow-sm">
                        <legend class="text-lg font-semibold text-indigo-700 px-2"><i class="fas fa-map-marker-alt mr-2"></i>Endereço</legend>
                        <div class="grid grid-cols-1 md:grid-cols-6 gap-6 mt-4">
                            <!-- Endereço - Rua -->
                            <div class="md:col-span-4">
                                <label for="endereco" class="block text-sm font-medium text-gray-700">Logradouro (Rua, Avenida, etc.)</label>
                                <input type="text" name="endereco" id="endereco" placeholder="Ex: Rua das Palmeiras" value="{{ old('endereco', $cliente->endereco) }}"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5">
                                @error('endereco')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Número -->
                            <div class="md:col-span-2">
                                <label for="numero" class="block text-sm font-medium text-gray-700">Número</label>
                                <input type="text" name="numero" id="numero" value="{{ old('numero', $cliente->numero) }}" placeholder="Ex: 123"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5">
                                @error('numero')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Complemento -->
                            <div class="md:col-span-3">
                                <label for="complemento" class="block text-sm font-medium text-gray-700">Complemento</label>
                                <input type="text" name="complemento" id="complemento" value="{{ old('complemento', $cliente->complemento) }}" placeholder="Ex: Apto 101, Bloco B"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5">
                                @error('complemento')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Bairro -->
                            <div class="md:col-span-3">
                                <label for="bairro" class="block text-sm font-medium text-gray-700">Bairro</label>
                                <input type="text" name="bairro" id="bairro" value="{{ old('bairro', $cliente->bairro) }}"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5">
                                @error('bairro')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Cidade -->
                            <div class="md:col-span-2">
                                <label for="cidade" class="block text-sm font-medium text-gray-700">Cidade</label>
                                <input type="text" name="cidade" id="cidade" value="{{ old('cidade', $cliente->cidade) }}"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5">
                                @error('cidade')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Estado -->
                            <div class="md:col-span-2">
                                <label for="estado" class="block text-sm font-medium text-gray-700">Estado</label>
                                <select id="estado" name="estado"
                                    class="mt-1 block w-full py-2.5 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                    <option value="">Selecione...</option>
                                    <option value="AC" @selected(old('estado', $cliente->estado) == 'AC')>Acre</option>
                                    <option value="AL" @selected(old('estado', $cliente->estado) == 'AL')>Alagoas</option>
                                    <option value="AP" @selected(old('estado', $cliente->estado) == 'AP')>Amapá</option>
                                    <option value="AM" @selected(old('estado', $cliente->estado) == 'AM')>Amazonas</option>
                                    <option value="BA" @selected(old('estado', $cliente->estado) == 'BA')>Bahia</option>
                                    <option value="CE" @selected(old('estado', $cliente->estado) == 'CE')>Ceará</option>
                                    <option value="DF" @selected(old('estado', $cliente->estado) == 'DF')>Distrito Federal</option>
                                    <option value="ES" @selected(old('estado', $cliente->estado) == 'ES')>Espírito Santo</option>
                                    <option value="GO" @selected(old('estado', $cliente->estado) == 'GO')>Goiás</option>
                                    <option value="MA" @selected(old('estado', $cliente->estado) == 'MA')>Maranhão</option>
                                    <option value="MT" @selected(old('estado', $cliente->estado) == 'MT')>Mato Grosso</option>
                                    <option value="MS" @selected(old('estado', $cliente->estado) == 'MS')>Mato Grosso do Sul</option>
                                    <option value="MG" @selected(old('estado', $cliente->estado) == 'MG')>Minas Gerais</option>
                                    <option value="PA" @selected(old('estado', $cliente->estado) == 'PA')>Pará</option>
                                    <option value="PB" @selected(old('estado', $cliente->estado) == 'PB')>Paraíba</option>
                                    <option value="PR" @selected(old('estado', $cliente->estado) == 'PR')>Paraná</option>
                                    <option value="PE" @selected(old('estado', $cliente->estado) == 'PE')>Pernambuco</option>
                                    <option value="PI" @selected(old('estado', $cliente->estado) == 'PI')>Piauí</option>
                                    <option value="RJ" @selected(old('estado', $cliente->estado) == 'RJ')>Rio de Janeiro</option>
                                    <option value="RN" @selected(old('estado', $cliente->estado) == 'RN')>Rio Grande do Norte</option>
                                    <option value="RS" @selected(old('estado', $cliente->estado) == 'RS')>Rio Grande do Sul</option>
                                    <option value="RO" @selected(old('estado', $cliente->estado) == 'RO')>Rondônia</option>
                                    <option value="RR" @selected(old('estado', $cliente->estado) == 'RR')>Roraima</option>
                                    <option value="SC" @selected(old('estado', $cliente->estado) == 'SC')>Santa Catarina</option>
                                    <option value="SP" @selected(old('estado', $cliente->estado) == 'SP')>São Paulo</option>
                                    <option value="SE" @selected(old('estado', $cliente->estado) == 'SE')>Sergipe</option>
                                    <option value="TO" @selected(old('estado', $cliente->estado) == 'TO')>Tocantins</option>
                                </select>
                                @error('estado')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- CEP -->
                            <div class="md:col-span-2">
                                <label for="cep" class="block text-sm font-medium text-gray-700">CEP</label>
                                <input type="text" name="cep" id="cep" placeholder="00000-000" value="{{ old('cep', $cliente->cep) }}"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5">
                                @error('cep')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </fieldset>

                    <!-- Seção: Configurações e Observações -->
                    <fieldset class="border border-gray-300 p-4 rounded-md shadow-sm">
                        <legend class="text-lg font-semibold text-indigo-700 px-2"><i class="fas fa-cog mr-2"></i>Configurações e Observações</legend>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                             <!-- Status Ativo -->
                             <div class="md:col-span-1"> {{-- Ocupa metade da largura em telas médias/grandes --}}
                                <label for="ativo" class="block text-sm font-medium text-gray-700 mb-1">Status do Cliente</label>
                                <div class="flex items-center p-2.5 border border-gray-300 rounded-md shadow-sm">
                                    <input type="checkbox" name="ativo" id="ativo" value="1"
                                        @checked(old('ativo', $cliente->ativo ?? true)) {{-- Assume true se $cliente->ativo for null na criação --}}
                                        class="h-5 w-5 text-indigo-600 border-gray-400 rounded focus:ring-indigo-500 focus:ring-offset-0">
                                    <label for="ativo" class="ml-3 block text-sm font-medium text-gray-800">
                                        Cliente Ativo
                                    </label>
                                </div>
                                <p class="mt-1 text-xs text-gray-500">Desmarque para inativar o cliente no sistema.</p>
                                @error('ativo')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Observações -->
                            <div class="md:col-span-2"> {{-- Ocupa a largura total em telas médias/grandes --}}
                                <label for="observacoes" class="block text-sm font-medium text-gray-700">Observações</label>
                                <textarea id="observacoes" name="observacoes" rows="4" placeholder="Adicione quaisquer observações relevantes sobre o cliente..."
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5">{{ old('observacoes', $cliente->observacoes) }}</textarea>
                                @error('observacoes')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </fieldset>

                    <!-- Botões de Ação -->
                    <div class="mt-8 flex items-center justify-end space-x-4 border-t border-gray-200 pt-6">
                        <a href="{{ route('dashboard.clientes') }}"
                            class="px-6 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition ease-in-out duration-150">
                            Cancelar
                        </a>
                        <button type="submit"
                            class="px-6 py-2.5 text-sm font-medium text-white bg-indigo-600 border border-transparent rounded-md shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition ease-in-out duration-150">
                            <i class="fas fa-sync-alt mr-2"></i>Atualizar Cliente
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection