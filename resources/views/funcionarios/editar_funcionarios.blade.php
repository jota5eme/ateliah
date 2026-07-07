@extends('layout.app')

@section('title', 'Editar Funcionário')

@section('page-title', 'Funcionários')

@section('content')
    <!-- Main content -->
    <div class="flex flex-1 overflow-hidden">
        <!--sidebar secundario-->
        <div class="hidden md:flex md:flex-col w-64 border-r border-gray-200 bg-white rounded-lg shadow-lg">
            <div class="pt-6 pb-2 px-4">
                <h3 class="text-lg font-semibold text-gray-800">Funcionalidades</h3>
            </div>
            <div class="flex-1 px-4 py-2 overflow-y-auto">
                <nav class="space-y-1">
                    <a href="{{ route('funcionarios.index') }}"
                        class="flex items-center px-2 py-2 text-sm font-medium text-gray-700 rounded-md hover:bg-indigo-100 hover:text-indigo-600 group">
                        <i class="mr-3 fas fa-tachometer-alt"></i>
                        <span>Funcionarios Cadastrados</span>
                    </a>
                    <a href="{{ route('funcionarios.cadastrar_funcionarios') }}"
                        class="flex items-center px-2 py-2 text-sm font-medium text-gray-700 rounded-md hover:bg-indigo-100 hover:text-indigo-600 group">
                        <i class="mr-3 fas fa-users"></i>
                        <span>Novo Perfil</span>
                    </a>
                    <a href="{{ route('funcionarios.editar_funcionarios', $funcionario->id) }}"
                        class="flex items-center px-2 py-2 text-sm font-medium text-white bg-indigo-600 rounded-md group">
                        <i class="mr-3 fas fa-user-edit"></i>
                        <span>Editar Perfil</span>
                    </a>
                    
                </nav>
            </div>
        </div>

        <!-- Main content area -->
        <div class="w-full mx-auto px-6">
            <!-- Informações do Formulário -->
            <div class="mb-6">
                <div class="px-4 py-3 bg-indigo-600 rounded-t-lg">
                    <h3 class="text-lg font-medium text-white">Editar Funcionário</h3>
                    <p class="text-sm text-indigo-200">Atualize os campos necessários</p>
                </div>

                <div class="bg-white shadow rounded-b-lg">
                    <form method="POST" enctype="multipart/form-data" action="{{ route('funcionarios.update', $funcionario->id) }}"
                        class="p-6">
                        @csrf
                        @method('PUT')
                        <!-- Informações Pessoais -->
                        <div class="mb-6">
                            <h4 class="mb-4 text-base font-semibold text-gray-700 border-b pb-2">Informações Pessoais</h4>

                            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                <div>
                                    <label for="name" class="block text-sm font-medium text-gray-700">Nome Completo
                                        *</label>
                                    <input type="text" id="name" name="name" value="{{ old('name', $funcionario->name) }}" required
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm py-2">
                                </div>

                                <div>
                                    <label for="cpf" class="block text-sm font-medium text-gray-700">CPF *</label>
                                    <input type="text" id="cpf" name="cpf" value="{{ old('cpf', $funcionario->cpf) }}" required
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm py-2">
                                </div>

                                <div>
                                    <label for="data_nascimento" class="block text-sm font-medium text-gray-700">Data de
                                        Nascimento </label>
                                    <input type="date" id="dataNascimento" name="data_nascimento" value="{{ old('data_nascimento', $funcionario->data_nascimento) }}"
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm py-2">
                                </div>

                                <div>
                                    <label for="genero" class="block text-sm font-medium text-gray-700">Gênero</label>
                                    <select id="genero" name="genero"
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm py-2">
                                        <option value="">Selecione</option>
                                        <option value="feminino" {{ old('genero', $funcionario->genero) == 'feminino' ? 'selected' : '' }}>Feminino</option>
                                        <option value="masculino" {{ old('genero', $funcionario->genero) == 'masculino' ? 'selected' : '' }}>Masculino</option>
                                        <option value="nao_informar" {{ old('genero', $funcionario->genero) == 'nao_informar' ? 'selected' : '' }}>Prefiro não informar</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Informações de Contato -->
                        <div class="mb-6">
                            <h4 class="mb-4 text-base font-semibold text-gray-700 border-b pb-2">Informações de Contato</h4>

                            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                <div>
                                    <label for="email" class="block text-sm font-medium text-gray-700">E-mail *</label>
                                    <input type="email" id="email" name="email" value="{{ old('email', $funcionario->email) }}" required
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-lg sm-2 py-2">
                                </div>

                                <div>
                                    <label for="telefone" class="block text-sm font-medium text-gray-700">Telefone </label>
                                    <input type="tel" id="telefone" name="telefone" value="{{ old('telefone', $funcionario->telefone) }}"
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm py-2">
                                </div>

                                <div class="md:col-span-2">
                                    <label for="endereco" class="block text-sm font-medium text-gray-700">Endereço Completo
                                    </label>
                                    <input type="text" id="endereco" name="endereco" value="{{ old('endereco', $funcionario->endereco) }}"
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm py-2">
                                </div>

                                <div>
                                    <label for="cidade" class="block text-sm font-medium text-gray-700">Cidade </label>
                                    <input type="text" id="cidade" name="cidade" value="{{ old('cidade', $funcionario->cidade) }}"
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm py-2">
                                </div>

                                <div>
                                    <label for="estado" class="block text-sm font-medium text-gray-700">Estado </label>
                                    <select id="estado" name="estado"
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm py-2">
                                        <option value="">Selecione</option>
                                        @foreach(['AC','AL','AP','AM','BA','CE','DF','ES','GO','MA','MT','MS','MG','PA','PB','PR','PE','PI','RJ','RN','RS','RO','RR','SC','SP','SE','TO'] as $uf)
                                            <option value="{{ $uf }}" {{ old('estado', $funcionario->estado) == $uf ? 'selected' : '' }}>{{ $uf }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label for="cep" class="block text-sm font-medium text-gray-700">CEP</label>
                                    <input type="text" id="cep" name="cep" value="{{ old('cep', $funcionario->cep) }}"
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm py-2">
                                </div>
                            </div>
                        </div>

                        <!-- Informações Profissionais -->
                        <div class="mb-6">
                            <h4 class="mb-4 text-base font-semibold text-gray-700 border-b pb-2">Informações Profissionais
                            </h4>

                            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                <div>
                                    <label for="cargo" class="block text-sm font-medium text-gray-700">Cargo *</label>
                                    <select id="cargo" name="cargo" required
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-lg py-3">
                                        <option value="">Selecione</option>
                                        <option value="costureiro" {{ old('cargo', $funcionario->cargo) == 'costureiro' ? 'selected' : '' }}>Costureiro(a)</option>
                                        <option value="atendente" {{ old('cargo', $funcionario->cargo) == 'atendente' ? 'selected' : '' }}>Atendente</option>
                                        <option value="gerente" {{ old('cargo', $funcionario->cargo) == 'gerente' ? 'selected' : '' }}>Gerente</option>
                                        <option value="administrativo" {{ old('cargo', $funcionario->cargo) == 'administrativo' ? 'selected' : '' }}>Administrativo</option>
                                    </select>
                                </div>

                                <div>
                                    <label for="departamento" class="block text-sm font-medium text-gray-700">Departamento
                                        *</label>
                                    <select id="departamento" name="departamento" required
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm py-2">
                                        <option value="">Selecione</option>
                                        <option value="producao" {{ old('departamento', $funcionario->departamento) == 'producao' ? 'selected' : '' }}>Produção</option>
                                        <option value="atendimento" {{ old('departamento', $funcionario->departamento) == 'atendimento' ? 'selected' : '' }}>Atendimento</option>
                                        <option value="administrativo" {{ old('departamento', $funcionario->departamento) == 'administrativo' ? 'selected' : '' }}>Administrativo</option>
                                    </select>
                                </div>

                                <div>
                                    <label for="data_admissao" class="block text-sm font-medium text-gray-700">Data de
                                        Admissão *</label>
                                    <input type="date" id="data_admissao" name="data_admissao" value="{{ old('data_admissao', $funcionario->data_admissao) }}" required
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm py-2">
                                </div>

                                <div>
                                    <label for="salario" class="block text-sm font-medium text-gray-700">Salário </label>
                                    <div class="mt-1 relative rounded-md shadow-sm">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <span class="text-gray-500 sm:text-sm">R$</span>
                                        </div>
                                        <input type="text" id="salario" name="salario" value="{{ old('salario', $funcionario->salario) }}"
                                            class="pl-8 mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm py-2">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Acesso ao Sistema -->
                        <div class="mb-6">
                            <h4 class="mb-4 text-base font-semibold text-gray-700 border-b pb-2">Acesso ao Sistema</h4>

                            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                <div>
                                    <label for="usuario" class="block text-sm font-medium text-gray-700">Usuário
                                        *</label>
                                    <input type="text" id="usuario" name="usuario" value="{{ old('usuario', $funcionario->usuario) }}" required
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm py-2">
                                </div>

                                <div>
                                    <label for="password" class="block text-sm font-medium text-gray-700">Nova Senha (deixe em branco para manter a atual)</label>
                                    <input type="password" id="password" name="password"
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm py-2">
                                </div>

                                <div>
                                    <label for="nivel_acesso" class="block text-sm font-medium text-gray-700">Nível de
                                        Acesso *</label>
                                    <select id="nivel_acesso" name="nivel_acesso" required
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm py-2">
                                        <option value="">Selecione</option>
                                        <option value="administrador" {{ old('nivel_acesso', $funcionario->nivel_acesso) == 'administrador' ? 'selected' : '' }}>Administrador</option>
                                        <option value="gerente" {{ old('nivel_acesso', $funcionario->nivel_acesso) == 'gerente' ? 'selected' : '' }}>Gerente</option>
                                        <option value="funcionário" {{ old('nivel_acesso', $funcionario->nivel_acesso) == 'funcionário' ? 'selected' : '' }}>Atendente</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Foto do Funcionário -->
                        <div class="mt-1 flex items-center gap-4">
                            <input type="file" id="photo" name="photo" accept="image/*" class="hidden">

                            <label for="photo"
                                class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 cursor-pointer">
                                <i class="fas fa-upload mr-2"></i>Alterar Foto
                            </label>

                            <span id="file-name" class="text-sm text-gray-600">Manter foto atual</span>
                        </div>

                        <!-- preview redondo -->
                        <img id="preview" src="{{ $funcionario->photo ? asset('storage/' . $funcionario->photo) : asset('img/user.png') }}" alt="Preview da Foto"
                            class="w-10 h-10 rounded-full object-cover mt-4" />

                        <!-- script para mostrar o nome do arquivo e preview -->
                        <script>
                            const input = document.getElementById('photo');
                            const fileNameSpan = document.getElementById('file-name');
                            const previewImg = document.getElementById('preview');

                            input.addEventListener('change', () => {
                                if (input.files.length > 0) {
                                    const file = input.files[0];
                                    fileNameSpan.textContent = file.name;

                                    const reader = new FileReader();
                                    reader.onload = function(e) {
                                        previewImg.src = e.target.result;
                                    };
                                    reader.readAsDataURL(file);
                                } else {
                                    fileNameSpan.textContent = 'Manter foto atual';
                                    previewImg.src = '{{ $funcionario->photo ? asset('storage/' . $funcionario->photo) : asset('img/user.png') }}';
                                }
                            });
                        </script>

                        <!-- Botões de Ação -->
                        <div class="flex justify-end space-x-3 pt-6 border-t">
                            <a href="{{ route('funcionarios.index') }}"
                                class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                Cancelar
                            </a>
                            <button type="submit"
                                class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 border border-transparent rounded-md shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                <i class="fas fa-save mr-2"></i>Atualizar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection