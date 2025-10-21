<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\KmlProcessor;

class TestUserKml extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:user-kml';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Testa o cálculo de área do KML do usuário';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Testando cálculo de área do KML do usuário...');

        $processor = new KmlProcessor();

        // Coordenadas do Polígono 4 (que deveria ter 200 m²)
        $coordinates = [
            ['lat' => -20.7071408522222, 'lng' => -44.8373488363889],
            ['lat' => -20.7070612413889, 'lng' => -44.8373664197223],
            ['lat' => -20.7070567263889, 'lng' => -44.8373746361111],
            ['lat' => -20.7071502758333, 'lng' => -44.8374329738889],
            ['lat' => -20.7071793919445, 'lng' => -44.8373795583334],
            ['lat' => -20.7072506238889, 'lng' => -44.8373638255556],
            ['lat' => -20.7073019547222, 'lng' => -44.8373846022222],
            ['lat' => -20.7073558761111, 'lng' => -44.8374064272222],
            ['lat' => -20.7073827075, 'lng' => -44.8374663497222],
            ['lat' => -20.7073991891666, 'lng' => -44.8374361127778],
            ['lat' => -20.7073523672222, 'lng' => -44.837331545],
            ['lat' => -20.7074434305555, 'lng' => -44.8373114322222],
            ['lat' => -20.7075344938889, 'lng' => -44.8372913191667],
            ['lat' => -20.7076255569444, 'lng' => -44.8372712061111],
            ['lat' => -20.7077166202777, 'lng' => -44.8372510930556],
            ['lat' => -20.7078076836111, 'lng' => -44.83723098],
            ['lat' => -20.7078987469445, 'lng' => -44.8372108669445],
            ['lat' => -20.7079898102778, 'lng' => -44.8371907538889],
            ['lat' => -20.70808315, 'lng' => -44.8371701380556],
            ['lat' => -20.7081901494444, 'lng' => -44.837146505],
            ['lat' => -20.7083221911111, 'lng' => -44.8371173408333],
            ['lat' => -20.7083731188889, 'lng' => -44.8372310786111],
            ['lat' => -20.7083975963889, 'lng' => -44.8372186986111],
            ['lat' => -20.7083372508333, 'lng' => -44.8370839280556],
        ];

        $areaShoelace = $processor->calculatePolygonArea($coordinates);
        $areaSpherical = $processor->calculateSphericalPolygonArea($coordinates);
        $areaComplex = $processor->calculateComplexPolygonArea($coordinates);

        $this->info("Teste - Polígono 4 do KML do usuário:");
        $this->line("  Área esperada: 200 m²");
        $this->line("  Área Shoelace: {$areaShoelace} m²");
        $this->line("  Área Esférica: {$areaSpherical} m²");
        $this->line("  Área Complexa: {$areaComplex} m²");
        $this->line("  Diferença Shoelace: " . round((($areaShoelace - 200) / 200) * 100, 2) . "%");
        $this->line("  Diferença Esférica: " . round((($areaSpherical - 200) / 200) * 100, 2) . "%");
        $this->line("  Diferença Complexa: " . round((($areaComplex - 200) / 200) * 100, 2) . "%");
        $this->line("");

        // Calcular dimensões aproximadas
        $minLat = min(array_column($coordinates, 'lat'));
        $maxLat = max(array_column($coordinates, 'lat'));
        $minLng = min(array_column($coordinates, 'lng'));
        $maxLng = max(array_column($coordinates, 'lng'));

        $latDiff = $maxLat - $minLat;
        $lngDiff = $maxLng - $minLng;

        // Converter para metros (aproximado)
        $latMeters = $latDiff * 111320; // 1 grau de latitude ≈ 111,320 metros
        $lngMeters = $lngDiff * 111320 * cos(deg2rad(($minLat + $maxLat) / 2));

        $this->info("Dimensões aproximadas:");
        $this->line("  Diferença de latitude: " . round($latDiff * 111320, 2) . " metros");
        $this->line("  Diferença de longitude: " . round($lngMeters, 2) . " metros");
        $this->line("  Área aproximada (retângulo): " . round($latMeters * $lngMeters, 2) . " m²");

        $this->info('Teste concluído!');
    }
}
