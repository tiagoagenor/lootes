<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\KmlProcessor;
use App\Models\Project;

class TestKmlProcessing extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:kml-processing {file_path}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Testa o processamento de um arquivo KML específico';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $filePath = $this->argument('file_path');

        if (!file_exists($filePath)) {
            $this->error("Arquivo não encontrado: {$filePath}");
            return 1;
        }

        $this->info("Processando arquivo KML: {$filePath}");

        // Criar um projeto temporário para teste
        $project = new Project();
        $project->id = 999; // ID temporário
        $project->name = 'Teste KML';
        $project->latitude = -20.7; // Coordenadas aproximadas do arquivo do usuário
        $project->longitude = -44.8;

        $processor = new KmlProcessor();

        try {
            // Simular upload de arquivo
            $file = new \Illuminate\Http\UploadedFile(
                $filePath,
                basename($filePath),
                'application/vnd.google-earth.kml+xml',
                null,
                true
            );

            $result = $processor->processKmlFile($file, $project, false);

            $this->info("Resultado do processamento:");
            $this->line("Sucesso: " . ($result['success'] ? 'Sim' : 'Não'));
            $this->line("Mensagem: " . $result['message']);
            $this->line("Quantidade de lotes: " . count($result['lots_data']));

            if (isset($result['bounds'])) {
                $bounds = $result['bounds'];
                $this->info("Bounds calculados:");
                $this->line("  Min Lat: " . $bounds['minLat']);
                $this->line("  Max Lat: " . $bounds['maxLat']);
                $this->line("  Min Lng: " . $bounds['minLng']);
                $this->line("  Max Lng: " . $bounds['maxLng']);
                $this->line("  Center Lat: " . $bounds['centerLat']);
                $this->line("  Center Lng: " . $bounds['centerLng']);
            }

            // Mostrar detalhes dos primeiros 3 lotes
            $this->info("Detalhes dos primeiros lotes:");
            foreach (array_slice($result['lots_data'], 0, 3) as $index => $lotData) {
                $this->line("Lote " . ($index + 1) . ":");
                $this->line("  Nome: " . ($lotData['name'] ?? 'N/A'));
                $this->line("  Área: " . ($lotData['area'] ?? 'N/A') . " m²");
                $this->line("  Coordenadas: " . (isset($lotData['coordinates']) ? count($lotData['coordinates']) . ' pontos' : 'N/A'));

                if (isset($lotData['coordinates']) && count($lotData['coordinates']) > 0) {
                    $firstCoord = $lotData['coordinates'][0];
                    $this->line("  Primeira coordenada: Lat {$firstCoord['lat']}, Lng {$firstCoord['lng']}");
                }
            }

        } catch (\Exception $e) {
            $this->error("Erro ao processar KML: " . $e->getMessage());
            $this->line("Stack trace: " . $e->getTraceAsString());
            return 1;
        }

        return 0;
    }
}


