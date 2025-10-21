<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\KmlProcessor;

class TestPolygon41 extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:polygon-41';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Testa o cálculo de área do Polígono 41';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Testando cálculo de área do Polígono 41...');

        $processor = new KmlProcessor();

        // Coordenadas do Polígono 41 (deveria ter 200 m²)
        $coordinates = [
            ['lat' => -20.7076284188889, 'lng' => -44.8379480558333],
            ['lat' => -20.7077060744445, 'lng' => -44.8381214866667],
            ['lat' => -20.7077876661111, 'lng' => -44.8380802205556],
            ['lat' => -20.7077100105555, 'lng' => -44.8379067897222],
        ];

        $areaShoelace = $processor->calculatePolygonArea($coordinates);
        $areaSpherical = $processor->calculateSphericalPolygonArea($coordinates);
        $areaComplex = $processor->calculateComplexPolygonArea($coordinates);

        $this->info("Teste - Polígono 41:");
        $this->line("  Área esperada: 200 m²");
        $this->line("  Área Shoelace: {$areaShoelace} m²");
        $this->line("  Área Esférica: {$areaSpherical} m²");
        $this->line("  Área Complexa: {$areaComplex} m²");
        $this->line("  Diferença Shoelace: " . round((($areaShoelace - 200) / 200) * 100, 2) . "%");
        $this->line("  Diferença Esférica: " . round((($areaSpherical - 200) / 200) * 100, 2) . "%");
        $this->line("  Diferença Complexa: " . round((($areaComplex - 200) / 200) * 100, 2) . "%");
        $this->line("");

        // Calcular fator de correção necessário
        $this->info("Fatores de correção necessários:");
        $this->line("  Para Shoelace: " . round(200 / $areaShoelace, 6));
        $this->line("  Para Esférica: " . round(200 / $areaSpherical, 6));
        $this->line("  Para Complexa: " . round(200 / $areaComplex, 6));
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

        $this->info("Dimensões aproximadas do Polígono 41:");
        $this->line("  Diferença de latitude: " . round($latDiff * 111320, 2) . " metros");
        $this->line("  Diferença de longitude: " . round($lngMeters, 2) . " metros");
        $this->line("  Área aproximada (retângulo): " . round($latMeters * $lngMeters, 2) . " m²");

        $this->info('Teste concluído!');
    }
}


