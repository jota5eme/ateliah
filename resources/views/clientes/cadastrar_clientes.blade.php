@extends('layout.app')

@section('title', 'Cadastro de Clientes - Ateliah')
@section('page-title', 'Clientes')
@section('page-subtitle', 'Cadastrar novo cliente')

@section('content')
    <div class="bg-white border border-border rounded-2xl shadow-soft max-w-4xl">
        <form class="p-6 space-y-8" method="POST" action="{{ route('clientes.store') }}">
            @csrf

            <!-- Seção: Dados Pessoais -->
            <fieldset class="border border-border p-4 rounded-xl">
                <legend class="text-sm font-semibold text-primary px-2"><i class="fas fa-id-card mr-2"></i>Dados Pessoais</legend>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                    <div class="md:col-span-2">
                        <label for="name" class="block text-sm font-medium text-gray-700">Nome Completo <span class="text-error">*</span></label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" required
                            class="mt-1 block w-full h-12 px-4 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                        @error('name') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="cpf" class="block text-sm font-medium text-gray-700">CPF</label>
                        <input type="text" name="cpf" id="cpf" placeholder="000.000.000-00" value="{{ old('cpf') }}"
                            class="mt-1 block w-full h-12 px-4 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                        @error('cpf') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="telefone" class="block text-sm font-medium text-gray-700">Telefone <span class="text-error">*</span></label>
                        <input type="tel" name="telefone" id="telefone" placeholder="(00) 00000-0000" value="{{ old('telefone') }}" required
                            class="mt-1 block w-full h-12 px-4 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                        @error('telefone') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="email" class="block text-sm font-medium text-gray-700">E-mail</label>
                        <input type="email" name="email" id="email" placeholder="exemplo@dominio.com" value="{{ old('email') }}"
                            class="mt-1 block w-full h-12 px-4 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                        @error('email') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                </div>
            </fieldset>

            <!-- Seção: Endereço -->
            <fieldset class="border border-border p-4 rounded-xl">
                <legend class="text-sm font-semibold text-primary px-2"><i class="fas fa-map-marker-alt mr-2"></i>Endereço</legend>
                <div class="grid grid-cols-1 md:grid-cols-6 gap-6 mt-4">
                    <div class="md:col-span-4">
                        <label for="endereco" class="block text-sm font-medium text-gray-700">Logradouro (Rua, Avenida, etc.)</label>
                        <input type="text" name="endereco" id="endereco" placeholder="Ex: Rua das Palmeiras" value="{{ old('endereco') }}"
                            class="mt-1 block w-full h-12 px-4 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                        @error('endereco') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="numero" class="block text-sm font-medium text-gray-700">Número</label>
                        <input type="text" name="numero" id="numero" placeholder="Ex: 123" value="{{ old('numero') }}"
                            class="mt-1 block w-full h-12 px-4 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                        @error('numero') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="md:col-span-3">
                        <label for="complemento" class="block text-sm font-medium text-gray-700">Complemento</label>
                        <input type="text" name="complemento" id="complemento" placeholder="Ex: Apto 101, Bloco B" value="{{ old('complemento') }}"
                            class="mt-1 block w-full h-12 px-4 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                        @error('complemento') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="md:col-span-3">
                        <label for="bairro" class="block text-sm font-medium text-gray-700">Bairro</label>
                        <input type="text" name="bairro" id="bairro" value="{{ old('bairro') }}"
                            class="mt-1 block w-full h-12 px-4 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                        @error('bairro') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="cidade" class="block text-sm font-medium text-gray-700">Cidade</label>
                        <input type="text" name="cidade" id="cidade" value="{{ old('cidade') }}"
                            class="mt-1 block w-full h-12 px-4 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                        @error('cidade') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="estado" class="block text-sm font-medium text-gray-700">Estado</label>
                        <select id="estado" name="estado"
                            class="mt-1 block w-full h-12 px-4 border border-border bg-white rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                            <option value="">Selecione...</option>
                            <option value="AC" @selected(old('estado') == 'AC')>Acre</option>
                            <option value="AL" @selected(old('estado') == 'AL')>Alagoas</option>
                            <option value="AP" @selected(old('estado') == 'AP')>Amapá</option>
                            <option value="AM" @selected(old('estado') == 'AM')>Amazonas</option>
                            <option value="BA" @selected(old('estado') == 'BA')>Bahia</option>
                            <option value="CE" @selected(old('estado') == 'CE')>Ceará</option>
                            <option value="DF" @selected(old('estado') == 'DF')>Distrito Federal</option>
                            <option value="ES" @selected(old('estado') == 'ES')>Espírito Santo</option>
                            <option value="GO" @selected(old('estado') == 'GO')>Goiás</option>
                            <option value="MA" @selected(old('estado') == 'MA')>Maranhão</option>
                            <option value="MT" @selected(old('estado') == 'MT')>Mato Grosso</option>
                            <option value="MS" @selected(old('estado') == 'MS')>Mato Grosso do Sul</option>
                            <option value="MG" @selected(old('estado') == 'MG')>Minas Gerais</option>
                            <option value="PA" @selected(old('estado') == 'PA')>Pará</option>
                            <option value="PB" @selected(old('estado') == 'PB')>Paraíba</option>
                            <option value="PR" @selected(old('estado') == 'PR')>Paraná</option>
                            <option value="PE" @selected(old('estado') == 'PE')>Pernambuco</option>
                            <option value="PI" @selected(old('estado') == 'PI')>Piauí</option>
                            <option value="RJ" @selected(old('estado') == 'RJ')>Rio de Janeiro</option>
                            <option value="RN" @selected(old('estado') == 'RN')>Rio Grande do Norte</option>
                            <option value="RS" @selected(old('estado') == 'RS')>Rio Grande do Sul</option>
                            <option value="RO" @selected(old('estado') == 'RO')>Rondônia</option>
                            <option value="RR" @selected(old('estado') == 'RR')>Roraima</option>
                            <option value="SC" @selected(old('estado') == 'SC')>Santa Catarina</option>
                            <option value="SP" @selected(old('estado') == 'SP')>São Paulo</option>
                            <option value="SE" @selected(old('estado') == 'SE')>Sergipe</option>
                            <option value="TO" @selected(old('estado') == 'TO')>Tocantins</option>
                        </select>
                        @error('estado') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="cep" class="block text-sm font-medium text-gray-700">CEP</label>
                        <input type="text" name="cep" id="cep" placeholder="00000-000" value="{{ old('cep') }}"
                            class="mt-1 block w-full h-12 px-4 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                        @error('cep') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                </div>
            </fieldset>

            <!-- Seção: Observações -->
            <fieldset class="border border-border p-4 rounded-xl">
                <legend class="text-sm font-semibold text-primary px-2"><i class="far fa-comment-dots mr-2"></i>Observações</legend>
                <div class="mt-4">
                    <label for="observacoes" class="sr-only">Observações</label>
                    <textarea id="observacoes" name="observacoes" rows="4" placeholder="Adicione quaisquer observações relevantes sobre o cliente..."
                        class="mt-1 block w-full px-4 py-3 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">{{ old('observacoes') }}</textarea>
                    @error('observacoes') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                </div>
            </fieldset>

            <!-- Botões de Ação -->
            <div class="flex items-center justify-end space-x-4 border-t border-border pt-6">
                <a href="{{ route('dashboard.clientes') }}"
                    class="px-6 py-2.5 text-sm font-medium text-gray-700 bg-white border border-border rounded-xl hover:bg-gray-50">
                    Cancelar
                </a>
                <button type="submit"
                    class="px-6 py-2.5 text-sm font-medium text-white bg-primary rounded-xl shadow-sm hover:bg-primary-dark">
                    <i class="fas fa-save mr-2"></i>Salvar Cliente
                </button>
            </div>
        </form>
    </div>
@endsection
