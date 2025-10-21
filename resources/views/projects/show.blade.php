<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $project->name }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('projects.map', $project) }}" class="btn-primary">
                    {{ __('Ver Mapa') }}
                </a>
                <a href="{{ route('projects.edit', $project) }}" class="btn-secondary">
                    {{ __('Editar') }}
                </a>
                <a href="{{ route('projects.index') }}" class="btn-secondary">
                    {{ __('Voltar') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Informações do Projeto -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Informações do Projeto</h3>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Nome</label>
                                    <p class="text-lg text-gray-900">{{ $project->name }}</p>
                                </div>

                                @if($project->description)
                                    <div>
                                        <label class="block text-sm font-medium text-gray-500">Descrição</label>
                                        <p class="text-gray-900">{{ $project->description }}</p>
                                    </div>
                                @endif

                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Endereço</label>
                                    <p class="text-gray-900">{{ $project->address }}</p>
                                </div>

                                @if($project->latitude && $project->longitude)
                                    <div>
                                        <label class="block text-sm font-medium text-gray-500">Coordenadas</label>
                                        <p class="text-gray-900">{{ $project->latitude }}, {{ $project->longitude }}</p>
                                    </div>
                                @endif

                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Status</label>
                                    <span class="status-{{ $project->is_active ? 'available' : 'sold' }} px-3 py-1 rounded-full text-sm">
                                        {{ $project->is_active ? 'Ativo' : 'Inativo' }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Estatísticas</h3>
                            <div class="grid grid-cols-2 gap-4">
                                <div class="card text-center">
                                    <div class="text-2xl font-bold text-[#1e3a5f]">{{ $project->lots->count() }}</div>
                                    <div class="text-sm text-gray-600">Total de Lotes</div>
                                </div>

                                <div class="card text-center">
                                    <div class="text-2xl font-bold text-[#10b981]">{{ $project->lots->where('status', 'available')->count() }}</div>
                                    <div class="text-sm text-gray-600">Disponíveis</div>
                                </div>

                                <div class="card text-center">
                                    <div class="text-2xl font-bold text-[#f59e0b]">{{ $project->lots->where('status', 'reserved')->count() }}</div>
                                    <div class="text-sm text-gray-600">Reservados</div>
                                </div>

                                <div class="card text-center">
                                    <div class="text-2xl font-bold text-[#64748b]">{{ $project->lots->where('status', 'sold')->count() }}</div>
                                    <div class="text-sm text-gray-600">Vendidos</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Lotes do Projeto -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-semibold text-gray-900">Lotes do Projeto</h3>
                        <a href="{{ route('lots.create') }}?project_id={{ $project->id }}" class="btn-primary">
                            {{ __('Adicionar Lote') }}
                        </a>
                    </div>

                    @if($project->lots->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lote</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Área</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Valor</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ações</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($project->lots as $lot)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900">{{ $lot->number }}</div>
                                                <div class="text-sm text-gray-500">Quadra {{ $lot->block }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="status-{{ $lot->status }} px-2 py-1 rounded-full text-xs">
                                                    {{ $lot->status_label }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                {{ number_format($lot->effective_area, 2) }} m²
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                R$ {{ number_format($lot->total_value, 2, ',', '.') }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                                <a href="{{ route('lots.show', $lot) }}" class="text-[#1e3a5f] hover:text-[#1a2f4f]">Ver</a>
                                                <a href="{{ route('lots.edit', $lot) }}" class="text-[#1e3a5f] hover:text-[#1a2f4f]">Editar</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">Nenhum lote encontrado</h3>
                            <p class="mt-1 text-sm text-gray-500">Adicione lotes a este projeto.</p>
                            <div class="mt-6">
                                <a href="{{ route('lots.create') }}?project_id={{ $project->id }}" class="btn-primary">
                                    {{ __('Adicionar Lote') }}
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>


