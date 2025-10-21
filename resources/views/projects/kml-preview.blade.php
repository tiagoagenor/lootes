<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Preview KML - {{ $project->name }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('projects.map', $project) }}" class="btn-secondary">
                    {{ __('Voltar ao Mapa') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Informações do Preview -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">Preview dos Lotes do KML</h3>
                        <div class="flex space-x-2">
                            <form method="POST" action="{{ route('projects.confirm-kml', $project) }}" class="inline">
                                @csrf
                                <button type="submit" class="btn-primary">
                                    {{ __('Confirmar e Salvar') }}
                                </button>
                            </form>
                            <a href="{{ route('projects.map', $project) }}" class="btn-secondary">
                                {{ __('Cancelar') }}
                            </a>
                        </div>
                    </div>

                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-blue-600 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                            </svg>
                            <p class="text-blue-800 font-medium">{{ $previewData['message'] }}</p>
                        </div>
                        <p class="text-blue-700 text-sm mt-1">
                            Revise os dados abaixo antes de confirmar. Após a confirmação, os lotes serão criados no banco de dados.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Mapa Preview -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">Visualização no Mapa</h3>
                        <div class="flex items-center space-x-4">
                            <div class="flex items-center space-x-3">
                                <div class="flex items-center">
                                    <span class="w-4 h-4 rounded-full bg-[#1e3a5f] mr-2"></span>
                                    <span class="text-sm text-gray-600">Lotes do KML</span>
                                </div>
                                <div class="flex items-center">
                                    <span class="w-4 h-4 rounded-full bg-red-600 mr-2"></span>
                                    <span class="text-sm text-gray-600">Polígono 41 (referência)</span>
                                </div>
                            </div>
                            <div class="text-sm text-gray-500">
                                Zoom: <span id="zoom-level">-</span>
                            </div>
                        </div>
                    </div>
                    <div id="preview-map" style="height: 500px; width: 100%;" class="rounded-lg border border-gray-200"></div>
                    <div class="mt-2 text-xs text-gray-500">
                        💡 Dica: Use o scroll do mouse para dar zoom e clique nos lotes para ver detalhes
                    </div>
                </div>
            </div>

            <!-- Lista de Lotes -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Lotes Encontrados</h3>

                    @if(count($previewData['lots_data']) > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lote</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quadra</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Área (m²)</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Valor</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Parcelas</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Descrição</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($previewData['lots_data'] as $index => $lotData)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900">
                                                    {{ $lotData['name'] ?? 'Lote ' . ($index + 1) }}
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                {{ $lotData['block'] ?? 'A' }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                {{ number_format($lotData['area'] ?? 0, 2) }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                R$ {{ number_format($lotData['valor'] ?? ($lotData['area'] * 200), 2, ',', '.') }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                {{ $lotData['parcelas'] ?? 60 }}
                                            </td>
                                            <td class="px-6 py-4 text-sm text-gray-900">
                                                {{ $lotData['description'] ?? '-' }}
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
                            <p class="mt-1 text-sm text-gray-500">O arquivo KML não contém lotes válidos.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        // Inicializar o mapa de preview
        const previewMap = L.map('preview-map');

        // Adicionar camada de tiles
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(previewMap);

        // Atualizar nível de zoom em tempo real
        previewMap.on('zoomend', function() {
            document.getElementById('zoom-level').textContent = previewMap.getZoom();
        });

        // Dados dos lotes do preview
        const lotsData = @json($previewData['lots_data']);
        const bounds = @json($previewData['bounds']);

        // Debug: mostrar dados no console
        console.log('Lots Data:', lotsData);
        console.log('Bounds:', bounds);

        // Adicionar polígonos dos lotes
        const lotPolygons = [];
        lotsData.forEach((lotData, index) => {
            if (lotData.coordinates && lotData.coordinates.length > 0) {
                const coordinates = lotData.coordinates.map(coord => [coord.lat, coord.lng]);
                console.log(`Lote ${index + 1} coordenadas:`, coordinates);

                // Destacar o Polígono 41 com cor diferente
                const isPolygon41 = lotData.name && lotData.name.includes('Poligono 41');
                const polygonStyle = isPolygon41 ? {
                    color: '#dc2626',      // Vermelho para destacar
                    fillColor: '#dc2626',
                    fillOpacity: 0.7,
                    weight: 4,
                    opacity: 0.9
                } : {
                    color: '#1e3a5f',      // Azul padrão
                    fillColor: '#1e3a5f',
                    fillOpacity: 0.6,
                    weight: 3,
                    opacity: 0.8
                };

                const polygon = L.polygon(coordinates, polygonStyle).addTo(previewMap);

                // Adicionar popup com informações do lote
                polygon.bindPopup(`
                    <div class="p-2">
                        <h4 class="font-semibold text-lg">${lotData.name || 'Lote ' + (index + 1)}</h4>
                        <p class="text-sm text-gray-600">Quadra ${lotData.block || 'A'}</p>
                        <p class="text-sm"><strong>Área:</strong> ${(lotData.area || 0).toLocaleString('pt-BR', {minimumFractionDigits: 2})} m²</p>
                        <p class="text-sm"><strong>Valor:</strong> R$ ${(lotData.valor || (lotData.area * 200)).toLocaleString('pt-BR', {minimumFractionDigits: 2})}</p>
                        <p class="text-sm"><strong>Parcelas:</strong> ${lotData.parcelas || 60}</p>
                        ${lotData.description ? `<p class="text-sm"><strong>Descrição:</strong> ${lotData.description}</p>` : ''}
                        <p class="text-xs text-gray-500 mt-2">
                            <strong>Coordenadas:</strong><br>
                            Lat: ${coordinates[0][0].toFixed(6)}<br>
                            Lng: ${coordinates[0][1].toFixed(6)}
                        </p>
                    </div>
                `);

                lotPolygons.push(polygon);
            }
        });

        // Centralizar o mapa nos lotes com zoom adequado
        console.log('Total de polígonos criados:', lotPolygons.length);

        if (lotPolygons.length > 0) {
            // Procurar pelo Polígono 41 para centralizar nele
            let polygon41 = null;
            let polygon41Index = -1;

            lotsData.forEach((lotData, index) => {
                if (lotData.name && lotData.name.includes('Poligono 41')) {
                    polygon41Index = index;
                    console.log('Encontrado Polígono 41 no índice:', index);
                }
            });

            if (polygon41Index >= 0 && lotPolygons[polygon41Index]) {
                // Centralizar no Polígono 41
                polygon41 = lotPolygons[polygon41Index];
                const polygon41Bounds = polygon41.getBounds();
                console.log('Centralizando no Polígono 41:', polygon41Bounds);

                previewMap.fitBounds(polygon41Bounds.pad(0.1));

                // Forçar zoom adequado
                setTimeout(() => {
                    previewMap.setZoom(19); // Zoom bem próximo para ver o polígono
                    document.getElementById('zoom-level').textContent = previewMap.getZoom();
                }, 500);

            } else {
                // Fallback: centralizar usando todos os polígonos
                const group = new L.featureGroup(lotPolygons);
                const groupBounds = group.getBounds();
                console.log('Bounds dos polígonos:', groupBounds);

                previewMap.fitBounds(groupBounds.pad(0.05));

                setTimeout(() => {
                    if (previewMap.getZoom() < 18) {
                        previewMap.setZoom(18);
                    }
                    document.getElementById('zoom-level').textContent = previewMap.getZoom();
                }, 500);
            }

        } else if (bounds && bounds.centerLat && bounds.centerLng) {
            // Se não há polígonos mas há bounds calculados, centralizar usando os bounds
            console.log('Centralizando usando bounds calculados:', bounds.centerLat, bounds.centerLng);
            previewMap.setView([bounds.centerLat, bounds.centerLng], 18);
            document.getElementById('zoom-level').textContent = 18;
        } else {
            // Fallback para coordenadas do Polígono 41 (coordenadas conhecidas)
            console.log('Usando coordenadas do Polígono 41 como fallback');
            previewMap.setView([-20.707692117778, -44.838000921722], 19);
            document.getElementById('zoom-level').textContent = 19;
        }
    </script>
    @endpush
</x-app-layout>
