<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Dashboard - {{ $company->name ?? 'Sistema de Loteamentos' }}
            </h2>
            <div class="text-sm text-gray-600">
                Bem-vindo, {{ Auth::user()->name }}!
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="card">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Projetos</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $stats['total_projects'] }}</p>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-green-100 text-green-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total de Lotes</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $stats['total_lots'] }}</p>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-emerald-100 text-emerald-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Disponíveis</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $stats['available_lots'] }}</p>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Vendas</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $stats['total_sales'] }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Status dos Lotes -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="card">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Status dos Lotes</h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="w-3 h-3 bg-[#10b981] rounded-full mr-3"></div>
                            <span class="text-sm text-gray-600">Disponíveis</span>
                        </div>
                        <span class="text-sm font-medium text-gray-900">{{ $stats['available_lots'] }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="w-3 h-3 bg-[#f59e0b] rounded-full mr-3"></div>
                            <span class="text-sm text-gray-600">Reservados</span>
                        </div>
                        <span class="text-sm font-medium text-gray-900">{{ $stats['reserved_lots'] }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="w-3 h-3 bg-[#64748b] rounded-full mr-3"></div>
                            <span class="text-sm text-gray-600">Vendidos</span>
                        </div>
                        <span class="text-sm font-medium text-gray-900">{{ $stats['sold_lots'] }}</span>
                    </div>
                </div>
            </div>

            <div class="card">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Valor Total das Vendas</h3>
                <div class="text-3xl font-bold text-[#1e3a5f]">
                    R$ {{ number_format($stats['total_sales_value'], 2, ',', '.') }}
                </div>
                <p class="text-sm text-gray-600 mt-2">{{ $stats['total_sales'] }} vendas realizadas</p>
            </div>

            <div class="card">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Ações Rápidas</h3>
                <div class="space-y-2">
                    <a href="{{ route('projects.create') }}" class="block w-full btn-primary text-center">
                        Novo Projeto
                    </a>
                    <a href="{{ route('lots.create') }}" class="block w-full btn-secondary text-center">
                        Novo Lote
                    </a>
                    <a href="{{ route('brokers.create') }}" class="block w-full btn-secondary text-center">
                        Novo Corretor
                    </a>
                </div>
            </div>
        </div>

        <!-- Projetos Recentes e Vendas Recentes -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Projetos Recentes -->
            <div class="card">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Projetos Recentes</h3>
                    <a href="{{ route('projects.index') }}" class="text-sm text-[#1e3a5f] hover:underline">Ver todos</a>
                </div>
                <div class="space-y-3">
                    @forelse($recent_projects as $project)
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div>
                                <p class="font-medium text-gray-900">{{ $project->name }}</p>
                                <p class="text-sm text-gray-600">{{ $project->address }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-medium text-gray-900">{{ $project->lots_count ?? 0 }} lotes</p>
                                <p class="text-xs text-gray-500">{{ $project->created_at->format('d/m/Y') }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500 text-center py-4">Nenhum projeto encontrado</p>
                    @endforelse
                </div>
            </div>

            <!-- Vendas Recentes -->
            <div class="card">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Vendas Recentes</h3>
                    <a href="{{ route('sales.index') }}" class="text-sm text-[#1e3a5f] hover:underline">Ver todas</a>
                </div>
                <div class="space-y-3">
                    @forelse($recent_sales as $sale)
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div>
                                <p class="font-medium text-gray-900">{{ $sale->customer_name }}</p>
                                <p class="text-sm text-gray-600">Lote {{ $sale->lot->number }} - {{ $sale->lot->project->name }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-medium text-gray-900">R$ {{ number_format($sale->sale_value, 2, ',', '.') }}</p>
                                <p class="text-xs text-gray-500">{{ $sale->created_at->format('d/m/Y') }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500 text-center py-4">Nenhuma venda encontrada</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Top Corretores -->
        @if($top_brokers->count() > 0)
            <div class="card">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Top Corretores</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="table-header">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Corretor</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Vendas</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Valor Total</th>
                                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Comissões</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($top_brokers as $broker)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $broker->name }}</div>
                                        <div class="text-sm text-gray-500">{{ $broker->email }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $broker->completed_sales_count }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        R$ {{ number_format($broker->total_sales_value ?? 0, 2, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        R$ {{ number_format($broker->total_commissions ?? 0, 2, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
