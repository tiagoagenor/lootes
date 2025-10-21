<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Vendas') }}
            </h2>
            <a href="{{ route('sales.create') }}"
               class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150"
               style="background-color: #2563eb !important; color: white !important;">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                {{ __('Nova Venda') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if($sales->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cliente</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lote</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Corretor</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Valor</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Data</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ações</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($sales as $sale)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900">{{ $sale->customer_name }}</div>
                                                <div class="text-sm text-gray-500">{{ $sale->customer_email }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-900">{{ $sale->lot->number }}</div>
                                                <div class="text-sm text-gray-500">{{ $sale->lot->project->name }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-900">{{ $sale->broker->name }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-900">R$ {{ number_format($sale->sale_value, 2, ',', '.') }}</div>
                                                <div class="text-sm text-gray-500">Comissão: R$ {{ number_format($sale->commission_value, 2, ',', '.') }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="status-{{ $sale->status }} px-2 py-1 rounded-full text-xs">
                                                    {{ $sale->status_label }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                {{ $sale->sale_date->format('d/m/Y') }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                                <a href="{{ route('sales.show', $sale) }}" class="text-[#1e3a5f] hover:text-[#1a2f4f]">Ver</a>
                                                <a href="{{ route('sales.edit', $sale) }}" class="text-[#1e3a5f] hover:text-[#1a2f4f]">Editar</a>
                                                @if($sale->installments_count > 1)
                                                    <button onclick="openInstallmentsModal({{ $sale->id }})"
                                                            class="text-purple-600 hover:text-purple-800 font-medium">
                                                        Parcelas
                                                    </button>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-6">
                            {{ $sales->links() }}
                        </div>
                    @else
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">Nenhuma venda encontrada</h3>
                            <p class="mt-1 text-sm text-gray-500">Comece registrando sua primeira venda.</p>
                            <div class="mt-6">
                                <a href="{{ route('sales.create') }}"
                                   class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150"
                                   style="background-color: #2563eb !important; color: white !important;">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                    </svg>
                                    {{ __('Registrar Venda') }}
                                </a>
                            </div>
                        </div>
                    @endif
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

    @push('styles')
    <style>
        .status-pending {
            background-color: #fef3c7;
            color: #92400e;
        }
        .status-completed {
            background-color: #d1fae5;
            color: #065f46;
        }
        .status-cancelled {
            background-color: #fee2e2;
            color: #991b1b;
        }
    </style>
    @endpush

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

