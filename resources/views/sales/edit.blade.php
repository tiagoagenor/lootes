<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Editar Venda') }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('sales.show', $sale) }}"
                   class="inline-flex items-center px-4 py-2 bg-gray-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-600 focus:bg-gray-600 active:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                    Ver Detalhes
                </a>

                <a href="{{ route('sales.index') }}"
                   class="inline-flex items-center px-4 py-2 bg-gray-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-600 focus:bg-gray-600 active:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Voltar
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('sales.update', $sale) }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- Seleção de Projeto e Lote -->
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <h3 class="text-lg font-semibold text-blue-900 mb-4">Seleção do Lote</h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Projeto -->
                                <div>
                                    <x-input-label for="project_id" :value="__('Projeto *')" />
                                    <select id="project_id" name="project_id"
                                            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                            required>
                                        <option value="">Selecione um projeto</option>
                                        @foreach($projects as $project)
                                            <option value="{{ $project->id }}"
                                                    {{ old('project_id', $sale->lot->project_id) == $project->id ? 'selected' : '' }}>
                                                {{ $project->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <x-input-error :messages="$errors->get('project_id')" class="mt-2" />
                                </div>

                                <!-- Lote -->
                                <div>
                                    <x-input-label for="lot_id" :value="__('Lote *')" />
                                    <select id="lot_id" name="lot_id"
                                            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                            required>
                                        <option value="">Carregando lotes...</option>
                                    </select>
                                    <x-input-error :messages="$errors->get('lot_id')" class="mt-2" />
                                </div>
                            </div>
                        </div>

                        <!-- Responsável pela Venda e Informações do Lote -->
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            <!-- Responsável pela Venda -->
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <h3 class="text-lg font-semibold text-gray-900 mb-4">Responsável pela Venda</h3>

                                <div>
                                    <x-input-label for="broker_id" :value="__('Responsável pela Venda *')" />
                                    @if($user->isBroker())
                                        <!-- Se for corretor, mostrar como campo desabilitado -->
                                        <div class="mt-1 p-3 bg-gray-100 border border-gray-300 rounded-md">
                                            <div class="flex items-center">
                                                <svg class="w-5 h-5 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                                </svg>
                                                <span class="text-sm font-medium text-gray-900">{{ $user->name }}</span>
                                                <span class="ml-2 text-xs text-gray-500">({{ $user->creci ?: 'Sem CRECI' }})</span>
                                            </div>
                                        </div>
                                        <input type="hidden" name="broker_id" value="{{ $user->id }}">
                                        <p class="mt-1 text-xs text-gray-500">Você só pode editar vendas para si mesmo.</p>
                                    @else
                                        <!-- Se for admin, mostrar dropdown -->
                                        <select id="broker_id" name="broker_id"
                                                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                                required>
                                            <option value="">Selecione o responsável</option>
                                            @foreach($brokers as $broker)
                                                <option value="{{ $broker->id }}"
                                                        {{ old('broker_id', $sale->broker_id) == $broker->id ? 'selected' : '' }}>
                                                    {{ $broker->name }} - {{ $broker->role_label }} ({{ $broker->creci ?: 'Sem CRECI' }})
                                                </option>
                                            @endforeach
                                        </select>
                                    @endif
                                    <x-input-error :messages="$errors->get('broker_id')" class="mt-2" />
                                </div>
                            </div>

                            <!-- Informações do Lote -->
                            <div class="bg-blue-50 p-4 rounded-lg">
                                <h3 class="text-lg font-semibold text-blue-900 mb-4">Informações do Lote</h3>

                                <div id="lot-info" class="hidden">
                                    <div class="space-y-3">
                                        <div class="flex items-center justify-between p-3 bg-blue-100 border border-blue-200 rounded-md">
                                            <div>
                                                <p class="text-sm font-medium text-blue-900">Detalhes do Lote</p>
                                                <p id="lot-details" class="text-xs text-blue-700"></p>
                                            </div>
                                            <div class="text-right">
                                                <p id="lot-value" class="text-lg font-bold text-blue-900"></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div id="no-lot-selected" class="text-center py-4">
                                    <svg class="mx-auto h-6 w-6 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                    </svg>
                                    <p class="mt-1 text-xs text-blue-600">Selecione um lote para ver as informações</p>
                                </div>
                            </div>
                        </div>

                        <!-- Informações do Cliente -->
                        <div class="bg-green-50 p-4 rounded-lg">
                            <h3 class="text-lg font-semibold text-green-900 mb-4">Informações do Cliente</h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Nome do Cliente -->
                                <div>
                                    <x-input-label for="customer_name" :value="__('Nome do Cliente *')" />
                                    <x-text-input id="customer_name" name="customer_name" type="text"
                                                 class="mt-1 block w-full" :value="old('customer_name', $sale->customer_name)"
                                                 placeholder="Nome completo do cliente" required />
                                    <x-input-error :messages="$errors->get('customer_name')" class="mt-2" />
                                </div>

                                <!-- Email do Cliente -->
                                <div>
                                    <x-input-label for="customer_email" :value="__('Email do Cliente *')" />
                                    <x-text-input id="customer_email" name="customer_email" type="email"
                                                 class="mt-1 block w-full" :value="old('customer_email', $sale->customer_email)"
                                                 placeholder="email@exemplo.com" required />
                                    <x-input-error :messages="$errors->get('customer_email')" class="mt-2" />
                                </div>

                                <!-- Telefone do Cliente -->
                                <div>
                                    <x-input-label for="customer_phone" :value="__('Telefone do Cliente *')" />
                                    <x-text-input id="customer_phone" name="customer_phone" type="text"
                                                 class="mt-1 block w-full" :value="old('customer_phone', $sale->customer_phone)"
                                                 placeholder="(11) 99999-9999" required />
                                    <x-input-error :messages="$errors->get('customer_phone')" class="mt-2" />
                                </div>

                                <!-- Documento do Cliente -->
                                <div>
                                    <x-input-label for="customer_document" :value="__('CPF/CNPJ do Cliente *')" />
                                    <x-text-input id="customer_document" name="customer_document" type="text"
                                                 class="mt-1 block w-full" :value="old('customer_document', $sale->customer_document)"
                                                 placeholder="000.000.000-00" required />
                                    <x-input-error :messages="$errors->get('customer_document')" class="mt-2" />
                                </div>
                            </div>
                        </div>

                        <!-- Informações Financeiras -->
                        <div class="bg-yellow-50 p-4 rounded-lg">
                            <h3 class="text-lg font-semibold text-yellow-900 mb-4">Informações Financeiras</h3>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <!-- Valor da Venda e Taxa de Comissão -->
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <!-- Valor da Venda (não editável) -->
                                    <div>
                                        <x-input-label for="sale_value" :value="__('Valor da Venda *')" />
                                        <div class="mt-1 p-3 bg-gray-100 border border-gray-300 rounded-md">
                                            <div class="flex items-center">
                                                <svg class="w-5 h-5 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                                </svg>
                                                <span id="sale_value_display" class="text-sm font-medium text-gray-900">R$ {{ number_format($sale->sale_value, 2, ',', '.') }}</span>
                                            </div>
                                        </div>
                                        <input type="hidden" id="sale_value" name="sale_value" value="{{ $sale->sale_value }}">
                                        <p class="mt-1 text-sm text-gray-500">
                                            Valor definido pelo lote selecionado
                                        </p>
                                    </div>

                                    <!-- Taxa de Comissão -->
                                    <div>
                                        <x-input-label for="commission_rate" :value="__('Taxa de Comissão (%)')" />
                                        @if($user->isAdmin())
                                            <!-- Admin pode editar -->
                                            <div class="mt-1 relative">
                                                <input id="commission_rate" name="commission_rate" type="number" step="0.01" min="0" max="100"
                                                       class="block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm pr-8"
                                                       value="{{ old('commission_rate', $sale->commission_rate ?? $user->company->getSetting('default_commission_rate', '5.00')) }}"
                                                       placeholder="Taxa de comissão" />
                                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                                    <span class="text-gray-500 sm:text-sm">%</span>
                                                </div>
                                            </div>
                                            <p class="mt-1 text-sm text-gray-500">
                                                Taxa padrão: {{ $user->company->getSetting('default_commission_rate', '5.00') }}%
                                            </p>
                                            <!-- Campo oculto para o valor da comissão -->
                                            <input type="hidden" id="commission_value" name="commission_value" value="{{ $sale->commission_value }}">
                                        @else
                                            <!-- Corretor vê campo fixo -->
                                            <div class="mt-1 p-3 bg-gray-100 border border-gray-300 rounded-md">
                                                <div class="flex items-center">
                                                    <svg class="w-5 h-5 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                                    </svg>
                                                    <span class="text-sm font-medium text-gray-900">Taxa padrão: {{ $user->company->getSetting('default_commission_rate', '5.00') }}%</span>
                                                </div>
                                            </div>
                                            <input type="hidden" name="commission_rate" value="{{ $user->company->getSetting('default_commission_rate', '5.00') }}">
                                            <input type="hidden" name="commission_value" value="{{ $sale->commission_value }}">
                                        @endif
                                        <x-input-error :messages="$errors->get('commission_rate')" class="mt-2" />
                                        <x-input-error :messages="$errors->get('commission_value')" class="mt-2" />
                                    </div>
                                </div>

                                <!-- Desconto -->
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <!-- Porcentagem de Desconto -->
                                    <div>
                                        <x-input-label for="discount_percentage" :value="__('Desconto (%)')" />
                                        <div class="mt-1 relative">
                                            <input id="discount_percentage" name="discount_percentage" type="number" step="0.01" min="0" max="100"
                                                   class="block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm pr-8"
                                                   value="{{ old('discount_percentage', $sale->discount_percentage) }}"
                                                   placeholder="0,00" />
                                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                                <span class="text-gray-500 sm:text-sm">%</span>
                                            </div>
                                        </div>
                                        <p class="mt-1 text-sm text-gray-500">
                                            Deixe em branco se não houver desconto
                                        </p>
                                        <x-input-error :messages="$errors->get('discount_percentage')" class="mt-2" />
                                    </div>

                                    <!-- Valor do Desconto (calculado automaticamente) -->
                                    <div>
                                        <x-input-label for="discount_value" :value="__('Valor do Desconto')" />
                                        <div class="mt-1 p-3 bg-gray-100 border border-gray-300 rounded-md">
                                            <div class="flex items-center">
                                                <svg class="w-5 h-5 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                                </svg>
                                                <span id="discount_value_display" class="text-sm font-medium text-gray-900">R$ {{ number_format($sale->discount_value ?? 0, 2, ',', '.') }}</span>
                                            </div>
                                        </div>
                                        <input type="hidden" id="discount_value" name="discount_value" value="{{ $sale->discount_value ?? 0 }}">
                                        <p class="mt-1 text-sm text-gray-500">
                                            Calculado automaticamente
                                        </p>
                                    </div>
                                </div>

                                <!-- Resumo Financeiro -->
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <!-- Valor Original da Venda -->
                                    <div>
                                        <x-input-label for="original_value" :value="__('Valor Original da Venda')" />
                                        <div class="mt-1 p-3 bg-blue-50 border border-blue-200 rounded-md">
                                            <div class="flex items-center">
                                                <svg class="w-5 h-5 text-blue-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                                </svg>
                                                <span id="original_value_display" class="text-sm font-medium text-blue-900">R$ {{ number_format($sale->sale_value, 2, ',', '.') }}</span>
                                            </div>
                                        </div>
                                        <p class="mt-1 text-sm text-gray-500">
                                            Valor do lote selecionado
                                        </p>
                                    </div>

                                    <!-- Valor Final da Venda -->
                                    <div>
                                        <x-input-label for="final_value" :value="__('Valor Final da Venda')" />
                                        <div class="mt-1 p-3 bg-green-50 border border-green-200 rounded-md">
                                            <div class="flex items-center">
                                                <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                                <span id="final_value_display" class="text-sm font-medium text-green-900">R$ {{ number_format($sale->final_sale_value, 2, ',', '.') }}</span>
                                            </div>
                                        </div>
                                        <p class="mt-1 text-sm text-gray-500">
                                            Valor final após desconto
                                        </p>
                                    </div>
                                </div>

                                <!-- Descrição do Desconto -->
                                <div id="discount_description_field" class="{{ $sale->discount_percentage ? '' : 'hidden' }}">
                                    <x-input-label for="discount_description" :value="__('Descrição do Desconto')" />
                                    <textarea id="discount_description" name="discount_description" rows="3"
                                              class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                              placeholder="Explique o motivo do desconto...">{{ old('discount_description', $sale->discount_description) }}</textarea>
                                    <p class="mt-1 text-sm text-gray-500">
                                        Obrigatório quando há desconto aplicado
                                    </p>
                                    <x-input-error :messages="$errors->get('discount_description')" class="mt-2" />
                                </div>
                            </div>
                        </div>

                        <!-- Parcelas e Tipo de Pagamento -->
                        <div class="bg-purple-50 p-4 rounded-lg">
                            <h3 class="text-lg font-semibold text-purple-900 mb-4">Parcelas e Tipo de Pagamento</h3>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <!-- Valor de Entrada -->
                                <div>
                                    <x-input-label for="down_payment" :value="__('Valor de Entrada')" />
                                    <div class="mt-1 relative">
                                        <input id="down_payment" name="down_payment" type="number" step="0.01" min="0"
                                               class="block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm pr-8"
                                               value="{{ old('down_payment', $sale->down_payment ?? '0') }}"
                                               placeholder="0,00" />
                                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                            <span class="text-gray-500 sm:text-sm">R$</span>
                                        </div>
                                    </div>
                                    <p class="mt-1 text-sm text-gray-500">
                                        Valor pago na entrada (opcional)
                                    </p>
                                    <x-input-error :messages="$errors->get('down_payment')" class="mt-2" />
                                </div>

                                <!-- Quantidade de Parcelas -->
                                <div>
                                    <x-input-label for="installments_count" :value="__('Quantidade de Parcelas *')" />
                                    <select id="installments_count" name="installments_count"
                                            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                            required>
                                        @for($i = 1; $i <= $user->company->getSetting('max_installments', '12'); $i++)
                                            <option value="{{ $i }}" {{ old('installments_count', $sale->installments_count ?? 1) == $i ? 'selected' : '' }}>
                                                {{ $i }}x
                                            </option>
                                        @endfor
                                    </select>
                                    <p class="mt-1 text-sm text-gray-500">
                                        Máximo: {{ $user->company->getSetting('max_installments', '12') }} parcelas
                                    </p>
                                    <x-input-error :messages="$errors->get('installments_count')" class="mt-2" />
                                </div>

                                <!-- Tipo de Pagamento -->
                                <div>
                                    <x-input-label for="payment_type_id" :value="__('Tipo de Pagamento *')" />
                                    <select id="payment_type_id" name="payment_type_id"
                                            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                            required>
                                        <option value="">Selecione um tipo de pagamento</option>
                                        @foreach($paymentTypes as $paymentType)
                                            <option value="{{ $paymentType->id }}"
                                                    {{ old('payment_type_id', $sale->payment_type_id) == $paymentType->id ? 'selected' : '' }}>
                                                {{ $paymentType->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <p class="mt-1 text-sm text-gray-500">
                                        Selecione como o cliente irá pagar
                                    </p>
                                    <x-input-error :messages="$errors->get('payment_type_id')" class="mt-2" />
                                </div>
                            </div>

                            <!-- Resumo do Financiamento -->
                            <div class="mt-6 bg-white p-4 rounded-lg border border-purple-200">
                                <h4 class="text-sm font-semibold text-purple-900 mb-3">Resumo do Financiamento</h4>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                                    <div>
                                        <span class="text-gray-600">Valor Total:</span>
                                        <span id="total_value_display" class="font-semibold text-gray-900">R$ 0,00</span>
                                    </div>
                                    <div>
                                        <span class="text-gray-600">Valor de Entrada:</span>
                                        <span id="down_payment_display" class="font-semibold text-blue-600">R$ 0,00</span>
                                    </div>
                                    <div>
                                        <span class="text-gray-600">Valor a Financiar:</span>
                                        <span id="financing_value_display" class="font-semibold text-green-600">R$ 0,00</span>
                                    </div>
                                </div>
                                <div class="mt-3 text-sm text-gray-600">
                                    <span>Valor por Parcela:</span>
                                    <span id="installment_value_display" class="font-semibold text-purple-600">R$ 0,00</span>
                                </div>
                            </div>

                                <!-- Data da Venda -->
                                <div>
                                    <x-input-label for="sale_date" :value="__('Data da Venda *')" />
                                    <x-text-input id="sale_date" name="sale_date" type="date"
                                                 class="mt-1 block w-full" :value="old('sale_date', $sale->sale_date->format('Y-m-d'))"
                                                 required />
                                    <x-input-error :messages="$errors->get('sale_date')" class="mt-2" />
                                </div>
                            </div>
                        </div>

                        <!-- Status e Observações -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Status e Observações</h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Status -->
                                <div>
                                    <x-input-label for="status" :value="__('Status da Venda *')" />
                                    <select id="status" name="status"
                                            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                            required>
                                        <option value="">Selecione o status</option>
                                        <option value="pending" {{ old('status', $sale->status) == 'pending' ? 'selected' : '' }}>Pendente</option>
                                        <option value="completed" {{ old('status', $sale->status) == 'completed' ? 'selected' : '' }}>Concluída</option>
                                        <option value="cancelled" {{ old('status', $sale->status) == 'cancelled' ? 'selected' : '' }}>Cancelada</option>
                                    </select>
                                    <x-input-error :messages="$errors->get('status')" class="mt-2" />
                                </div>

                                <!-- Observações -->
                                <div>
                                    <x-input-label for="notes" :value="__('Observações')" />
                                    <textarea id="notes" name="notes" rows="3"
                                              class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                              placeholder="Observações adicionais sobre a venda">{{ old('notes', $sale->notes) }}</textarea>
                                    <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                                </div>
                            </div>
                        </div>

                        <!-- Botões -->
                        <div class="flex items-center justify-end space-x-4">
                            <a href="{{ route('sales.show', $sale) }}"
                               class="inline-flex items-center px-4 py-2 bg-gray-300 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400 focus:bg-gray-400 active:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                Cancelar
                            </a>

                            <x-primary-button>
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                Atualizar Venda
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        // Máscara para telefone
        document.getElementById('customer_phone').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length <= 11) {
                value = value.replace(/(\d{2})(\d{5})(\d{4})/, '($1) $2-$3');
            } else {
                value = value.replace(/(\d{2})(\d{4})(\d{4})/, '($1) $2-$3');
            }
            e.target.value = value;
        });

        // Máscara para CPF/CNPJ
        document.getElementById('customer_document').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length <= 11) {
                value = value.replace(/(\d{3})(\d{3})(\d{3})(\d{2})/, '$1.$2.$3-$4');
            } else {
                value = value.replace(/(\d{2})(\d{3})(\d{3})(\d{4})(\d{2})/, '$1.$2.$3/$4-$5');
            }
            e.target.value = value;
        });

        // Máscara para valores monetários
        document.getElementById('sale_value').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            value = (value / 100).toFixed(2);
            e.target.value = value;
        });

        document.getElementById('commission_value').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            value = (value / 100).toFixed(2);
            e.target.value = value;
        });

        // Função para carregar lotes do projeto
        function loadLotsForProject(projectId, selectedLotId = null) {
            const lotSelect = document.getElementById('lot_id');

            if (projectId) {
                // Buscar lotes do projeto (todos, não apenas disponíveis, para edição)
                return fetch(`/api/projects/${projectId}/lots`)
                    .then(response => response.json())
                    .then(lots => {
                        lotSelect.innerHTML = '<option value="">Selecione um lote</option>';

                        lots.forEach(lot => {
                            const option = document.createElement('option');
                            option.value = lot.id;
                            option.textContent = `${lot.number} (${parseFloat(lot.effective_area || lot.area).toLocaleString('pt-BR', {minimumFractionDigits: 2})} m²)`;
                            option.setAttribute('data-value', lot.total_value);
                            option.setAttribute('data-area', lot.effective_area || lot.area);
                            option.setAttribute('data-number', lot.number);

                            // Selecionar o lote atual se for edição
                            if (selectedLotId && lot.id == selectedLotId) {
                                option.selected = true;
                            }

                            lotSelect.appendChild(option);
                        });

                        lotSelect.disabled = false;
                    })
                    .catch(error => {
                        console.error('Erro ao carregar lotes:', error);
                        lotSelect.innerHTML = '<option value="">Erro ao carregar lotes</option>';
                    });
            } else {
                lotSelect.innerHTML = '<option value="">Primeiro selecione um projeto</option>';
                lotSelect.disabled = true;
                return Promise.resolve();
            }
        }

        // Carregar lotes quando projeto for selecionado
        document.getElementById('project_id').addEventListener('change', function(e) {
            const projectId = e.target.value;
            const lotInfo = document.getElementById('lot-info');

            // Esconder informações do lote quando projeto mudar
            lotInfo.classList.add('hidden');

            loadLotsForProject(projectId);
        });

        // Carregar lotes iniciais se já houver projeto selecionado
        document.addEventListener('DOMContentLoaded', function() {
            const projectSelect = document.getElementById('project_id');
            const currentProjectId = projectSelect.value;
            const currentLotId = {{ $sale->lot_id }};

            if (currentProjectId) {
                loadLotsForProject(currentProjectId, currentLotId).then(() => {
                    // Mostrar informações do lote atual após carregar
                    const lotSelect = document.getElementById('lot_id');
                    if (lotSelect.value) {
                        lotSelect.dispatchEvent(new Event('change'));
                    }
                });
            }
        });

        // Mostrar informações do lote e preencher valor da venda
        document.getElementById('lot_id').addEventListener('change', function(e) {
            const selectedOption = e.target.options[e.target.selectedIndex];
            const lotInfo = document.getElementById('lot-info');
            const noLotSelected = document.getElementById('no-lot-selected');
            const lotDetails = document.getElementById('lot-details');
            const lotValue = document.getElementById('lot-value');

            if (selectedOption.value) {
                const lotNumber = selectedOption.getAttribute('data-number');
                const lotArea = selectedOption.getAttribute('data-area');
                const lotPrice = selectedOption.getAttribute('data-value');

                // Mostrar informações do lote
                lotDetails.textContent = `Lote ${lotNumber} • ${parseFloat(lotArea).toLocaleString('pt-BR', {minimumFractionDigits: 2})} m²`;
                lotValue.textContent = `R$ ${parseFloat(lotPrice).toLocaleString('pt-BR', {minimumFractionDigits: 2})}`;
                lotInfo.classList.remove('hidden');
                noLotSelected.classList.add('hidden');

                    // Preencher valor da venda
                    document.getElementById('sale_value').value = parseFloat(lotPrice).toFixed(2);
                    document.getElementById('sale_value_display').textContent = `R$ ${parseFloat(lotPrice).toLocaleString('pt-BR', {minimumFractionDigits: 2})}`;

                    // Calcular valor da comissão
                    calculateCommissionValue();

                    // Recalcular desconto e valores finais
                    calculateDiscountValue();
            } else {
                // Esconder informações se nenhum lote selecionado
                lotInfo.classList.add('hidden');
                noLotSelected.classList.remove('hidden');
            }
        });

        // Função para calcular valor da comissão baseado na taxa
        function calculateCommissionValue() {
            const saleValueInput = document.getElementById('sale_value');
            const commissionRateInput = document.getElementById('commission_rate');
            const commissionValueInput = document.getElementById('commission_value');

            if (saleValueInput && commissionRateInput && commissionValueInput && saleValueInput.value && commissionRateInput.value) {
                const saleValue = parseFloat(saleValueInput.value);
                const commissionRate = parseFloat(commissionRateInput.value);
                const commissionValue = (saleValue * commissionRate) / 100;

                // Sempre calcular o valor da comissão
                commissionValueInput.value = commissionValue.toFixed(2);
            }
        }

        // Função para calcular valor do desconto
        function calculateDiscountValue() {
            const saleValueInput = document.getElementById('sale_value');
            const discountPercentageInput = document.getElementById('discount_percentage');
            const discountValueInput = document.getElementById('discount_value');
            const discountValueDisplay = document.getElementById('discount_value_display');
            const discountDescriptionField = document.getElementById('discount_description_field');
            const originalValueDisplay = document.getElementById('original_value_display');
            const finalValueDisplay = document.getElementById('final_value_display');

            if (saleValueInput && discountPercentageInput && discountValueInput && saleValueInput.value) {
                const saleValue = parseFloat(saleValueInput.value);
                const discountPercentage = parseFloat(discountPercentageInput.value) || 0;

                // Atualizar valor original
                originalValueDisplay.textContent = `R$ ${saleValue.toLocaleString('pt-BR', {minimumFractionDigits: 2})}`;

                if (discountPercentage > 0) {
                    const discountValue = (saleValue * discountPercentage) / 100;
                    const finalValue = saleValue - discountValue;

                    discountValueInput.value = discountValue.toFixed(2);
                    discountValueDisplay.textContent = `R$ ${discountValue.toLocaleString('pt-BR', {minimumFractionDigits: 2})}`;
                    finalValueDisplay.textContent = `R$ ${finalValue.toLocaleString('pt-BR', {minimumFractionDigits: 2})}`;
                    discountDescriptionField.classList.remove('hidden');
                } else {
                    discountValueInput.value = '0.00';
                    discountValueDisplay.textContent = 'R$ 0,00';
                    finalValueDisplay.textContent = `R$ ${saleValue.toLocaleString('pt-BR', {minimumFractionDigits: 2})}`;
                    discountDescriptionField.classList.add('hidden');
                }
            }
        }

        // Função para validar desconto máximo
        function validateDiscountPercentage() {
            const discountPercentageInput = document.getElementById('discount_percentage');
            const maxDiscountPercentage = {{ $user->company->getSetting('max_discount_percentage', '10.00') }};

            if (discountPercentageInput.value && parseFloat(discountPercentageInput.value) > maxDiscountPercentage) {
                discountPercentageInput.setCustomValidity('Você não pode dar desconto maior que o permitido');
                discountPercentageInput.reportValidity();
                return false;
            } else {
                discountPercentageInput.setCustomValidity('');
                return true;
            }
        }

        // Função para calcular resumo do financiamento
        function calculateFinancingSummary() {
            const saleValueInput = document.getElementById('sale_value');
            const downPaymentInput = document.getElementById('down_payment');
            const installmentsCountSelect = document.getElementById('installments_count');
            const discountPercentageInput = document.getElementById('discount_percentage');

            const totalValueDisplay = document.getElementById('total_value_display');
            const downPaymentDisplay = document.getElementById('down_payment_display');
            const financingValueDisplay = document.getElementById('financing_value_display');
            const installmentValueDisplay = document.getElementById('installment_value_display');

            if (saleValueInput && downPaymentInput && installmentsCountSelect && saleValueInput.value) {
                const saleValue = parseFloat(saleValueInput.value);
                const downPayment = parseFloat(downPaymentInput.value) || 0;
                const installmentsCount = parseInt(installmentsCountSelect.value) || 1;
                const discountPercentage = parseFloat(discountPercentageInput.value) || 0;

                // Calcular valor final após desconto
                const discountValue = (saleValue * discountPercentage) / 100;
                const finalSaleValue = saleValue - discountValue;

                // Calcular financiamento baseado no valor final
                const financingValue = finalSaleValue - downPayment;

                // Calcular valor da parcela com juros (aproximado)
                const monthlyInterestRate = {{ $user->company->getSetting('monthly_interest_rate', '1.00') }};
                const baseInstallmentValue = financingValue / installmentsCount;
                const averageInterestAmount = (financingValue * monthlyInterestRate) / 100;
                const installmentValueWithInterest = baseInstallmentValue + averageInterestAmount;

                // Atualizar displays
                totalValueDisplay.textContent = `R$ ${finalSaleValue.toLocaleString('pt-BR', {minimumFractionDigits: 2})}`;
                downPaymentDisplay.textContent = `R$ ${downPayment.toLocaleString('pt-BR', {minimumFractionDigits: 2})}`;
                financingValueDisplay.textContent = `R$ ${financingValue.toLocaleString('pt-BR', {minimumFractionDigits: 2})}`;
                installmentValueDisplay.textContent = `R$ ${installmentValueWithInterest.toLocaleString('pt-BR', {minimumFractionDigits: 2})} (com juros)`;
            }
        }

        // Calcular comissão quando valor da venda ou taxa mudar
        document.getElementById('sale_value').addEventListener('input', function(e) {
            calculateCommissionValue();
        });

        document.getElementById('commission_rate').addEventListener('input', function(e) {
            calculateCommissionValue();
        });

        // Calcular desconto quando porcentagem mudar
        document.getElementById('discount_percentage').addEventListener('input', function(e) {
            if (validateDiscountPercentage()) {
                calculateDiscountValue();
                calculateFinancingSummary(); // Recalcular financiamento
            }
        });

        // Validar desconto quando sair do campo
        document.getElementById('discount_percentage').addEventListener('blur', function(e) {
            validateDiscountPercentage();
        });

        // Calcular resumo do financiamento quando campos mudarem
        document.getElementById('down_payment').addEventListener('input', function(e) {
            calculateFinancingSummary();
        });

        document.getElementById('installments_count').addEventListener('change', function(e) {
            calculateFinancingSummary();
        });

        // Calcular comissão quando a página carregar
        document.addEventListener('DOMContentLoaded', function() {
            // Aguardar um pouco para garantir que todos os elementos estejam carregados
            setTimeout(function() {
                calculateCommissionValue();
                calculateDiscountValue();
                calculateFinancingSummary();
            }, 100);
        });
    </script>
    @endpush
</x-app-layout>

