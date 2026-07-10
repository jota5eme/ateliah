@extends('layout.app')

@section('title', 'Editar Funcionário - Ateliah')
@section('page-title', 'Funcionários')
@section('page-subtitle', 'Editar: ' . $funcionario->name)

@section('content')
    <div class="bg-white border border-border rounded-2xl shadow-soft max-w-4xl">
        <form method="POST" enctype="multipart/form-data" action="{{ route('funcionarios.update', $funcionario->id) }}"
            class="p-6 space-y-8">
            @csrf
            @method('PUT')

            <!-- Seção: Informações Pessoais -->
            <fieldset class="border border-border p-4 rounded-xl">
                <legend class="text-sm font-semibold text-primary px-2"><i class="fas fa-id-card-alt mr-2"></i>Informações Pessoais</legend>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">Nome Completo <span class="text-error">*</span></label>
                        <input type="text" id="name" name="name" value="{{ old('name', $funcionario->name) }}" required
                            class="mt-1 block w-full h-12 px-4 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                        @error('name') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="cpf" class="block text-sm font-medium text-gray-700">CPF <span class="text-error">*</span></label>
                        <input type="text" id="cpf" name="cpf" value="{{ old('cpf', $funcionario->cpf) }}" required
                            class="mt-1 block w-full h-12 px-4 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                        @error('cpf') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="data_nascimento" class="block text-sm font-medium text-gray-700">Data de Nascimento</label>
                        <input type="date" id="data_nascimento" name="data_nascimento" value="{{ old('data_nascimento', $funcionario->data_nascimento) }}"
                            class="mt-1 block w-full h-12 px-4 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                        @error('data_nascimento') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="genero" class="block text-sm font-medium text-gray-700">Gênero</label>
                        <select id="genero" name="genero"
                            class="mt-1 block w-full h-12 px-4 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                            <option value="">Selecione...</option>
                            <option value="feminino" @selected(old('genero', $funcionario->genero) == 'feminino')>Feminino</option>
                            <option value="masculino" @selected(old('genero', $funcionario->genero) == 'masculino')>Masculino</option>
                            <option value="nao_informar" @selected(old('genero', $funcionario->genero) == 'nao_informar')>Prefiro não informar</option>
                        </select>
                        @error('genero') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                </div>
            </fieldset>

            <!-- Seção: Contato e Endereço -->
            <fieldset class="border border-border p-4 rounded-xl">
                <legend class="text-sm font-semibold text-primary px-2"><i class="fas fa-address-book mr-2"></i>Contato e Endereço</legend>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">E-mail <span class="text-error">*</span></label>
                        <input type="email" id="email" name="email" value="{{ old('email', $funcionario->email) }}" required
                            class="mt-1 block w-full h-12 px-4 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                        @error('email') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="telefone" class="block text-sm font-medium text-gray-700">Telefone</label>
                        <input type="tel" id="telefone" name="telefone" value="{{ old('telefone', $funcionario->telefone) }}" placeholder="(00) 00000-0000"
                            class="mt-1 block w-full h-12 px-4 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                        @error('telefone') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
                    <div class="md:col-span-3">
                        <label for="endereco" class="block text-sm font-medium text-gray-700">Endereço Completo</label>
                        <input type="text" id="endereco" name="endereco" value="{{ old('endereco', $funcionario->endereco) }}" placeholder="Rua, número, complemento, bairro"
                            class="mt-1 block w-full h-12 px-4 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                        @error('endereco') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="cidade" class="block text-sm font-medium text-gray-700">Cidade</label>
                        <input type="text" id="cidade" name="cidade" value="{{ old('cidade', $funcionario->cidade) }}"
                            class="mt-1 block w-full h-12 px-4 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                        @error('cidade') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="estado" class="block text-sm font-medium text-gray-700">Estado</label>
                        <select id="estado" name="estado"
                            class="mt-1 block w-full h-12 px-4 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                            <option value="">Selecione</option>
                            @foreach (['AC', 'AL', 'AP', 'AM', 'BA', 'CE', 'DF', 'ES', 'GO', 'MA', 'MT', 'MS', 'MG', 'PA', 'PB', 'PR', 'PE', 'PI', 'RJ', 'RN', 'RS', 'RO', 'RR', 'SC', 'SP', 'SE', 'TO'] as $uf)
                                <option value="{{ $uf }}" @selected(old('estado', $funcionario->estado) == $uf)>{{ $uf }}</option>
                            @endforeach
                        </select>
                        @error('estado') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="cep" class="block text-sm font-medium text-gray-700">CEP</label>
                        <input type="text" id="cep" name="cep" value="{{ old('cep', $funcionario->cep) }}" placeholder="00000-000"
                            class="mt-1 block w-full h-12 px-4 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                        @error('cep') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                </div>
            </fieldset>

            <!-- Seção: Informações Profissionais -->
            <fieldset class="border border-border p-4 rounded-xl">
                <legend class="text-sm font-semibold text-primary px-2"><i class="fas fa-briefcase mr-2"></i>Informações Profissionais</legend>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                    <div>
                        <label for="cargo" class="block text-sm font-medium text-gray-700">Cargo <span class="text-error">*</span></label>
                        <select id="cargo" name="cargo" required
                            class="mt-1 block w-full h-12 px-4 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                            <option value="">Selecione...</option>
                            <option value="costureiro" @selected(old('cargo', $funcionario->cargo) == 'costureiro')>Costureiro(a)</option>
                            <option value="atendente" @selected(old('cargo', $funcionario->cargo) == 'atendente')>Atendente</option>
                            <option value="gerente" @selected(old('cargo', $funcionario->cargo) == 'gerente')>Gerente</option>
                            <option value="administrativo" @selected(old('cargo', $funcionario->cargo) == 'administrativo')>Administrativo</option>
                        </select>
                        @error('cargo') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="departamento" class="block text-sm font-medium text-gray-700">Departamento <span class="text-error">*</span></label>
                        <select id="departamento" name="departamento" required
                            class="mt-1 block w-full h-12 px-4 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                            <option value="">Selecione...</option>
                            <option value="producao" @selected(old('departamento', $funcionario->departamento) == 'producao')>Produção</option>
                            <option value="atendimento" @selected(old('departamento', $funcionario->departamento) == 'atendimento')>Atendimento</option>
                            <option value="administrativo" @selected(old('departamento', $funcionario->departamento) == 'administrativo')>Administrativo</option>
                        </select>
                        @error('departamento') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="data_admissao" class="block text-sm font-medium text-gray-700">Data de Admissão <span class="text-error">*</span></label>
                        <input type="date" id="data_admissao" name="data_admissao" value="{{ old('data_admissao', $funcionario->data_admissao) }}" required
                            class="mt-1 block w-full h-12 px-4 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                        @error('data_admissao') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="salario" class="block text-sm font-medium text-gray-700">Salário (R$)</label>
                        <div class="mt-1 relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <span class="text-gray-500 text-sm">R$</span>
                            </div>
                            <input type="text" id="salario" name="salario" value="{{ old('salario', $funcionario->salario) }}" placeholder="0.00"
                                class="block w-full h-12 pl-10 pr-4 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                        </div>
                        @error('salario') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                </div>
            </fieldset>

            <!-- Seção: Acesso ao Sistema e Foto -->
            <fieldset class="border border-border p-4 rounded-xl">
                <legend class="text-sm font-semibold text-primary px-2"><i class="fas fa-user-shield mr-2"></i>Acesso ao Sistema e Foto</legend>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                    <div>
                        <label for="usuario" class="block text-sm font-medium text-gray-700">Usuário de Acesso <span class="text-error">*</span></label>
                        <input type="text" id="usuario" name="usuario" value="{{ old('usuario', $funcionario->usuario) }}" required
                            class="mt-1 block w-full h-12 px-4 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                        @error('usuario') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700">Nova Senha</label>
                        <input type="password" id="password" name="password"
                            class="mt-1 block w-full h-12 px-4 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                        <p class="mt-1 text-xs text-gray-500">Deixe em branco para manter a senha atual.</p>
                        @error('password') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                    <div class="md:col-span-2">
                        <label for="nivel_acesso" class="block text-sm font-medium text-gray-700">Nível de Acesso <span class="text-error">*</span></label>
                        <select id="nivel_acesso" name="nivel_acesso" required
                            class="mt-1 block w-full h-12 px-4 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                            <option value="">Selecione...</option>
                            <option value="administrador" @selected(old('nivel_acesso', $funcionario->nivel_acesso) == 'administrador')>Administrador</option>
                            <option value="gerente" @selected(old('nivel_acesso', $funcionario->nivel_acesso) == 'gerente')>Gerente</option>
                            <option value="funcionario" @selected(old('nivel_acesso', $funcionario->nivel_acesso) == 'funcionario')>Atendente</option>
                        </select>
                        @error('nivel_acesso') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>

                    <div class="md:col-span-2 mt-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Foto do Funcionário</label>
                        <div class="flex items-center gap-x-4">
                            <img id="preview" src="{{ $funcionario->photo ? asset('storage/' . $funcionario->photo) : asset('img/user.png') }}" alt="Preview da Foto"
                                class="w-20 h-20 rounded-full object-cover border-2 border-border" />
                            <div>
                                <input type="file" id="photo" name="photo" accept="image/*" class="hidden"
                                    data-current="{{ $funcionario->photo ? asset('storage/' . $funcionario->photo) : asset('img/user.png') }}"
                                    data-placeholder="{{ asset('img/user.png') }}"
                                    data-empty-text="Manter foto atual">
                                <label for="photo"
                                    class="px-4 py-2 border border-border rounded-xl shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 cursor-pointer">
                                    <i class="fas fa-upload mr-2"></i>Alterar Foto
                                </label>
                                <span id="file-name" class="block mt-2 text-sm text-gray-600">Manter foto atual</span>
                            </div>
                        </div>
                        @error('photo') <p class="mt-1 text-xs text-error">{{ $message }}</p> @enderror
                    </div>
                </div>
            </fieldset>

            <!-- Botões de Ação -->
            <div class="flex items-center justify-end space-x-4 border-t border-border pt-6">
                <a href="{{ route('funcionarios.index') }}"
                    class="px-6 py-2.5 text-sm font-medium text-gray-700 bg-white border border-border rounded-xl hover:bg-gray-50">
                    Cancelar
                </a>
                <button type="submit"
                    class="px-6 py-2.5 text-sm font-medium text-white bg-primary rounded-xl shadow-sm hover:bg-primary-dark">
                    <i class="fas fa-save mr-2"></i>Atualizar Funcionário
                </button>
            </div>
        </form>
    </div>
@endsection
