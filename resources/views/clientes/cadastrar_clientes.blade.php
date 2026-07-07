@extends('layout.app')

@section('title', 'Cadastro de Clientes - Ateliah') {{-- Ajuste no título para consistência --}}
@section('page-title', 'Clientes') {{-- Ajuste no page-title para consistência --}}

@section('content')
    <!-- Main content -->
    <div class="flex flex-1 overflow-hidden">
        <!-- Sidebar secundário (Funcionalidades) -->
        <div class="hidden md:flex md:flex-col w-72 border-r border-gray-200 bg-white rounded-lg shadow-lg mr-6"> {{-- Aumentei um pouco a largura para w-72 e adicionei mr-6 --}}
            <div class="pt-6 pb-2 px-4">
                <h3 class="text-lg font-semibold text-gray-800"><i class="fas fa-cogs mr-2 text-indigo-600"></i>Funcionalidades</h3>
            </div>
            <div class="flex-1 px-4 py-2 overflow-y-auto">
                <nav class="space-y-1">
                    <a href="{{ route('dashboard.clientes') }}" {{-- Mantido como está --}}
                        class="flex items-center px-3 py-2 text-sm font-medium text-gray-700 rounded-md hover:bg-indigo-100 hover:text-indigo-600 group"> {{-- Estilo do link não ativo --}}
                        <i class="fas fa-list-ul mr-3 text-gray-500 group-hover:text-indigo-500"></i> {{-- Ícone ajustado --}}
                        <span>Clientes Cadastrados</span>
                    </a>
                    <a href="{{ route('clientes.cadastrar_clientes') }}" {{-- Mantido como está --}}
                        class="flex items-center px-3 py-2 text-sm font-medium text-white bg-indigo-600 rounded-md group"> {{-- Estilo do link ativo --}}
                        <i class="fas fa-user-plus mr-3"></i> {{-- Ícone ajustado --}}
                        <span>Novo Cliente</span>
                    </a>
                    {{-- Você pode adicionar outros links relacionados a Clientes aqui --}}
                </nav>
            </div>
        </div>

        <!-- Área principal do formulário -->
        <div class="flex-1 overflow-y-auto">
            <div class="bg-white shadow-xl rounded-lg">
                <!-- Cabeçalho do Formulário -->
                <div class="px-6 py-4 bg-indigo-600 rounded-t-lg flex justify-between items-center">
                    <h3 class="text-xl font-semibold text-white"><i class="fas fa-user-plus mr-2"></i>Cadastro de Novo Cliente</h3>
                     {{-- <p class="text-sm text-indigo-200">Preencha os dados do cliente.</p> --}} {{-- Opcional: subtitulo --}}
                </div>

                <form class="p-6 space-y-8" method="POST" action="{{ route('clientes.store') }}">
                    @csrf

                    <!-- Seção: Dados Pessoais -->
                    <fieldset class="border border-gray-300 p-4 rounded-md shadow-sm">
                        <legend class="text-lg font-semibold text-indigo-700 px-2"><i class="fas fa-id-card mr-2"></i>Dados Pessoais</legend>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                            <!-- Nome completo -->
                            <div class="md:col-span-2">
                                <label for="name" class="block text-sm font-medium text-gray-700">Nome Completo <span class="text-red-500">*</span></label>
                                <input type="text" name="name" id="name" required
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5">
                            </div>

                            <!-- CPF -->
                            <div>
                                <label for="cpf" class="block text-sm font-medium text-gray-700">CPF</label>
                                <input type="text" name="cpf" id="cpf" placeholder="000.000.000-00"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5">
                            </div>

                            <!-- Telefone -->
                            <div>
                                <label for="telefone" class="block text-sm font-medium text-gray-700">Telefone <span class="text-red-500">*</span></label>
                                <input type="tel" name="telefone" id="telefone" placeholder="(00) 00000-0000" required
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5">
                            </div>

                            <!-- Email -->
                            <div class="md:col-span-2">
                                <label for="email" class="block text-sm font-medium text-gray-700">E-mail</label>
                                <input type="email" name="email" id="email" placeholder="exemplo@dominio.com"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5">
                            </div>
                        </div>
                    </fieldset>

                    <!-- Seção: Endereço -->
                    <fieldset class="border border-gray-300 p-4 rounded-md shadow-sm">
                        <legend class="text-lg font-semibold text-indigo-700 px-2"><i class="fas fa-map-marker-alt mr-2"></i>Endereço</legend>
                        <div class="grid grid-cols-1 md:grid-cols-6 gap-6 mt-4"> {{-- Usando 6 colunas para melhor distribuição dos campos de endereço --}}
                            <!-- Endereço - Rua -->
                            <div class="md:col-span-4">
                                <label for="endereco" class="block text-sm font-medium text-gray-700">Logradouro (Rua, Avenida, etc.)</label>
                                <input type="text" name="endereco" id="endereco" placeholder="Ex: Rua das Palmeiras"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5">
                            </div>

                            <!-- Número -->
                            <div class="md:col-span-2">
                                <label for="numero" class="block text-sm font-medium text-gray-700">Número</label>
                                <input type="text" name="numero" id="numero" placeholder="Ex: 123"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5">
                            </div>

                            <!-- Complemento -->
                            <div class="md:col-span-3">
                                <label for="complemento" class="block text-sm font-medium text-gray-700">Complemento</label>
                                <input type="text" name="complemento" id="complemento" placeholder="Ex: Apto 101, Bloco B"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5">
                            </div>

                            <!-- Bairro -->
                            <div class="md:col-span-3">
                                <label for="bairro" class="block text-sm font-medium text-gray-700">Bairro</label>
                                <input type="text" name="bairro" id="bairro"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5">
                            </div>

                            <!-- Cidade -->
                            <div class="md:col-span-2">
                                <label for="cidade" class="block text-sm font-medium text-gray-700">Cidade</label>
                                <input type="text" name="cidade" id="cidade"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5">
                            </div>

                            <!-- Estado -->
                            <div class="md:col-span-2">
                                <label for="estado" class="block text-sm font-medium text-gray-700">Estado</label>
                                <select id="estado" name="estado"
                                    class="mt-1 block w-full py-2.5 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                    <option value="">Selecione...</option>
                                    <option value="AC">Acre</option>
                                    <option value="AL">Alagoas</option>
                                    <option value="AP">Amapá</option>
                                    <option value="AM">Amazonas</option>
                                    <option value="BA">Bahia</option>
                                    <option value="CE">Ceará</option>
                                    <option value="DF">Distrito Federal</option>
                                    <option value="ES">Espírito Santo</option>
                                    <option value="GO">Goiás</option>
                                    <option value="MA">Maranhão</option>
                                    <option value="MT">Mato Grosso</option>
                                    <option value="MS">Mato Grosso do Sul</option>
                                    <option value="MG">Minas Gerais</option>
                                    <option value="PA">Pará</option>
                                    <option value="PB">Paraíba</option>
                                    <option value="PR">Paraná</option>
                                    <option value="PE">Pernambuco</option>
                                    <option value="PI">Piauí</option>
                                    <option value="RJ">Rio de Janeiro</option>
                                    <option value="RN">Rio Grande do Norte</option>
                                    <option value="RS">Rio Grande do Sul</option>
                                    <option value="RO">Rondônia</option>
                                    <option value="RR">Roraima</option>
                                    <option value="SC">Santa Catarina</option>
                                    <option value="SP">São Paulo</option>
                                    <option value="SE">Sergipe</option>
                                    <option value="TO">Tocantins</option>
                                </select>
                            </div>

                            <!-- CEP -->
                            <div class="md:col-span-2">
                                <label for="cep" class="block text-sm font-medium text-gray-700">CEP</label>
                                <input type="text" name="cep" id="cep" placeholder="00000-000"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5">
                            </div>
                        </div>
                    </fieldset>

                    <!-- Seção: Observações -->
                    <fieldset class="border border-gray-300 p-4 rounded-md shadow-sm">
                        <legend class="text-lg font-semibold text-indigo-700 px-2"><i class="far fa-comment-dots mr-2"></i>Observações</legend>
                        <div class="mt-4">
                            {{-- Removido o col-span-2 daqui, pois o fieldset já cuida do container --}}
                            <label for="observacoes" class="sr-only">Observações</label> {{-- sr-only se a legend já descreve bem --}}
                            <textarea id="observacoes" name="observacoes" rows="4" placeholder="Adicione quaisquer observações relevantes sobre o cliente..."
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5"></textarea>
                        </div>
                    </fieldset>

                    <!-- Botões de Ação -->
                    <div class="mt-8 flex items-center justify-end space-x-4 border-t border-gray-200 pt-6">
                        <a href="{{ route('dashboard.clientes') }}" {{-- Link para cancelar e voltar para a lista --}}
                            class="px-6 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition ease-in-out duration-150">
                            Cancelar
                        </a>
                        <button type="submit"
                            class="px-6 py-2.5 text-sm font-medium text-white bg-indigo-600 border border-transparent rounded-md shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition ease-in-out duration-150">
                            <i class="fas fa-save mr-2"></i>Salvar Cliente
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection