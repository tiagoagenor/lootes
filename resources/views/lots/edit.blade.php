<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Editar Lote') }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('lots.show', $lot) }}"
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
                    <form method="POST" action="{{ route('lots.update', $lot) }}">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Informações Básicas -->
                            <div class="space-y-4">
                                <h3 class="text-lg font-semibold text-gray-900">Informações Básicas</h3>

                                <!-- Projeto -->
                                <div>
                                    <x-input-label for="project_id" :value="__('Projeto')" />
                                    <select id="project_id" name="project_id"
                                            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                        @foreach($projects as $project)
                                            <option value="{{ $project->id }}"
                                                    {{ $lot->project_id == $project->id ? 'selected' : '' }}>
                                                {{ $project->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <x-input-error :messages="$errors->get('project_id')" class="mt-2" />
                                </div>

                                <!-- Número do Lote -->
                                <div>
                                    <x-input-label for="number" :value="__('Número do Lote')" />
                                    <x-text-input id="number" name="number" type="text"
                                                 class="mt-1 block w-full"
                                                 value="{{ old('number', $lot->number) }}"
                                                 required autofocus />
                                    <x-input-error :messages="$errors->get('number')" class="mt-2" />
                                </div>

                                <!-- Quadra -->
                                <div>
                                    <x-input-label for="block" :value="__('Quadra')" />
                                    <x-text-input id="block" name="block" type="text"
                                                 class="mt-1 block w-full"
                                                 value="{{ old('block', $lot->block) }}"
                                                 required />
                                    <x-input-error :messages="$errors->get('block')" class="mt-2" />
                                </div>

                                <!-- Status -->
                                <div>
                                    <x-input-label for="status" :value="__('Status')" />
                                    <select id="status" name="status"
                                            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                        <option value="available" {{ $lot->status == 'available' ? 'selected' : '' }}>
                                            Disponível
                                        </option>
                                        <option value="reserved" {{ $lot->status == 'reserved' ? 'selected' : '' }}>
                                            Reservado
                                        </option>
                                        <option value="sold" {{ $lot->status == 'sold' ? 'selected' : '' }}>
                                            Vendido
                                        </option>
                                    </select>
                                    <x-input-error :messages="$errors->get('status')" class="mt-2" />
                                </div>
                            </div>

                            <!-- Informações Financeiras -->
                            <div class="space-y-4">
                                <h3 class="text-lg font-semibold text-gray-900">Informações Financeiras</h3>

                                <!-- Valor Total -->
                                <div>
                                    <x-input-label for="total_value" :value="__('Valor Total (R$)')" />
                                    <x-text-input id="total_value" name="total_value" type="number"
                                                 step="0.01" min="0"
                                                 class="mt-1 block w-full"
                                                 value="{{ old('total_value', $lot->total_value) }}"
                                                 required />
                                    <x-input-error :messages="$errors->get('total_value')" class="mt-2" />
                                </div>

                                <!-- Área -->
                                <div>
                                    <x-input-label for="area" :value="__('Área (m²)')" />
                                    <x-text-input id="area" name="area" type="number"
                                                 step="0.01" min="0"
                                                 class="mt-1 block w-full"
                                                 value="{{ old('area', $lot->area) }}"
                                                 required />
                                    <x-input-error :messages="$errors->get('area')" class="mt-2" />
                                </div>

                                <!-- Área Manual -->
                                <div>
                                    <x-input-label for="manual_area" :value="__('Área Manual (m²) - Opcional')" />
                                    <x-text-input id="manual_area" name="manual_area" type="number"
                                                 step="0.01" min="0"
                                                 class="mt-1 block w-full"
                                                 value="{{ old('manual_area', $lot->manual_area) }}" />
                                    <p class="mt-1 text-sm text-gray-500">
                                        Se preenchida, esta área será usada no lugar da área calculada.
                                    </p>
                                    <x-input-error :messages="$errors->get('manual_area')" class="mt-2" />
                                </div>

                                <!-- Número de Parcelas -->
                                <div>
                                    <x-input-label for="installments_count" :value="__('Número de Parcelas')" />
                                    <x-text-input id="installments_count" name="installments_count" type="number"
                                                 min="1"
                                                 class="mt-1 block w-full"
                                                 value="{{ old('installments_count', $lot->installments_count) }}"
                                                 required />
                                    <x-input-error :messages="$errors->get('installments_count')" class="mt-2" />
                                </div>

                                <!-- Entrada -->
                                <div>
                                    <x-input-label for="down_payment" :value="__('Entrada (R$)')" />
                                    <x-text-input id="down_payment" name="down_payment" type="number"
                                                 step="0.01" min="0"
                                                 class="mt-1 block w-full"
                                                 value="{{ old('down_payment', $lot->down_payment) }}"
                                                 required />
                                    <x-input-error :messages="$errors->get('down_payment')" class="mt-2" />
                                </div>

                                <!-- Índice de Ajuste -->
                                <div>
                                    <x-input-label for="adjustment_index" :value="__('Índice de Ajuste (%)')" />
                                    <x-text-input id="adjustment_index" name="adjustment_index" type="number"
                                                 step="0.01" min="0"
                                                 class="mt-1 block w-full"
                                                 value="{{ old('adjustment_index', $lot->adjustment_index) }}"
                                                 required />
                                    <x-input-error :messages="$errors->get('adjustment_index')" class="mt-2" />
                                </div>

                                <!-- Taxa de Juros Anual -->
                                <div>
                                    <x-input-label for="annual_interest_rate" :value="__('Taxa de Juros Anual (%)')" />
                                    <x-text-input id="annual_interest_rate" name="annual_interest_rate" type="number"
                                                 step="0.01" min="0"
                                                 class="mt-1 block w-full"
                                                 value="{{ old('annual_interest_rate', $lot->annual_interest_rate) }}"
                                                 required />
                                    <x-input-error :messages="$errors->get('annual_interest_rate')" class="mt-2" />
                                </div>
                            </div>
                        </div>

                        <!-- Mapa do Lote -->
                        <div class="mt-8">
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
                                💡 Dica: As coordenadas do polígono são definidas automaticamente quando você faz upload de um arquivo KML.
                            </div>
                            <!-- Campo oculto para as coordenadas -->
                            <input type="hidden" id="polygon_coordinates" name="polygon_coordinates"
                                   value="{{ old('polygon_coordinates', $lot->polygon_coordinates ? json_encode($lot->polygon_coordinates) : '') }}">
                        </div>

                        <!-- Botões de Ação -->
                        <div class="flex items-center justify-end mt-8 space-x-4">
                            <a href="{{ route('lots.show', $lot) }}"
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

    @push('styles')
    <style>
        .lot-number-label {
            background: transparent;
            border: none;
            padding: 0;
            font-weight: bold;
            font-size: 10px;
            text-align: center;
            color: #1e3a5f;
            text-shadow: 1px 1px 2px rgba(255, 255, 255, 0.8);
            min-width: 15px;
            display: inline-block;
        }

        .lot-number-label.current-lot {
            color: #dc2626;
            text-shadow: 1px 1px 2px rgba(255, 255, 255, 0.9);
            font-weight: bold;
        }

        .lot-label {
            background: transparent !important;
            border: none !important;
        }
    </style>
    @endpush

    @push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        // Inicializar o mapa
        const lotMap = L.map('lot-map');

        // Adicionar camada de tiles
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(lotMap);

        // Dados do lote atual
        const currentLot = @json($lot);

        // Carregar todos os lotes do projeto
        fetch(`/api/projects/${currentLot.project_id}/lots`)
            .then(response => response.json())
            .then(allLots => {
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

                        // Calcular centro do polígono para o label
                        const bounds = polygon.getBounds();
                        const center = bounds.getCenter();

                        // Criar label com número do lote
                        const label = L.marker(center, {
                            icon: L.divIcon({
                                className: 'lot-label',
                                html: `<div class="lot-number-label ${isCurrentLot ? 'current-lot' : ''}">${lot.number}</div>`,
                                iconSize: [25, 15],
                                iconAnchor: [12, 7]
                            })
                        }).addTo(lotMap);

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

                        // Adicionar popup também no label
                        label.bindPopup(`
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
            })
            .catch(error => {
                console.error('Erro ao carregar lotes:', error);
                // Fallback: centralizar no projeto
                lotMap.setView([{{ $lot->project->latitude ?? -23.5505 }}, {{ $lot->project->longitude ?? -46.6333 }}], 15);
            });

        // Formatação automática de valores monetários
        document.getElementById('total_value').addEventListener('blur', function() {
            const value = parseFloat(this.value);
            if (!isNaN(value)) {
                this.value = value.toFixed(2);
            }
        });

        document.getElementById('down_payment').addEventListener('blur', function() {
            const value = parseFloat(this.value);
            if (!isNaN(value)) {
                this.value = value.toFixed(2);
            }
        });

        // Formatação automática de valores percentuais
        document.getElementById('adjustment_index').addEventListener('blur', function() {
            const value = parseFloat(this.value);
            if (!isNaN(value)) {
                this.value = value.toFixed(2);
            }
        });

        document.getElementById('annual_interest_rate').addEventListener('blur', function() {
            const value = parseFloat(this.value);
            if (!isNaN(value)) {
                this.value = value.toFixed(2);
            }
        });

        // Formatação automática de área
        document.getElementById('area').addEventListener('blur', function() {
            const value = parseFloat(this.value);
            if (!isNaN(value)) {
                this.value = value.toFixed(2);
            }
        });

        document.getElementById('manual_area').addEventListener('blur', function() {
            const value = parseFloat(this.value);
            if (!isNaN(value)) {
                this.value = value.toFixed(2);
            }
        });
    </script>
    @endpush
</x-app-layout>
