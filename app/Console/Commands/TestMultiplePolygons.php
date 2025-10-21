<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\KmlProcessor;

class TestMultiplePolygons extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:multiple-polygons';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Testa o cálculo de área de múltiplos polígonos';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Testando cálculo de área de múltiplos polígonos...');

        $processor = new KmlProcessor();

        // Testar vários polígonos do arquivo KML
        $testPolygons = [
            [
                'name' => 'Polígono 4',
                'expected' => 200, // Assumindo que todos deveriam ter ~200 m²
                'coordinates' => [
                    ['lat' => -20.7071408522222, 'lng' => -44.8373488363889],
                    ['lat' => -20.7070612413889, 'lng' => -44.8373664197223],
                    ['lat' => -20.7070567263889, 'lng' => -44.8373746361111],
                    ['lat' => -20.7071502758333, 'lng' => -44.8374329738889],
                ]
            ],
            [
                'name' => 'Polígono 5',
                'expected' => 200,
                'coordinates' => [
                    ['lat' => -20.7069587577778, 'lng' => -44.8388679988889],
                    ['lat' => -20.7069627455555, 'lng' => -44.8388746886111],
                    ['lat' => -20.7069684577778, 'lng' => -44.8388856016667],
                    ['lat' => -20.7069734397222, 'lng' => -44.8388969113889],
                ]
            ],
            [
                'name' => 'Polígono 41',
                'expected' => 200,
                'coordinates' => [
                    ['lat' => -20.7076284188889, 'lng' => -44.8379480558333],
                    ['lat' => -20.7077060744445, 'lng' => -44.8381214866667],
                    ['lat' => -20.7077876661111, 'lng' => -44.8380802205556],
                    ['lat' => -20.7077100105555, 'lng' => -44.8379067897222],
                ]
            ]
        ];

        $totalError = 0;
        $polygonCount = 0;

        foreach ($testPolygons as $polygon) {
            $area = $processor->calculatePolygonArea($polygon['coordinates']);
            $error = abs(($area - $polygon['expected']) / $polygon['expected']) * 100;

            $this->line("{$polygon['name']}:");
            $this->line("  Área esperada: {$polygon['expected']} m²");
            $this->line("  Área calculada: {$area} m²");
            $this->line("  Erro: " . round($error, 2) . "%");
            $this->line("");

            $totalError += $error;
            $polygonCount++;
        }

        $averageError = $totalError / $polygonCount;
        $this->info("Erro médio: " . round($averageError, 2) . "%");

        if ($averageError < 15) {
            $this->info("✅ Cálculo de área está com boa precisão!");
        } else {
            $this->warn("⚠️ Cálculo de área precisa de ajustes.");
        }

        $this->info('Teste concluído!');
    }
}
