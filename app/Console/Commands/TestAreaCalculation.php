<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\KmlProcessor;

class TestAreaCalculation extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:area-calculation';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Testa o cálculo de área dos polígonos KML';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Testando cálculo de área...');

        $processor = new KmlProcessor();

        // Teste 1: Quadrado de 100m x 100m (0.001 grau ≈ 111m)
        $coordinates1 = [
            ['lat' => -23.5505, 'lng' => -46.6333],
            ['lat' => -23.5505, 'lng' => -46.6323],
            ['lat' => -23.5495, 'lng' => -46.6323],
            ['lat' => -23.5495, 'lng' => -46.6333],
        ];

        $area1 = $processor->calculatePolygonArea($coordinates1);
        $area1Spherical = $processor->calculateSphericalPolygonArea($coordinates1);

        $this->info("Teste 1 - Quadrado 100m x 100m:");
        $this->line("  Área esperada: ~10,000 m²");
        $this->line("  Área Shoelace: {$area1} m²");
        $this->line("  Área Esférica: {$area1Spherical} m²");
        $this->line("  Diferença Shoelace: " . round((($area1 - 10000) / 10000) * 100, 2) . "%");
        $this->line("  Diferença Esférica: " . round((($area1Spherical - 10000) / 10000) * 100, 2) . "%");
        $this->line("");

        // Teste 2: Quadrado de 50m x 50m
        $coordinates2 = [
            ['lat' => -23.5505, 'lng' => -46.6333],
            ['lat' => -23.5505, 'lng' => -46.6328],
            ['lat' => -23.5500, 'lng' => -46.6328],
            ['lat' => -23.5500, 'lng' => -46.6333],
        ];

        $area2 = $processor->calculatePolygonArea($coordinates2);
        $area2Spherical = $processor->calculateSphericalPolygonArea($coordinates2);

        $this->info("Teste 2 - Quadrado 50m x 50m:");
        $this->line("  Área esperada: ~2,500 m²");
        $this->line("  Área Shoelace: {$area2} m²");
        $this->line("  Área Esférica: {$area2Spherical} m²");
        $this->line("  Diferença Shoelace: " . round((($area2 - 2500) / 2500) * 100, 2) . "%");
        $this->line("  Diferença Esférica: " . round((($area2Spherical - 2500) / 2500) * 100, 2) . "%");
        $this->line("");

        // Teste 3: Retângulo 200m x 100m
        $coordinates3 = [
            ['lat' => -23.5505, 'lng' => -46.6333],
            ['lat' => -23.5505, 'lng' => -46.6313],
            ['lat' => -23.5495, 'lng' => -46.6313],
            ['lat' => -23.5495, 'lng' => -46.6333],
        ];

        $area3 = $processor->calculatePolygonArea($coordinates3);
        $area3Spherical = $processor->calculateSphericalPolygonArea($coordinates3);

        $this->info("Teste 3 - Retângulo 200m x 100m:");
        $this->line("  Área esperada: ~20,000 m²");
        $this->line("  Área Shoelace: {$area3} m²");
        $this->line("  Área Esférica: {$area3Spherical} m²");
        $this->line("  Diferença Shoelace: " . round((($area3 - 20000) / 20000) * 100, 2) . "%");
        $this->line("  Diferença Esférica: " . round((($area3Spherical - 20000) / 20000) * 100, 2) . "%");
        $this->line("");

        $this->info('Teste concluído!');
    }
}
