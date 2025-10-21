<?php

namespace Database\Seeders;

use App\Models\Lot;
use App\Models\Project;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LotSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $projects = Project::all();

        foreach ($projects as $project) {
            // Criar lotes para cada projeto
            $blocks = ['A', 'B', 'C', 'D'];
            $lotNumber = 1;

            foreach ($blocks as $block) {
                for ($i = 0; $i < 10; $i++) {
                    $status = ['available', 'reserved', 'sold'][rand(0, 2)];
                    $area = rand(300, 800);
                    $value = $area * rand(150, 300);

                    Lot::create([
                        'project_id' => $project->id,
                        'number' => str_pad($lotNumber, 3, '0', STR_PAD_LEFT),
                        'block' => $block,
                        'status' => $status,
                        'total_value' => $value,
                        'area' => $area,
                        'installments_count' => rand(12, 60),
                        'down_payment' => $value * 0.1,
                        'adjustment_index' => rand(5, 12),
                        'annual_interest_rate' => rand(8, 15),
                        'polygon_coordinates' => $this->generatePolygonCoordinates($lotNumber, $block),
                    ]);

                    $lotNumber++;
                }
            }
        }
    }

    private function generatePolygonCoordinates($lotNumber, $block)
    {
        // Gerar coordenadas simples para o polígono do lote
        $baseLat = -23.5505 + ($lotNumber * 0.0001);
        $baseLng = -46.6333 + ($lotNumber * 0.0001);

        return [
            [$baseLat, $baseLng],
            [$baseLat + 0.0001, $baseLng],
            [$baseLat + 0.0001, $baseLng + 0.0001],
            [$baseLat, $baseLng + 0.0001],
            [$baseLat, $baseLng]
        ];
    }
}
