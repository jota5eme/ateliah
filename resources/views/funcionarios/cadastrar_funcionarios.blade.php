@extends('layout.app')

@section('title', 'Cadastrar Novo Funcionário - Ateliah')
@section('page-title', 'Funcionários')

@section('content')
    <!-- Main content -->
    <div class="flex flex-1 overflow-hidden">
        <!--sidebar secundario-->
        <div class="hidden md:flex md:flex-col w-72 border-r border-gray-200 bg-white rounded-lg shadow-lg mr-6"> {{-- Largura ajustada e margem adicionada --}}
            <div class="pt-6 pb-2 px-4">
                <h3 class="text-lg font-semibold text-gray-800"><i class="fas fa-cogs mr-2 text-indigo-600"></i>Funcionalidades</h3>
            </div>
            <div class="flex-1 px-4 py-2 overflow-y-auto">
                <nav class="space-y-1">
                    <a href="{{ route('funcionarios.index') }}"
                        class="flex items-center px-3 py-2 text-sm font-medium text-gray-700 rounded-md hover:bg-indigo-100 hover:text-indigo-600 group"> {{-- Estilo de link não ativo --}}
                        <i class="fas fa-list-ul mr-3 text-gray-500 group-hover:text-indigo-500"></i>
                        <span>Funcionários Cadastrados</span>
                    </a>
                    <a href="{{ route('funcionarios.cadastrar_funcionarios') }}"
                        class="flex items-center px-3 py-2 text-sm font-medium text-white bg-indigo-600 rounded-md group"> {{-- Estilo de link ativo --}}
                        <i class="fas fa-user-plus mr-3"></i>
                        <span>Novo Funcionário</span> {{-- Ajuste no texto para "Novo Funcionário" --}}
                    </a>
                </nav>
            </div>
        </div>

        <!-- Main content area -->
        <div class="flex-1 overflow-y-auto">
            <div class="bg-white shadow-xl rounded-lg">
                <!-- Cabeçalho do Formulário -->
                <div class="px-6 py-4 bg-indigo-600 rounded-t-lg flex justify-between items-center">
                    <h3 class="text-xl font-semibold text-white"><i class="fas fa-user-plus mr-2"></i>Cadastrar Novo Funcionário</h3>
                    <p class="text-sm text-indigo-200 hidden md:block">Preencha todos os campos obrigatórios <span class="font-bold text-red-300">*</span></p>
                </div>

                <form method="POST" enctype="multipart/form-data" action="{{ route('funcionarios.store') }}"
                    class="p-6 space-y-8">
                    @csrf

                    <!-- Seção: Informações Pessoais -->
                    <fieldset class="border border-gray-300 p-4 rounded-md shadow-sm">
                        <legend class="text-lg font-semibold text-indigo-700 px-2"><i class="fas fa-id-card-alt mr-2"></i>Informações Pessoais</legend>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700">Nome Completo <span class="text-red-500">*</span></label>
                                <input type="text" id="name" name="name" value="{{ old('name') }}" required
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5">
                                @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="cpf" class="block text-sm font-medium text-gray-700">CPF <span class="text-red-500">*</span></label>
                                <input type="text" id="cpf" name="cpf" value="{{ old('cpf') }}" required placeholder="000.000.000-00"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5">
                                @error('cpf') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="data_nascimento" class="block text-sm font-medium text-gray-700">Data de Nascimento</label>
                                <input type="date" id="data_nascimento" name="data_nascimento" value="{{ old('data_nascimento') }}"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5">
                                @error('data_nascimento') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="genero" class="block text-sm font-medium text-gray-700">Gênero</label>
                                <select id="genero" name="genero"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5 py-[11px]"> {{-- py ajustado para alinhar com input --}}
                                    <option value="">Selecione...</option>
                                    <option value="feminino" @selected(old('genero') == 'feminino')>Feminino</option>
                                    <option value="masculino" @selected(old('genero') == 'masculino')>Masculino</option>
                                    <option value="nao_informar" @selected(old('genero') == 'nao_informar')>Prefiro não informar</option>
                                </select>
                                @error('genero') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </fieldset>

                    <!-- Seção: Informações de Contato e Endereço -->
                    <fieldset class="border border-gray-300 p-4 rounded-md shadow-sm">
                        <legend class="text-lg font-semibold text-indigo-700 px-2"><i class="fas fa-address-book mr-2"></i>Contato e Endereço</legend>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700">E-mail <span class="text-red-500">*</span></label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="funcionario@email.com"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5">
                                @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="telefone" class="block text-sm font-medium text-gray-700">Telefone</label>
                                <input type="tel" id="telefone" name="telefone" value="{{ old('telefone') }}" placeholder="(00) 00000-0000"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5">
                                @error('telefone') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-6 gap-6 mt-6"> {{-- Nova grid para endereço --}}
                            <div class="md:col-span-4">
                                <label for="endereco" class="block text-sm font-medium text-gray-700">Logradouro (Rua, Avenida)</label>
                                <input type="text" id="endereco" name="endereco" value="{{ old('endereco') }}"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5">
                                @error('endereco') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>
                             <div class="md:col-span-2">
                                <label for="numero_endereco" class="block text-sm font-medium text-gray-700">Número</label> {{-- Sugestão: nome mais específico para o número do endereço --}}
                                <input type="text" id="numero_endereco" name="numero_endereco" value="{{ old('numero_endereco') }}" {{-- Adapte o 'name' se for diferente --}}
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5">
                                @error('numero_endereco') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>
                            <div class="md:col-span-3">
                                <label for="complemento_endereco" class="block text-sm font-medium text-gray-700">Complemento</label>
                                <input type="text" id="complemento_endereco" name="complemento_endereco" value="{{ old('complemento_endereco') }}"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5">
                                @error('complemento_endereco') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>
                             <div class="md:col-span-3">
                                <label for="bairro" class="block text-sm font-medium text-gray-700">Bairro</label>
                                <input type="text" id="bairro" name="bairro" value="{{ old('bairro') }}"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5">
                                @error('bairro') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="cidade" class="block text-sm font-medium text-gray-700">Cidade</label>
                                <input type="text" id="cidade" name="cidade" value="{{ old('cidade') }}"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5">
                                @error('cidade') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="estado" class="block text-sm font-medium text-gray-700">Estado</label>
                                <select id="estado" name="estado"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5 py-[11px]">
                                    <option value="">Selecione</option>
                                    <option value="AC" @selected(old('estado') == 'AC')>Acre</option>
                                    {{-- Outras options --}}
                                    <option value="SP" @selected(old('estado') == 'SP')>São Paulo</option>
                                    <option value="TO" @selected(old('estado') == 'TO')>Tocantins</option>
                                </select>
                                @error('estado') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="cep" class="block text-sm font-medium text-gray-700">CEP</label>
                                <input type="text" id="cep" name="cep" value="{{ old('cep') }}" placeholder="00000-000"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5">
                                @error('cep') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </fieldset>

                    <!-- Seção: Informações Profissionais -->
                    <fieldset class="border border-gray-300 p-4 rounded-md shadow-sm">
                        <legend class="text-lg font-semibold text-indigo-700 px-2"><i class="fas fa-briefcase mr-2"></i>Informações Profissionais</legend>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                            <div>
                                <label for="cargo" class="block text-sm font-medium text-gray-700">Cargo <span class="text-red-500">*</span></label>
                                <select id="cargo" name="cargo" required
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5 py-[11px]">
                                    <option value="">Selecione...</option>
                                    <option value="costureiro" @selected(old('cargo') == 'costureiro')>Costureiro(a)</option>
                                    <option value="atendente" @selected(old('cargo') == 'atendente')>Atendente</option>
                                    <option value="gerente" @selected(old('cargo') == 'gerente')>Gerente</option>
                                    <option value="administrativo" @selected(old('cargo') == 'administrativo')>Administrativo</option>
                                </select>
                                @error('cargo') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="departamento" class="block text-sm font-medium text-gray-700">Departamento <span class="text-red-500">*</span></label>
                                <select id="departamento" name="departamento" required
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5 py-[11px]">
                                    <option value="">Selecione...</option>
                                    <option value="producao" @selected(old('departamento') == 'producao')>Produção</option>
                                    <option value="atendimento" @selected(old('departamento') == 'atendimento')>Atendimento</option>
                                    <option value="administrativo" @selected(old('departamento') == 'administrativo')>Administrativo</option>
                                </select>
                                @error('departamento') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="data_admissao" class="block text-sm font-medium text-gray-700">Data de Admissão <span class="text-red-500">*</span></label>
                                <input type="date" id="data_admissao" name="data_admissao" value="{{ old('data_admissao') }}" required
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5">
                                @error('data_admissao') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="salario" class="block text-sm font-medium text-gray-700">Salário (R$)</label>
                                <div class="mt-1 relative rounded-md shadow-sm">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <span class="text-gray-500 sm:text-sm">R$</span>
                                    </div>
                                    <input type="text" id="salario" name="salario" value="{{ old('salario') }}" placeholder="0.00"
                                        class="pl-8 mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5"> {{-- Removido 'required' se não for obrigatório --}}
                                </div>
                                @error('salario') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </fieldset>

                    <!-- Seção: Acesso ao Sistema e Foto -->
                    <fieldset class="border border-gray-300 p-4 rounded-md shadow-sm">
                        <legend class="text-lg font-semibold text-indigo-700 px-2"><i class="fas fa-user-shield mr-2"></i>Acesso ao Sistema e Foto</legend>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                            <div>
                                <label for="usuario" class="block text-sm font-medium text-gray-700">Usuário de Acesso <span class="text-red-500">*</span></label>
                                <input type="text" id="usuario" name="usuario" value="{{ old('usuario') }}" required
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5">
                                @error('usuario') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="password" class="block text-sm font-medium text-gray-700">Senha <span class="text-red-500">*</span></label>
                                <input type="password" id="password" name="password" required {{-- Na edição, a senha pode ser opcional de preencher se não for alterar --}}
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5">
                                <p class="mt-1 text-xs text-gray-500">Preencha apenas se desejar alterar a senha atual.</p>
                                @error('password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>
                            <div class="md:col-span-2"> {{-- Ocupa a largura toda para Nível de Acesso e Foto ficarem um abaixo do outro --}}
                                <label for="nivel_acesso" class="block text-sm font-medium text-gray-700">Nível de Acesso <span class="text-red-500">*</span></label>
                                <select id="nivel_acesso" name="nivel_acesso" required
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5 py-[11px]">
                                    <option value="">Selecione...</option>
                                    <option value="administrador" @selected(old('nivel_acesso') == 'administrador')>Administrador</option>
                                    <option value="gerente" @selected(old('nivel_acesso') == 'gerente')>Gerente</option>
                                    <option value="funcionário" @selected(old('nivel_acesso') == 'funcionário')>Atendente</option> {{-- Ajustado para "Atendente" --}}
                                </select>
                                @error('nivel_acesso') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <div class="md:col-span-2 mt-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Foto do Funcionário</label>
                                <div class="flex items-center gap-x-4">
                                    <img id="preview" src="{{ asset('img/user.png') }}" alt="Preview da Foto"
                                        class="w-20 h-20 rounded-full object-cover border-2 border-gray-300" /> {{-- Tamanho maior para preview --}}
                                    <div>
                                        <input type="file" id="photo" name="photo" accept="image/*" class="hidden">
                                        <label for="photo"
                                            class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 cursor-pointer">
                                            <i class="fas fa-upload mr-2"></i>Selecionar Nova Foto
                                        </label>
                                        <span id="file-name" class="block mt-2 text-sm text-gray-600">Nenhum arquivo novo selecionado</span>
                                        <p class="mt-1 text-xs text-gray-500">Envie uma nova foto apenas se desejar alterar a atual.</p>
                                    </div>
                                </div>
                                @error('photo') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </fieldset>

                    <!-- Botões de Ação -->
                    <div class="mt-8 flex items-center justify-end space-x-4 border-t border-gray-200 pt-6">
                        <a href="{{ route('funcionarios.index') }}"
                            class="px-6 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Cancelar
                        </a>
                        <button type="submit"
                            class="px-6 py-2.5 text-sm font-medium text-white bg-indigo-600 border border-transparent rounded-md shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            <i class="fas fa-save mr-2"></i>Salvar Funcionário
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- O script de preview da foto já está no seu código original e é mantido --}}
    <script>
        const input = document.getElementById('photo');
        const fileNameSpan = document.getElementById('file-name');
        const previewImg = document.getElementById('preview');
        // Pegar a imagem atual do funcionário, se houver, para o preview inicial (se você passar a URL da imagem atual para a view)
        const imagemAtualFuncionario = "{{-- isset($funcionario) && $funcionario->photo_path ? asset('storage/' . $funcionario->photo_path) : asset('img/user.png') --}}"; // Adapte esta linha
        if (imagemAtualFuncionario) {
             // previewImg.src = imagemAtualFuncionario; // Descomente e ajuste se você tiver a imagem atual
        }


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
                fileNameSpan.textContent = 'Nenhum arquivo novo selecionado';
                // Ao desmarcar, volta para a imagem original ou placeholder
                previewImg.src = imagemAtualFuncionario || '{{ asset('img/user.png') }}';
            }
        });
    </script>
@endsection