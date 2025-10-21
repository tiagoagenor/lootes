<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Detalhes da Venda') }}
            </h2>
            <div class="flex space-x-2">
                @can('update', $sale)
                    <a href="{{ route('sales.edit', $sale) }}"
                       class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        Editar
                    </a>
                @endcan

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

                    <!-- Informações do Lote -->
                    <div class="bg-blue-50 p-6 rounded-lg mb-6">
                        <h3 class="text-lg font-semibold text-blue-900 mb-4">Informações do Lote</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Lote</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $sale->lot->number }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Projeto</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $sale->lot->project->name }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Quadra</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $sale->lot->block }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Área</label>
                                <p class="mt-1 text-sm text-gray-900">{{ number_format($sale->lot->effective_area ?? $sale->lot->area, 2) }} m²</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Valor do Lote</label>
                                <p class="mt-1 text-sm text-gray-900">R$ {{ number_format($sale->lot->total_value, 2, ',', '.') }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Status do Lote</label>
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                    {{ $sale->lot->status === 'available' ? 'bg-green-100 text-green-800' :
                                       ($sale->lot->status === 'reserved' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800') }}">
                                    {{ $sale->lot->status_label }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Informações do Cliente -->
                    <div class="bg-green-50 p-6 rounded-lg mb-6">
                        <h3 class="text-lg font-semibold text-green-900 mb-4">Informações do Cliente</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Nome</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $sale->customer_name }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Email</label>
                                <p class="mt-1 text-sm text-gray-900">
                                    <a href="mailto:{{ $sale->customer_email }}" class="text-blue-600 hover:text-blue-800">
                                        {{ $sale->customer_email }}
                                    </a>
                                </p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Telefone</label>
                                <p class="mt-1 text-sm text-gray-900">
                                    <a href="tel:{{ $sale->customer_phone }}" class="text-blue-600 hover:text-blue-800">
                                        {{ $sale->customer_phone }}
                                    </a>
                                </p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">CPF/CNPJ</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $sale->customer_document }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Informações Financeiras -->
                    <div class="bg-yellow-50 p-6 rounded-lg mb-6">
                        <h3 class="text-lg font-semibold text-yellow-900 mb-4">Informações Financeiras</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Valor da Venda</label>
                                <p class="mt-1 text-lg font-semibold text-gray-900">R$ {{ number_format($sale->sale_value, 2, ',', '.') }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Valor da Comissão</label>
                                <p class="mt-1 text-lg font-semibold text-gray-900">R$ {{ number_format($sale->commission_value, 2, ',', '.') }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Data da Venda</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $sale->sale_date->format('d/m/Y') }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Status da Venda</label>
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full"
                                      style="background-color: {{ $sale->status_color }}20; color: {{ $sale->status_color }};">
                                    {{ $sale->status_label }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Resumo do Financiamento -->
                    @if($sale->installments_count > 1)
                        <div class="bg-purple-50 p-6 rounded-lg mb-6">
                            <h3 class="text-lg font-semibold text-purple-900 mb-4">Resumo do Financiamento</h3>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm mb-4">
                                <div>
                                    <span class="text-gray-600">Valor Total:</span>
                                    <span class="font-semibold text-gray-900">R$ {{ number_format($sale->final_sale_value, 2, ',', '.') }}</span>
                                </div>
                                <div>
                                    <span class="text-gray-600">Valor de Entrada:</span>
                                    <span class="font-semibold text-blue-600">R$ {{ number_format($sale->down_payment ?? 0, 2, ',', '.') }}</span>
                                </div>
                                <div>
                                    <span class="text-gray-600">Valor a Financiar:</span>
                                    <span class="font-semibold text-green-600">R$ {{ number_format(($sale->final_sale_value - ($sale->down_payment ?? 0)), 2, ',', '.') }}</span>
                                </div>
                            </div>
                            <div class="text-sm text-gray-600 mb-4">
                                <span>Parcelas:</span>
                                <span class="font-semibold text-purple-600">{{ $sale->installments_count }}x</span>
                            </div>

                            <!-- Botão Ver Parcelas -->
                            <button onclick="openInstallmentsModal({{ $sale->id }})"
                                    class="inline-flex items-center px-4 py-2 bg-purple-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-purple-700 focus:bg-purple-700 active:bg-purple-900 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                Ver Parcelas
                            </button>
                        </div>
                    @endif

                    <!-- Informações do Corretor -->
                    <div class="bg-purple-50 p-6 rounded-lg mb-6">
                        <h3 class="text-lg font-semibold text-purple-900 mb-4">Informações do Corretor</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Nome</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $sale->broker->name }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Email</label>
                                <p class="mt-1 text-sm text-gray-900">
                                    <a href="mailto:{{ $sale->broker->email }}" class="text-blue-600 hover:text-blue-800">
                                        {{ $sale->broker->email }}
                                    </a>
                                </p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">CRECI</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $sale->broker->creci ?: 'Não informado' }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Observações -->
                    @if($sale->notes)
                        <div class="bg-gray-50 p-6 rounded-lg">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Observações</h3>
                            <p class="text-sm text-gray-700 whitespace-pre-line">{{ $sale->notes }}</p>
                        </div>
                    @endif

                    <!-- Informações do Sistema -->
                    <div class="mt-6 pt-6 border-t border-gray-200">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm text-gray-500">
                            <div>
                                <label class="block font-medium text-gray-700">Criado em</label>
                                <p>{{ $sale->created_at->format('d/m/Y H:i') }}</p>
                            </div>
                            <div>
                                <label class="block font-medium text-gray-700">Última atualização</label>
                                <p>{{ $sale->updated_at->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de Parcelas -->
    <div id="installmentsModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Parcelas da Venda</h3>
                    <button onclick="closeInstallmentsModal()" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <div id="installmentsContent" class="max-h-96 overflow-y-auto">
                    <!-- Conteúdo das parcelas será carregado aqui -->
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function openInstallmentsModal(saleId) {
            const modal = document.getElementById('installmentsModal');
            const content = document.getElementById('installmentsContent');

            // Mostrar loading
            content.innerHTML = `
                <div class="flex justify-center items-center py-8">
                    <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-purple-600"></div>
                    <span class="ml-2 text-gray-600">Carregando parcelas...</span>
                </div>
            `;

            modal.classList.remove('hidden');

            // Buscar parcelas via AJAX
            fetch(`/sales/${saleId}/installments`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        content.innerHTML = generateInstallmentsTable(data.installments, data.sale);
                    } else {
                        content.innerHTML = `
                            <div class="text-center py-8 text-red-600">
                                <p>Erro ao carregar parcelas: ${data.message}</p>
                            </div>
                        `;
                    }
                })
                .catch(error => {
                    content.innerHTML = `
                        <div class="text-center py-8 text-red-600">
                            <p>Erro ao carregar parcelas: ${error.message}</p>
                        </div>
                    `;
                });
        }

        function closeInstallmentsModal() {
            document.getElementById('installmentsModal').classList.add('hidden');
        }

        function generateInstallmentsTable(installments, sale) {
            let html = `
                <div class="mb-4 p-4 bg-gray-50 rounded-lg">
                    <h4 class="font-semibold text-gray-900">Informações da Venda</h4>
                    <div class="grid grid-cols-2 gap-4 mt-2 text-sm">
                        <div>
                            <span class="text-gray-600">Cliente:</span>
                            <span class="font-medium">${sale.customer_name}</span>
                        </div>
                        <div>
                            <span class="text-gray-600">Lote:</span>
                            <span class="font-medium">${sale.lot_number}</span>
                        </div>
                        <div>
                            <span class="text-gray-600">Valor Total:</span>
                            <span class="font-medium">R$ ${parseFloat(sale.final_sale_value).toLocaleString('pt-BR', {minimumFractionDigits: 2})}</span>
                        </div>
                        <div>
                            <span class="text-gray-600">Parcelas:</span>
                            <span class="font-medium">${installments.length}x</span>
                        </div>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Parcela</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Vencimento</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Capital</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Juros</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
            `;

            installments.forEach(installment => {
                const dueDate = new Date(installment.due_date).toLocaleDateString('pt-BR');
                const statusClass = getStatusClass(installment.status);
                const statusLabel = getStatusLabel(installment.status);

                html += `
                    <tr>
                        <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">
                            ${installment.installment_number}ª
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">
                            ${dueDate}
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">
                            R$ ${parseFloat(installment.amount).toLocaleString('pt-BR', {minimumFractionDigits: 2})}
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">
                            R$ ${parseFloat(installment.interest_amount).toLocaleString('pt-BR', {minimumFractionDigits: 2})}
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">
                            R$ ${parseFloat(installment.total_amount).toLocaleString('pt-BR', {minimumFractionDigits: 2})}
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <span class="px-2 py-1 rounded-full text-xs ${statusClass}">
                                ${statusLabel}
                            </span>
                        </td>
                    </tr>
                `;
            });

            html += `
                        </tbody>
                    </table>
                </div>
            `;

            return html;
        }

        function getStatusClass(status) {
            switch(status) {
                case 'pending': return 'bg-yellow-100 text-yellow-800';
                case 'paid': return 'bg-green-100 text-green-800';
                case 'overdue': return 'bg-red-100 text-red-800';
                case 'cancelled': return 'bg-gray-100 text-gray-800';
                default: return 'bg-gray-100 text-gray-800';
            }
        }

        function getStatusLabel(status) {
            switch(status) {
                case 'pending': return 'Pendente';
                case 'paid': return 'Pago';
                case 'overdue': return 'Vencido';
                case 'cancelled': return 'Cancelado';
                default: return 'Indefinido';
            }
        }

        // Fechar modal ao clicar fora
        document.getElementById('installmentsModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeInstallmentsModal();
            }
        });
    </script>
    @endpush
</x-app-layout>


