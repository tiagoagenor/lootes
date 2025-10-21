<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Project;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $company = Company::first();

        if ($company) {
            // Projeto 1
            Project::create([
                'company_id' => $company->id,
                'name' => 'Residencial Jardim das Flores',
                'description' => 'Loteamento residencial com infraestrutura completa, próximo ao centro da cidade.',
                'address' => 'Rua das Palmeiras, 1000 - Jardim das Flores - São Paulo/SP',
                'latitude' => -23.5505,
                'longitude' => -46.6333,
                'is_active' => true,
            ]);

            // Projeto 2
            Project::create([
                'company_id' => $company->id,
                'name' => 'Condomínio Vista do Mar',
                'description' => 'Loteamento premium com vista para o mar, infraestrutura de primeira qualidade.',
                'address' => 'Av. Beira Mar, 500 - Praia Grande - Santos/SP',
                'latitude' => -23.9675,
                'longitude' => -46.3331,
                'is_active' => true,
            ]);

            // Projeto 3
            Project::create([
                'company_id' => $company->id,
                'name' => 'Parque Residencial',
                'description' => 'Loteamento ecológico com área verde preservada e infraestrutura sustentável.',
                'address' => 'Estrada do Parque, Km 15 - Zona Rural - Campinas/SP',
                'latitude' => -22.9056,
                'longitude' => -47.0608,
                'is_active' => true,
            ]);
        }
    }
}
