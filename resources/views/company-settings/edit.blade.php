<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Configurações da Empresa') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('company-settings.update') }}">
                        @csrf
                        @method('PUT')

                        <!-- Configurações de Comissão -->
                        <div class="mb-8">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Configurações de Comissão</h3>

                            <div class="bg-blue-50 p-4 rounded-lg">
                                <div class="mb-4">
                                    <x-input-label for="default_commission_rate" :value="__('Taxa de Comissão Padrão (%) *')" />
                                    <div class="mt-1 relative">
                                        <input id="default_commission_rate"
                                               name="default_commission_rate"
                                               type="number"
                                               step="0.01"
                                               min="0"
                                               max="100"
                                               value="{{ old('default_commission_rate', $defaultCommissionRate) }}"
                                               class="block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm pr-8"
                                               required>
                                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                            <span class="text-gray-500 sm:text-sm">%</span>
                                        </div>
                                    </div>
                                    <p class="mt-1 text-sm text-gray-500">
                                        Esta taxa será aplicada automaticamente em todas as vendas. Os corretores usarão este valor padrão.
                                    </p>
                                    <x-input-error :messages="$errors->get('default_commission_rate')" class="mt-2" />
                                </div>
                            </div>
                        </div>

                        <!-- Configurações de Desconto -->
                        <div class="mb-8">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Configurações de Desconto</h3>

                            <div class="bg-yellow-50 p-4 rounded-lg">
                                <div class="mb-4">
                                    <x-input-label for="max_discount_percentage" :value="__('Desconto Máximo Permitido (%) *')" />
                                    <div class="mt-1 relative">
                                        <input id="max_discount_percentage"
                                               name="max_discount_percentage"
                                               type="number"
                                               step="0.01"
                                               min="0"
                                               max="100"
                                               value="{{ old('max_discount_percentage', $maxDiscountPercentage) }}"
                                               class="block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm pr-8"
                                               required>
                                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                            <span class="text-gray-500 sm:text-sm">%</span>
                                        </div>
                                    </div>
                                    <p class="mt-1 text-sm text-gray-500">
                                        Limite máximo de desconto que pode ser aplicado nas vendas. O sistema impedirá descontos acima deste valor.
                                    </p>
                                    <x-input-error :messages="$errors->get('max_discount_percentage')" class="mt-2" />
                                </div>
                            </div>
                        </div>

            <!-- Configurações de Parcelas -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Configurações de Parcelas</h3>

                <div class="bg-purple-50 p-4 rounded-lg">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Quantidade Máxima de Parcelas -->
                        <div>
                            <x-input-label for="max_installments" :value="__('Quantidade Máxima de Parcelas *')" />
                            <div class="mt-1 relative">
                                <input id="max_installments"
                                       name="max_installments"
                                       type="number"
                                       min="1"
                                       value="{{ old('max_installments', $maxInstallments) }}"
                                       class="block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm pr-8"
                                       required>
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                    <span class="text-gray-500 sm:text-sm">x</span>
                                </div>
                            </div>
                            <p class="mt-1 text-sm text-gray-500">
                                Limite máximo de parcelas que pode ser oferecido nas vendas.
                            </p>
                            <x-input-error :messages="$errors->get('max_installments')" class="mt-2" />
                        </div>

                        <!-- Taxa de Juros Mensal -->
                        <div>
                            <x-input-label for="monthly_interest_rate" :value="__('Taxa de Juros Mensal (%) *')" />
                            <div class="mt-1 relative">
                                <input id="monthly_interest_rate"
                                       name="monthly_interest_rate"
                                       type="number"
                                       step="0.01"
                                       min="0"
                                       max="100"
                                       value="{{ old('monthly_interest_rate', $monthlyInterestRate) }}"
                                       class="block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm pr-8"
                                       required>
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                    <span class="text-gray-500 sm:text-sm">%</span>
                                </div>
                            </div>
                            <p class="mt-1 text-sm text-gray-500">
                                Taxa de juros aplicada mensalmente sobre o valor financiado.
                            </p>
                            <x-input-error :messages="$errors->get('monthly_interest_rate')" class="mt-2" />
                        </div>
                    </div>
                </div>
            </div>

                        <!-- Informações da Empresa -->
                        <div class="mb-8">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Informações da Empresa</h3>

                            <div class="bg-gray-50 p-4 rounded-lg">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Nome da Empresa</label>
                                        <p class="mt-1 text-sm text-gray-900">{{ $company->name }}</p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">CNPJ</label>
                                        <p class="mt-1 text-sm text-gray-900">{{ $company->cnpj }}</p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Email</label>
                                        <p class="mt-1 text-sm text-gray-900">{{ $company->email }}</p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Telefone</label>
                                        <p class="mt-1 text-sm text-gray-900">{{ $company->phone }}</p>
                                    </div>
                                </div>
                                <div class="mt-4">
                                    <a href="{{ route('companies.edit', $company) }}"
                                       class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                        </svg>
                                        Editar Informações da Empresa
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Botões de Ação -->
                        <div class="flex items-center justify-end space-x-4">
                            <a href="{{ route('dashboard') }}"
                               class="inline-flex items-center px-4 py-2 bg-gray-300 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400 focus:bg-gray-400 active:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                Cancelar
                            </a>

                            <x-primary-button>
                                {{ __('Salvar Configurações') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
