<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Detalhes do Lote') }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('lots.index') }}"
                   class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Voltar
                </a>
                @can('update', $lot)
                    <a href="{{ route('lots.edit', $lot) }}"
                       class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        Editar
                    </a>
                @endcan
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <!-- Informações Básicas -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Informações do Lote</h3>
                            <dl class="space-y-3">
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Número do Lote</dt>
                                    <dd class="text-lg font-semibold text-gray-900">{{ $lot->number }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Quadra</dt>
                                    <dd class="text-lg text-gray-900">{{ $lot->block }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Área</dt>
                                    <dd class="text-lg text-gray-900">{{ number_format($lot->effective_area, 2, ',', '.') }} m²</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Valor Total</dt>
                                    <dd class="text-lg font-semibold text-green-600">R$ {{ number_format($lot->total_value, 2, ',', '.') }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Parcelas</dt>
                                    <dd class="text-lg text-gray-900">{{ $lot->installments_count }}x</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Status</dt>
                                    <dd>
                                        @switch($lot->status)
                                            @case('available')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                    Disponível
                                                </span>
                                                @break
                                            @case('reserved')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                    Reservado
                                                </span>
                                                @break
                                            @case('sold')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                    Vendido
                                                </span>
                                                @break
                                            @default
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                    {{ $lot->status_label }}
                                                </span>
                                        @endswitch
                                    </dd>
                                </div>
                            </dl>
                        </div>

                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Informações do Projeto</h3>
                            <dl class="space-y-3">
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Projeto</dt>
                                    <dd class="text-lg text-gray-900">
                                        <a href="{{ route('projects.show', $lot->project) }}"
                                           class="text-blue-600 hover:text-blue-800">
                                            {{ $lot->project->name }}
                                        </a>
                                    </dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Localização</dt>
                                    <dd class="text-lg text-gray-900">{{ $lot->project->address }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Cidade</dt>
                                    <dd class="text-lg text-gray-900">{{ $lot->project->city }}/{{ $lot->project->state }}</dd>
                                </div>
                            </dl>
                        </div>
                    </div>

                    <!-- Informações Financeiras -->
                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Informações Financeiras</h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <dt class="text-sm font-medium text-gray-500">Entrada</dt>
                                <dd class="text-lg font-semibold text-gray-900">R$ {{ number_format($lot->down_payment, 2, ',', '.') }}</dd>
                            </div>
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <dt class="text-sm font-medium text-gray-500">Índice de Ajuste</dt>
                                <dd class="text-lg font-semibold text-gray-900">{{ $lot->adjustment_index }}%</dd>
                            </div>
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <dt class="text-sm font-medium text-gray-500">Taxa de Juros Anual</dt>
                                <dd class="text-lg font-semibold text-gray-900">{{ $lot->annual_interest_rate }}%</dd>
                            </div>
                        </div>
                    </div>

                    <!-- Mapa -->
                    <div class="mb-8">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-semibold text-gray-900">Localização no Mapa</h3>
                            <div class="flex items-center space-x-3 flex-wrap">
                                <div class="flex items-center">
                                    <span class="w-4 h-4 rounded-full bg-red-600 mr-2"></span>
                                    <span class="text-sm text-gray-600">Lote Atual ({{ $lot->number }})</span>
                                </div>
                                <div class="flex items-center">
                                    <span class="w-4 h-4 rounded-full bg-green-500 mr-2"></span>
                                    <span class="text-sm text-gray-600">Disponível</span>
                                </div>
                                <div class="flex items-center">
                                    <span class="w-4 h-4 rounded-full bg-yellow-500 mr-2"></span>
                                    <span class="text-sm text-gray-600">Reservado</span>
                                </div>
                                <div class="flex items-center">
                                    <span class="w-4 h-4 rounded-full bg-gray-500 mr-2"></span>
                                    <span class="text-sm text-gray-600">Vendido</span>
                                </div>
                            </div>
                        </div>
                        <div id="lot-map" style="height: 500px; width: 100%;" class="rounded-lg border border-gray-200"></div>
                        <div class="mt-2 text-xs text-gray-500">
                            💡 Dica: Clique nos lotes para ver detalhes. O lote atual está destacado em vermelho.
                        </div>
                    </div>

                    <!-- Vendas Relacionadas -->
                    @if($lot->sales->count() > 0)
                        <div class="mb-8">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Vendas Relacionadas</h3>
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                Cliente
                                            </th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                Corretor
                                            </th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                Data da Venda
                                            </th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                Valor
                                            </th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                Status
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @foreach($lot->sales as $sale)
                                            <tr>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                    {{ $sale->customer_name }}
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                    {{ $sale->broker->name }}
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                    {{ $sale->sale_date ? $sale->sale_date->format('d/m/Y') : 'N/A' }}
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-green-600">
                                                    R$ {{ number_format($sale->sale_value, 2, ',', '.') }}
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    @switch($sale->status)
                                                        @case('pending')
                                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                                Pendente
                                                            </span>
                                                            @break
                                                        @case('completed')
                                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                                Concluída
                                                            </span>
                                                            @break
                                                        @case('cancelled')
                                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                                Cancelada
                                                            </span>
                                                            @break
                                                        @default
                                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                                {{ $sale->status_label }}
                                                            </span>
                                                    @endswitch
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif

                    <!-- Informações de Criação -->
                    <div class="border-t pt-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Informações do Sistema</h3>
                        <dl class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-600">
                            <div>
                                <dt class="font-medium text-gray-500">Criado em:</dt>
                                <dd>{{ $lot->created_at->format('d/m/Y H:i') }}</dd>
                            </div>
                            <div>
                                <dt class="font-medium text-gray-500">Última atualização:</dt>
                                <dd>{{ $lot->updated_at->format('d/m/Y H:i') }}</dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        // Inicializar o mapa
        const lotMap = L.map('lot-map');

        // Adicionar camada de tiles
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(lotMap);

        // Dados dos lotes
        const currentLot = @json($lot);
        const allLots = @json($allLots);

        let allPolygons = [];
        let currentLotPolygon = null;

        // Adicionar todos os lotes ao mapa
        allLots.forEach(lot => {
            if (lot.polygon_coordinates && lot.polygon_coordinates.length > 0) {
                // Converter coordenadas para o formato do Leaflet
                const leafletCoordinates = lot.polygon_coordinates.map(coord => [coord.lat, coord.lng]);

                // Verificar se é o lote atual
                const isCurrentLot = lot.id === currentLot.id;

                // Definir estilo baseado no status e se é o lote atual
                let polygonStyle;
                if (isCurrentLot) {
                    // Lote atual em vermelho
                    polygonStyle = {
                        color: '#dc2626',
                        fillColor: '#dc2626',
                        fillOpacity: 0.8,
                        weight: 4,
                        opacity: 0.9
                    };
                } else {
                    // Outros lotes baseado no status
                    switch(lot.status) {
                        case 'available':
                            polygonStyle = {
                                color: '#10b981',
                                fillColor: '#10b981',
                                fillOpacity: 0.6,
                                weight: 2,
                                opacity: 0.8
                            };
                            break;
                        case 'reserved':
                            polygonStyle = {
                                color: '#f59e0b',
                                fillColor: '#f59e0b',
                                fillOpacity: 0.6,
                                weight: 2,
                                opacity: 0.8
                            };
                            break;
                        case 'sold':
                            polygonStyle = {
                                color: '#64748b',
                                fillColor: '#64748b',
                                fillOpacity: 0.6,
                                weight: 2,
                                opacity: 0.8
                            };
                            break;
                        default:
                            polygonStyle = {
                                color: '#1e3a5f',
                                fillColor: '#1e3a5f',
                                fillOpacity: 0.6,
                                weight: 2,
                                opacity: 0.8
                            };
                    }
                }

                // Criar polígono do lote
                const polygon = L.polygon(leafletCoordinates, polygonStyle).addTo(lotMap);

                // Adicionar popup com informações do lote
                const statusLabel = lot.status === 'available' ? 'Disponível' :
                                  lot.status === 'reserved' ? 'Reservado' :
                                  lot.status === 'sold' ? 'Vendido' : 'Indefinido';

                polygon.bindPopup(`
                    <div class="p-2">
                        <h4 class="font-semibold text-lg">${lot.number} ${isCurrentLot ? '<span class="text-red-600">(ATUAL)</span>' : ''}</h4>
                        <p class="text-sm text-gray-600">Quadra ${lot.block}</p>
                        <p class="text-sm"><strong>Área:</strong> ${parseFloat(lot.effective_area || lot.area).toLocaleString('pt-BR', {minimumFractionDigits: 2})} m²</p>
                        <p class="text-sm"><strong>Valor:</strong> R$ ${parseFloat(lot.total_value).toLocaleString('pt-BR', {minimumFractionDigits: 2})}</p>
                        <p class="text-sm"><strong>Status:</strong> ${statusLabel}</p>
                        ${!isCurrentLot ? `<p class="text-xs mt-2"><a href="/lots/${lot.id}" class="text-blue-600 hover:text-blue-800">Ver detalhes</a></p>` : ''}
                    </div>
                `);

                allPolygons.push(polygon);

                if (isCurrentLot) {
                    currentLotPolygon = polygon;
                }
            }
        });

        // Centralizar o mapa
        if (allPolygons.length > 0) {
            if (currentLotPolygon) {
                // Se há lote atual, centralizar nele
                lotMap.fitBounds(currentLotPolygon.getBounds().pad(0.2));
            } else {
                // Se não há lote atual, centralizar em todos os lotes
                const group = new L.featureGroup(allPolygons);
                lotMap.fitBounds(group.getBounds().pad(0.1));
            }
        } else {
            // Se não há polígonos, centralizar no projeto
            lotMap.setView([{{ $lot->project->latitude ?? -23.5505 }}, {{ $lot->project->longitude ?? -46.6333 }}], 15);
        }
    </script>
    @endpush
</x-app-layout>
