<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Editar Usuário') }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('users.show', $user) }}"
                   class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Voltar
                </a>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('users.create') }}"
                       class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                        <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Novo Usuário
                    </a>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('users.update', $user) }}">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Informações Básicas -->
                            <div class="space-y-4">
                                <h3 class="text-lg font-semibold text-gray-900">Informações Básicas</h3>

                                <!-- Nome -->
                                <div>
                                    <x-input-label for="name" :value="__('Nome Completo')" />
                                    <x-text-input id="name" name="name" type="text"
                                                 class="mt-1 block w-full"
                                                 value="{{ old('name', $user->name) }}"
                                                 required autofocus />
                                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                                </div>

                                <!-- Email -->
                                <div>
                                    <x-input-label for="email" :value="__('Email')" />
                                    <x-text-input id="email" name="email" type="email"
                                                 class="mt-1 block w-full"
                                                 value="{{ old('email', $user->email) }}"
                                                 required />
                                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                                </div>

                                <!-- Senha (opcional) -->
                                <div>
                                    <x-input-label for="password" :value="__('Nova Senha (deixe em branco para manter a atual)')" />
                                    <x-text-input id="password" name="password" type="password"
                                                 class="mt-1 block w-full" />
                                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                                </div>

                                <!-- Confirmar Senha -->
                                <div>
                                    <x-input-label for="password_confirmation" :value="__('Confirmar Nova Senha')" />
                                    <x-text-input id="password_confirmation" name="password_confirmation" type="password"
                                                 class="mt-1 block w-full" />
                                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                                </div>

                                @if(auth()->user()->isAdmin())
                                    <!-- Role -->
                                    <div>
                                        <x-input-label for="role" :value="__('Perfil')" />
                                        <select id="role" name="role"
                                                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                                required>
                                            <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Administrador</option>
                                            <option value="broker" {{ old('role', $user->role) == 'broker' ? 'selected' : '' }}>Corretor</option>
                                            <option value="viewer" {{ old('role', $user->role) == 'viewer' ? 'selected' : '' }}>Visualizador</option>
                                        </select>
                                        <x-input-error :messages="$errors->get('role')" class="mt-2" />
                                    </div>

                                    <!-- Empresa -->
                                    <div>
                                        <x-input-label for="company_id" :value="__('Empresa')" />
                                        <select id="company_id" name="company_id"
                                                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                                required>
                                            @foreach($companies as $company)
                                                <option value="{{ $company->id }}" {{ old('company_id', $user->company_id) == $company->id ? 'selected' : '' }}>
                                                    {{ $company->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <x-input-error :messages="$errors->get('company_id')" class="mt-2" />
                                    </div>

                                    <!-- Status -->
                                    <div>
                                        <div class="flex items-center">
                                            <input type="hidden" name="is_active" value="0">
                                            <input id="is_active" name="is_active" type="checkbox" value="1"
                                                   class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                                                   {{ old('is_active', $user->is_active) ? 'checked' : '' }}>
                                            <label for="is_active" class="ml-2 text-sm text-gray-600">
                                                Usuário ativo
                                            </label>
                                        </div>
                                        <x-input-error :messages="$errors->get('is_active')" class="mt-2" />
                                    </div>
                                @endif
                            </div>

                            <!-- Informações Pessoais -->
                            <div class="space-y-4">
                                <h3 class="text-lg font-semibold text-gray-900">Informações Pessoais</h3>

                                <!-- CPF -->
                                <div>
                                    <x-input-label for="cpf" :value="__('CPF')" />
                                    <x-text-input id="cpf" name="cpf" type="text"
                                                 class="mt-1 block w-full"
                                                 value="{{ old('cpf', $user->cpf) }}"
                                                 placeholder="000.000.000-00" />
                                    <x-input-error :messages="$errors->get('cpf')" class="mt-2" />
                                </div>

                                <!-- RG -->
                                <div>
                                    <x-input-label for="rg" :value="__('RG')" />
                                    <x-text-input id="rg" name="rg" type="text"
                                                 class="mt-1 block w-full"
                                                 value="{{ old('rg', $user->rg) }}"
                                                 placeholder="00.000.000-0" />
                                    <x-input-error :messages="$errors->get('rg')" class="mt-2" />
                                </div>

                                <!-- Data de Nascimento -->
                                <div>
                                    <x-input-label for="birth_date" :value="__('Data de Nascimento')" />
                                    <x-text-input id="birth_date" name="birth_date" type="date"
                                                 class="mt-1 block w-full"
                                                 value="{{ old('birth_date', $user->birth_date?->format('Y-m-d')) }}" />
                                    <x-input-error :messages="$errors->get('birth_date')" class="mt-2" />
                                </div>

                                <!-- Sexo -->
                                <div>
                                    <x-input-label for="gender" :value="__('Sexo')" />
                                    <select id="gender" name="gender"
                                            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                        <option value="">Selecione...</option>
                                        <option value="M" {{ old('gender', $user->gender) == 'M' ? 'selected' : '' }}>Masculino</option>
                                        <option value="F" {{ old('gender', $user->gender) == 'F' ? 'selected' : '' }}>Feminino</option>
                                        <option value="O" {{ old('gender', $user->gender) == 'O' ? 'selected' : '' }}>Outro</option>
                                    </select>
                                    <x-input-error :messages="$errors->get('gender')" class="mt-2" />
                                </div>

                                <!-- Telefone -->
                                <div>
                                    <x-input-label for="phone" :value="__('Telefone')" />
                                    <x-text-input id="phone" name="phone" type="text"
                                                 class="mt-1 block w-full"
                                                 value="{{ old('phone', $user->phone) }}"
                                                 placeholder="(00) 00000-0000" />
                                    <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                                </div>

                                <!-- WhatsApp -->
                                <div>
                                    <x-input-label for="whatsapp" :value="__('WhatsApp')" />
                                    <x-text-input id="whatsapp" name="whatsapp" type="text"
                                                 class="mt-1 block w-full"
                                                 value="{{ old('whatsapp', $user->whatsapp) }}"
                                                 placeholder="(00) 00000-0000" />
                                    <x-input-error :messages="$errors->get('whatsapp')" class="mt-2" />
                                </div>
                            </div>
                        </div>

                        <!-- Informações Profissionais -->
                        <div class="mt-8">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Informações Profissionais</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Endereço -->
                                <div>
                                    <x-input-label for="address" :value="__('Endereço')" />
                                    <textarea id="address" name="address"
                                              rows="3"
                                              class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('address', $user->address) }}</textarea>
                                    <x-input-error :messages="$errors->get('address')" class="mt-2" />
                                </div>

                                <!-- CRECI -->
                                <div>
                                    <x-input-label for="creci" :value="__('CRECI')" />
                                    <x-text-input id="creci" name="creci" type="text"
                                                 class="mt-1 block w-full"
                                                 value="{{ old('creci', $user->creci) }}"
                                                 placeholder="000000" />
                                    <x-input-error :messages="$errors->get('creci')" class="mt-2" />
                                </div>

                                <!-- Data de Admissão -->
                                <div>
                                    <x-input-label for="hire_date" :value="__('Data de Admissão')" />
                                    <x-text-input id="hire_date" name="hire_date" type="date"
                                                 class="mt-1 block w-full"
                                                 value="{{ old('hire_date', $user->hire_date?->format('Y-m-d')) }}" />
                                    <x-input-error :messages="$errors->get('hire_date')" class="mt-2" />
                                </div>

                                <!-- Salário Base -->
                                <div>
                                    <x-input-label for="base_salary" :value="__('Salário Base (R$)')" />
                                    <x-text-input id="base_salary" name="base_salary" type="number"
                                                 step="0.01" min="0"
                                                 class="mt-1 block w-full"
                                                 value="{{ old('base_salary', $user->base_salary) }}"
                                                 placeholder="0.00" />
                                    <x-input-error :messages="$errors->get('base_salary')" class="mt-2" />
                                </div>

                                <!-- Comissão (%) -->
                                <div>
                                    <x-input-label for="commission_rate" :value="__('Comissão (%)')" />
                                    <x-text-input id="commission_rate" name="commission_rate" type="number"
                                                 step="0.01" min="0" max="100"
                                                 class="mt-1 block w-full"
                                                 value="{{ old('commission_rate', $user->commission_rate) }}"
                                                 placeholder="0.00" />
                                    <x-input-error :messages="$errors->get('commission_rate')" class="mt-2" />
                                </div>

                                <!-- Observações -->
                                <div>
                                    <x-input-label for="notes" :value="__('Observações')" />
                                    <textarea id="notes" name="notes"
                                              rows="3"
                                              class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                              placeholder="Observações adicionais...">{{ old('notes', $user->notes) }}</textarea>
                                    <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                                </div>
                            </div>
                        </div>

                        @if(auth()->user()->isAdmin())
                            <!-- Projetos do Usuário -->
                            <div class="mt-8">
                                <h3 class="text-lg font-semibold text-gray-900 mb-4">Projetos Atribuídos</h3>
                                <div>
                                    <x-input-label for="project_ids" :value="__('Projetos do Usuário')" />
                                    <div class="mt-2 space-y-2 max-h-40 overflow-y-auto border border-gray-300 rounded-md p-3">
                                        @forelse($projects as $project)
                                            <label class="flex items-center">
                                                <input type="checkbox"
                                                       name="project_ids[]"
                                                       value="{{ $project->id }}"
                                                       class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                                                       {{ in_array($project->id, old('project_ids', $user->assignedProjects->pluck('id')->toArray())) ? 'checked' : '' }}>
                                                <span class="ml-2 text-sm text-gray-700">
                                                    {{ $project->name }}
                                                    <span class="text-gray-500">({{ $project->is_active ? 'Ativo' : 'Inativo' }})</span>
                                                </span>
                                            </label>
                                        @empty
                                            <p class="text-sm text-gray-500">Nenhum projeto disponível.</p>
                                        @endforelse
                                    </div>
                                    <p class="mt-1 text-sm text-gray-500">Selecione os projetos que este usuário terá acesso.</p>
                                    <x-input-error :messages="$errors->get('project_ids')" class="mt-2" />
                                </div>
                            </div>
                        @endif

                        <!-- Botões de Ação -->
                        <div class="flex items-center justify-end mt-8 space-x-4">
                            <a href="{{ route('users.show', $user) }}"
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
        // Formatação automática do CPF
        document.getElementById('cpf').addEventListener('input', function() {
            let value = this.value.replace(/\D/g, '');
            if (value.length <= 11) {
                value = value.replace(/^(\d{3})(\d{3})(\d{3})(\d{2})$/, '$1.$2.$3-$4');
                this.value = value;
            }
        });

        // Formatação automática do RG
        document.getElementById('rg').addEventListener('input', function() {
            let value = this.value.replace(/\D/g, '');
            if (value.length <= 9) {
                value = value.replace(/^(\d{2})(\d{3})(\d{3})(\d{1})$/, '$1.$2.$3-$4');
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

        // Formatação automática do WhatsApp
        document.getElementById('whatsapp').addEventListener('input', function() {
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

        // Formatação automática de valores monetários
        document.getElementById('base_salary').addEventListener('blur', function() {
            const value = parseFloat(this.value);
            if (!isNaN(value)) {
                this.value = value.toFixed(2);
            }
        });

        // Formatação automática de valores percentuais
        document.getElementById('commission_rate').addEventListener('blur', function() {
            const value = parseFloat(this.value);
            if (!isNaN(value)) {
                this.value = value.toFixed(2);
            }
        });
    </script>
    @endpush
</x-app-layout>
