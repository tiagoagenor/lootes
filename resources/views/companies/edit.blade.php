<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Editar Empresa') }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('companies.show', $company) }}"
                   class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Voltar
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('companies.update', $company) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Informações Básicas -->
                            <div class="space-y-4">
                                <h3 class="text-lg font-semibold text-gray-900">Informações Básicas</h3>

                                <!-- Nome da Empresa -->
                                <div>
                                    <x-input-label for="name" :value="__('Nome da Empresa')" />
                                    <x-text-input id="name" name="name" type="text"
                                                 class="mt-1 block w-full"
                                                 value="{{ old('name', $company->name) }}"
                                                 required autofocus />
                                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                                </div>

                                <!-- CNPJ -->
                                <div>
                                    <x-input-label for="cnpj" :value="__('CNPJ')" />
                                    <x-text-input id="cnpj" name="cnpj" type="text"
                                                 class="mt-1 block w-full"
                                                 value="{{ old('cnpj', $company->cnpj) }}"
                                                 placeholder="00.000.000/0001-00" />
                                    <x-input-error :messages="$errors->get('cnpj')" class="mt-2" />
                                </div>

                                <!-- Email -->
                                <div>
                                    <x-input-label for="email" :value="__('Email')" />
                                    <x-text-input id="email" name="email" type="email"
                                                 class="mt-1 block w-full"
                                                 value="{{ old('email', $company->email) }}" />
                                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                                </div>

                                <!-- Telefone -->
                                <div>
                                    <x-input-label for="phone" :value="__('Telefone')" />
                                    <x-text-input id="phone" name="phone" type="text"
                                                 class="mt-1 block w-full"
                                                 value="{{ old('phone', $company->phone) }}"
                                                 placeholder="(00) 00000-0000" />
                                    <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                                </div>

                                <!-- Status -->
                                <div>
                                    <x-input-label for="is_active" :value="__('Status')" />
                                    <select id="is_active" name="is_active"
                                            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                        <option value="1" {{ $company->is_active ? 'selected' : '' }}>
                                            Ativa
                                        </option>
                                        <option value="0" {{ !$company->is_active ? 'selected' : '' }}>
                                            Inativa
                                        </option>
                                    </select>
                                    <x-input-error :messages="$errors->get('is_active')" class="mt-2" />
                                </div>
                            </div>

                            <!-- Endereço e Logo -->
                            <div class="space-y-4">
                                <h3 class="text-lg font-semibold text-gray-900">Endereço e Logo</h3>

                                <!-- Endereço -->
                                <div>
                                    <x-input-label for="address" :value="__('Endereço')" />
                                    <textarea id="address" name="address"
                                              rows="4"
                                              class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('address', $company->address) }}</textarea>
                                    <x-input-error :messages="$errors->get('address')" class="mt-2" />
                                </div>

                                <!-- Logo Atual -->
                                @if($company->logo)
                                    <div>
                                        <x-input-label :value="__('Logo Atual')" />
                                        <div class="mt-2">
                                            <img src="{{ Storage::url($company->logo) }}"
                                                 alt="Logo atual"
                                                 class="h-20 w-20 object-contain rounded-lg border border-gray-200">
                                        </div>
                                    </div>
                                @endif

                                <!-- Novo Logo -->
                                <div>
                                    <x-input-label for="logo" :value="__('Novo Logo (opcional)')" />
                                    <input id="logo" name="logo" type="file"
                                           accept="image/*"
                                           class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" />
                                    <p class="mt-1 text-sm text-gray-500">
                                        Formatos aceitos: JPG, PNG, GIF. Tamanho máximo: 2MB.
                                    </p>
                                    <x-input-error :messages="$errors->get('logo')" class="mt-2" />
                                </div>
                            </div>
                        </div>

                        <!-- Botões de Ação -->
                        <div class="flex items-center justify-end mt-8 space-x-4">
                            <a href="{{ route('companies.show', $company) }}"
                               class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                Cancelar
                            </a>
                            <x-primary-button>
                                {{ __('Salvar Alterações') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        // Formatação automática do CNPJ
        document.getElementById('cnpj').addEventListener('input', function() {
            let value = this.value.replace(/\D/g, '');
            if (value.length <= 14) {
                value = value.replace(/^(\d{2})(\d{3})(\d{3})(\d{4})(\d{2})$/, '$1.$2.$3/$4-$5');
                this.value = value;
            }
        });

        // Formatação automática do telefone
        document.getElementById('phone').addEventListener('input', function() {
            let value = this.value.replace(/\D/g, '');
            if (value.length <= 11) {
                if (value.length <= 10) {
                    value = value.replace(/^(\d{2})(\d{4})(\d{4})$/, '($1) $2-$3');
                } else {
                    value = value.replace(/^(\d{2})(\d{5})(\d{4})$/, '($1) $2-$3');
                }
                this.value = value;
            }
        });

        // Validação do arquivo de logo
        document.getElementById('logo').addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                // Verificar tamanho (2MB)
                if (file.size > 2 * 1024 * 1024) {
                    alert('O arquivo deve ter no máximo 2MB.');
                    this.value = '';
                    return;
                }

                // Verificar tipo
                const allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
                if (!allowedTypes.includes(file.type)) {
                    alert('Apenas arquivos JPG, PNG e GIF são permitidos.');
                    this.value = '';
                    return;
                }

                // Preview da imagem
                const reader = new FileReader();
                reader.onload = function(e) {
                    // Remover preview anterior se existir
                    const existingPreview = document.getElementById('logo-preview');
                    if (existingPreview) {
                        existingPreview.remove();
                    }

                    // Criar novo preview
                    const preview = document.createElement('div');
                    preview.id = 'logo-preview';
                    preview.className = 'mt-2';
                    preview.innerHTML = `
                        <p class="text-sm text-gray-600 mb-2">Preview do novo logo:</p>
                        <img src="${e.target.result}" alt="Preview" class="h-20 w-20 object-contain rounded-lg border border-gray-200">
                    `;

                    document.getElementById('logo').parentNode.appendChild(preview);
                };
                reader.readAsDataURL(file);
            }
        });
    </script>
    @endpush
</x-app-layout>


