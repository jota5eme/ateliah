@extends('layout.app')

@section('title', 'Editar Cliente - Ateliah')
@section('page-title', 'Clientes')
@section('page-subtitle', 'Editar: ' . $cliente->name)

@section('content')
    <div class="bg-white border border-border rounded-2xl shadow-soft max-w-4xl">
        <form class="p-6 space-y-8" method="POST" action="{{ route('clientes.update', $cliente->id) }}">
            @csrf
            @method('PUT')

            <!-- Seção: Dados Pessoais -->
            <fieldset class="border border-border p-4 rounded-xl">
                <legend class="text-sm font-semibold text-primary px-2"><i class="fas fa-id-card mr-2"></i>Dados Pessoais</legend>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                    <div class="md:col-span-2">
                        <label for="name" class="block text-sm font-medium text-gray-700">Nome Completo <span class="text-error">*</span></label>
                        <input type="text" name="name" id="name" value="{{ old('name', $cliente->name) }}" required
                            class="mt-1 block w-full h-12 px-4 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                        @error('name') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="cpf" class="block text-sm font-medium text-gray-700">CPF</label>
                        <input type="text" name="cpf" id="cpf" placeholder="000.000.000-00" value="{{ old('cpf', $cliente->cpf) }}"
                            class="mt-1 block w-full h-12 px-4 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                        @error('cpf') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="telefone" class="block text-sm font-medium text-gray-700">Telefone <span class="text-error">*</span></label>
                        <input type="tel" name="telefone" id="telefone" placeholder="(00) 00000-0000" value="{{ old('telefone', $cliente->telefone) }}" required
                            class="mt-1 block w-full h-12 px-4 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                        @error('telefone') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="email" class="block text-sm font-medium text-gray-700">E-mail</label>
                        <input type="email" name="email" id="email" value="{{ old('email', $cliente->email) }}" placeholder="exemplo@dominio.com"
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
                        <input type="text" name="endereco" id="endereco" placeholder="Ex: Rua das Palmeiras" value="{{ old('endereco', $cliente->endereco) }}"
                            class="mt-1 block w-full h-12 px-4 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                        @error('endereco') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="numero" class="block text-sm font-medium text-gray-700">Número</label>
                        <input type="text" name="numero" id="numero" value="{{ old('numero', $cliente->numero) }}" placeholder="Ex: 123"
                            class="mt-1 block w-full h-12 px-4 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                        @error('numero') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="md:col-span-3">
                        <label for="complemento" class="block text-sm font-medium text-gray-700">Complemento</label>
                        <input type="text" name="complemento" id="complemento" value="{{ old('complemento', $cliente->complemento) }}" placeholder="Ex: Apto 101, Bloco B"
                            class="mt-1 block w-full h-12 px-4 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                        @error('complemento') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="md:col-span-3">
                        <label for="bairro" class="block text-sm font-medium text-gray-700">Bairro</label>
                        <input type="text" name="bairro" id="bairro" value="{{ old('bairro', $cliente->bairro) }}"
                            class="mt-1 block w-full h-12 px-4 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                        @error('bairro') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="cidade" class="block text-sm font-medium text-gray-700">Cidade</label>
                        <input type="text" name="cidade" id="cidade" value="{{ old('cidade', $cliente->cidade) }}"
                            class="mt-1 block w-full h-12 px-4 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                        @error('cidade') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="estado" class="block text-sm font-medium text-gray-700">Estado</label>
                        <select id="estado" name="estado"
                            class="mt-1 block w-full h-12 px-4 border border-border bg-white rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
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
                        @error('estado') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="cep" class="block text-sm font-medium text-gray-700">CEP</label>
                        <input type="text" name="cep" id="cep" placeholder="00000-000" value="{{ old('cep', $cliente->cep) }}"
                            class="mt-1 block w-full h-12 px-4 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                        @error('cep') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                </div>
            </fieldset>

            <!-- Seção: Configurações e Observações -->
            <fieldset class="border border-border p-4 rounded-xl">
                <legend class="text-sm font-semibold text-primary px-2"><i class="fas fa-cog mr-2"></i>Configurações e Observações</legend>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                    <div class="md:col-span-1">
                        <label for="ativo" class="block text-sm font-medium text-gray-700 mb-1">Status do Cliente</label>
                        <div class="flex items-center h-12 px-4 border border-border rounded-xl">
                            <input type="checkbox" name="ativo" id="ativo" value="1"
                                @checked(old('ativo', $cliente->ativo ?? true))
                                class="h-4 w-4 text-primary border-border rounded focus:ring-ateliah-500">
                            <label for="ativo" class="ml-3 block text-sm font-medium text-gray-800">
                                Cliente Ativo
                            </label>
                        </div>
                        <p class="mt-1 text-xs text-gray-500">Desmarque para inativar o cliente no sistema.</p>
                        @error('ativo') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="observacoes" class="block text-sm font-medium text-gray-700">Observações</label>
                        <textarea id="observacoes" name="observacoes" rows="4" placeholder="Adicione quaisquer observações relevantes sobre o cliente..."
                            class="mt-1 block w-full px-4 py-3 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">{{ old('observacoes', $cliente->observacoes) }}</textarea>
                        @error('observacoes') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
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
                    <i class="fas fa-sync-alt mr-2"></i>Atualizar Cliente
                </button>
            </div>
        </form>
    </div>
@endsection
