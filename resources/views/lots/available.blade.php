<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Lotes Disponíveis') }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('lots.index') }}"
                   class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Todos os Lotes
                </a>
                @can('create', App\Models\Lot::class)
                    <a href="{{ route('lots.create') }}"
                       class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                        Novo Lote
                    </a>
                @endcan
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Filtros -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Filtros</h3>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div>
                            <label for="project_filter" class="block text-sm font-medium text-gray-700">Projeto</label>
                            <select id="project_filter" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="">Todos os projetos</option>
                                @foreach($lots->pluck('project.name')->unique() as $projectName)
                                    <option value="{{ $projectName }}">{{ $projectName }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="block_filter" class="block text-sm font-medium text-gray-700">Quadra</label>
                            <select id="block_filter" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="">Todas as quadras</option>
                                @foreach($lots->pluck('block')->unique() as $block)
                                    <option value="{{ $block }}">{{ $block }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="min_area" class="block text-sm font-medium text-gray-700">Área Mínima (m²)</label>
                            <input type="number" id="min_area" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" placeholder="Ex: 100">
                        </div>
                        <div>
                            <label for="max_value" class="block text-sm font-medium text-gray-700">Valor Máximo (R$)</label>
                            <input type="number" id="max_value" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" placeholder="Ex: 50000">
                        </div>
                    </div>
                    <div class="mt-4 flex space-x-2">
                        <button id="apply_filters" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Aplicar Filtros
                        </button>
                        <button id="clear_filters" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Limpar
                        </button>
                        <button id="export_excel" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                            Exportar Excel
                        </button>
                    </div>
                </div>
            </div>

            <!-- Estatísticas -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Total de Lotes</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ $lots->count() }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Projetos</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ $lots->pluck('project.name')->unique()->count() }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-yellow-100 rounded-full flex items-center justify-center">
                                    <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Valor Médio</p>
                                <p class="text-2xl font-semibold text-gray-900">R$ {{ number_format($lots->avg('total_value'), 2, ',', '.') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center">
                                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Área Média</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ number_format($lots->avg('area'), 0, ',', '.') }} m²</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Lista de Lotes -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Lotes Disponíveis</h3>

                    @if($lots->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200" id="lots-table">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Lote
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Projeto
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Quadra
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Área
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Valor
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Parcelas
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Ações
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($lots as $lot)
                                        <tr class="lot-row"
                                            data-project="{{ $lot->project->name }}"
                                            data-block="{{ $lot->block }}"
                                            data-area="{{ $lot->area }}"
                                            data-value="{{ $lot->total_value }}">
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                {{ $lot->number }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                <a href="{{ route('projects.show', $lot->project) }}"
                                                   class="text-blue-600 hover:text-blue-800">
                                                    {{ $lot->project->name }}
                                                </a>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $lot->block }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ number_format($lot->area, 2, ',', '.') }} m²
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-green-600">
                                                R$ {{ number_format($lot->total_value, 2, ',', '.') }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $lot->installments_count }}x
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                <div class="flex space-x-2">
                                                    <a href="{{ route('lots.show', $lot) }}"
                                                       class="text-blue-600 hover:text-blue-800">
                                                        Ver
                                                    </a>
                                                    @can('update', $lot)
                                                        <a href="{{ route('lots.edit', $lot) }}"
                                                           class="text-indigo-600 hover:text-indigo-800">
                                                            Editar
                                                        </a>
                                                    @endcan
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Paginação -->
                        <div class="mt-6">
                            {{ $lots->links() }}
                        </div>
                    @else
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">Nenhum lote disponível</h3>
                            <p class="mt-1 text-sm text-gray-500">Não há lotes disponíveis para venda no momento.</p>
                            @can('create', App\Models\Lot::class)
                                <div class="mt-6">
                                    <a href="{{ route('lots.create') }}"
                                       class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">
                                        Criar Primeiro Lote
                                    </a>
                                </div>
                            @endcan
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        // Filtros
        document.getElementById('apply_filters').addEventListener('click', function() {
            const projectFilter = document.getElementById('project_filter').value;
            const blockFilter = document.getElementById('block_filter').value;
            const minArea = parseFloat(document.getElementById('min_area').value) || 0;
            const maxValue = parseFloat(document.getElementById('max_value').value) || Infinity;

            const rows = document.querySelectorAll('.lot-row');
            let visibleCount = 0;

            rows.forEach(row => {
                const project = row.dataset.project;
                const block = row.dataset.block;
                const area = parseFloat(row.dataset.area);
                const value = parseFloat(row.dataset.value);

                const showRow =
                    (projectFilter === '' || project === projectFilter) &&
                    (blockFilter === '' || block === blockFilter) &&
                    area >= minArea &&
                    value <= maxValue;

                row.style.display = showRow ? '' : 'none';
                if (showRow) visibleCount++;
            });

            // Atualizar contador
            document.querySelector('.text-2xl.font-semibold.text-gray-900').textContent = visibleCount;
        });

        document.getElementById('clear_filters').addEventListener('click', function() {
            document.getElementById('project_filter').value = '';
            document.getElementById('block_filter').value = '';
            document.getElementById('min_area').value = '';
            document.getElementById('max_value').value = '';

            const rows = document.querySelectorAll('.lot-row');
            rows.forEach(row => {
                row.style.display = '';
            });

            // Restaurar contador original
            document.querySelector('.text-2xl.font-semibold.text-gray-900').textContent = {{ $lots->count() }};
        });

        // Exportar Excel (simulado)
        document.getElementById('export_excel').addEventListener('click', function() {
            alert('Funcionalidade de exportação para Excel será implementada em breve!');
        });
    </script>
    @endpush
</x-app-layout>


