<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Mapa - {{ $project->name }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('projects.show', $project) }}" class="btn-secondary">
                    {{ __('Voltar ao Projeto') }}
                </a>
                <a href="{{ route('projects.index') }}" class="btn-primary">
                    {{ __('Todos os Projetos') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Informações do Projeto -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">Informações do Projeto</h3>
                            <div class="space-y-2">
                                <p><span class="font-medium">Nome:</span> {{ $project->name }}</p>
                                <p><span class="font-medium">Endereço:</span> {{ $project->address }}</p>
                                @if($project->description)
                                    <p><span class="font-medium">Descrição:</span> {{ $project->description }}</p>
                                @endif
                            </div>
                        </div>

                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">Estatísticas</h3>
                            <div class="space-y-2">
                                <p><span class="font-medium">Total de Lotes:</span> {{ $project->lots->count() }}</p>
                                <p><span class="font-medium">Disponíveis:</span>
                                    <span class="text-[#10b981] font-medium">{{ $project->lots->where('status', 'available')->count() }}</span>
                                </p>
                                <p><span class="font-medium">Reservados:</span>
                                    <span class="text-[#f59e0b] font-medium">{{ $project->lots->where('status', 'reserved')->count() }}</span>
                                </p>
                                <p><span class="font-medium">Vendidos:</span>
                                    <span class="text-[#64748b] font-medium">{{ $project->lots->where('status', 'sold')->count() }}</span>
                                </p>
                            </div>
                        </div>

                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">Legenda</h3>
                            <div class="space-y-2">
                                <div class="flex items-center">
                                    <div class="w-4 h-4 bg-[#10b981] rounded mr-2"></div>
                                    <span class="text-sm">Disponível</span>
                                </div>
                                <div class="flex items-center">
                                    <div class="w-4 h-4 bg-[#f59e0b] rounded mr-2"></div>
                                    <span class="text-sm">Reservado</span>
                                </div>
                                <div class="flex items-center">
                                    <div class="w-4 h-4 bg-[#64748b] rounded mr-2"></div>
                                    <span class="text-sm">Vendido</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mapa -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="mb-4">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Mapa Interativo</h3>
                        <p class="text-gray-600">Visualize os lotes do projeto no mapa. Clique nos lotes para ver mais informações.</p>
                    </div>

                    <div id="map" style="height: 600px; width: 100%;" class="rounded-lg border border-gray-200"></div>
                </div>
            </div>

            <!-- Upload de KML -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mt-6">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Upload de Arquivo KML</h3>
                    <form method="POST" action="{{ route('projects.upload-kml', $project) }}" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <div>
                            <label for="kml_file" class="block text-sm font-medium text-gray-700 mb-2">
                                Selecione um arquivo KML
                            </label>
                            <input type="file" id="kml_file" name="kml_file" accept=".kml"
                                   class="form-input block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none">
                            <p class="text-sm text-gray-500 mt-1">Formatos aceitos: .kml (máximo 10MB)</p>
                        </div>
                        <button type="submit" class="btn-primary">
                            {{ __('Upload KML') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        // Inicializar o mapa
        const map = L.map('map').setView([{{ $project->latitude ?? -23.5505 }}, {{ $project->longitude ?? -46.6333 }}], 15);

        // Adicionar camada de tiles
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        // Dados dos lotes
        const lots = @json($project->lots);

        // Adicionar marcadores para cada lote
        lots.forEach(lot => {
            if (lot.polygon_coordinates && lot.polygon_coordinates.length > 0) {
                // Se tem coordenadas de polígono, criar um polígono
                const coordinates = lot.polygon_coordinates.map(coord => [coord.lat, coord.lng]);
                const polygon = L.polygon(coordinates, {
                    color: lot.status === 'available' ? '#10b981' :
                           lot.status === 'reserved' ? '#f59e0b' : '#64748b',
                    fillColor: lot.status === 'available' ? '#10b981' :
                              lot.status === 'reserved' ? '#f59e0b' : '#64748b',
                    fillOpacity: 0.7,
                    weight: 2
                }).addTo(map);

                // Adicionar popup com informações do lote
                polygon.bindPopup(`
                    <div class="p-2">
                        <h4 class="font-semibold text-lg">Lote ${lot.number}</h4>
                        <p class="text-sm text-gray-600">Quadra ${lot.block}</p>
                        <p class="text-sm"><strong>Status:</strong>
                            <span class="px-2 py-1 rounded text-xs text-white"
                                  style="background-color: ${lot.status === 'available' ? '#10b981' :
                                         lot.status === 'reserved' ? '#f59e0b' : '#64748b'}">
                                ${lot.status === 'available' ? 'Disponível' :
                                  lot.status === 'reserved' ? 'Reservado' : 'Vendido'}
                            </span>
                        </p>
                        <p class="text-sm"><strong>Área:</strong> ${lot.area} m²</p>
                        <p class="text-sm"><strong>Valor:</strong> R$ ${lot.total_value.toLocaleString('pt-BR', {minimumFractionDigits: 2})}</p>
                        <div class="mt-2">
                            <a href="/lots/${lot.id}" class="text-[#1e3a5f] hover:underline text-sm">Ver Detalhes</a>
                        </div>
                    </div>
                `);
            } else {
                // Se não tem coordenadas de polígono, criar um marcador simples
                const marker = L.marker([{{ $project->latitude ?? -23.5505 }}, {{ $project->longitude ?? -46.6333 }}], {
                    icon: L.divIcon({
                        className: 'custom-div-icon',
                        html: `<div style="background-color: ${lot.status === 'available' ? '#10b981' :
                                                      lot.status === 'reserved' ? '#f59e0b' : '#64748b'};
                                width: 20px; height: 20px; border-radius: 50%;
                                border: 2px solid white; box-shadow: 0 2px 4px rgba(0,0,0,0.3);"></div>`,
                        iconSize: [20, 20],
                        iconAnchor: [10, 10]
                    })
                }).addTo(map);

                // Adicionar popup com informações do lote
                marker.bindPopup(`
                    <div class="p-2">
                        <h4 class="font-semibold text-lg">Lote ${lot.number}</h4>
                        <p class="text-sm text-gray-600">Quadra ${lot.block}</p>
                        <p class="text-sm"><strong>Status:</strong>
                            <span class="px-2 py-1 rounded text-xs text-white"
                                  style="background-color: ${lot.status === 'available' ? '#10b981' :
                                         lot.status === 'reserved' ? '#f59e0b' : '#64748b'}">
                                ${lot.status === 'available' ? 'Disponível' :
                                  lot.status === 'reserved' ? 'Reservado' : 'Vendido'}
                            </span>
                        </p>
                        <p class="text-sm"><strong>Área:</strong> ${lot.area} m²</p>
                        <p class="text-sm"><strong>Valor:</strong> R$ ${lot.total_value.toLocaleString('pt-BR', {minimumFractionDigits: 2})}</p>
                        <div class="mt-2">
                            <a href="/lots/${lot.id}" class="text-[#1e3a5f] hover:underline text-sm">Ver Detalhes</a>
                        </div>
                    </div>
                `);
            }
        });

        // Ajustar o zoom para mostrar todos os lotes
        if (lots.length > 0) {
            const group = new L.featureGroup();
            lots.forEach(lot => {
                if (lot.polygon_coordinates && lot.polygon_coordinates.length > 0) {
                    const coordinates = lot.polygon_coordinates.map(coord => [coord.lat, coord.lng]);
                    const polygon = L.polygon(coordinates);
                    group.addLayer(polygon);
                }
            });
            if (group.getLayers().length > 0) {
                map.fitBounds(group.getBounds().pad(0.1));
            }
        }
    </script>
    @endpush
</x-app-layout>
