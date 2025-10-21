<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\CompanySetting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CompanySettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Configurar comissão padrão para todas as empresas
        $companies = Company::all();

        foreach ($companies as $company) {
            // Comissão padrão de 5%
            CompanySetting::setValue(
                $company->id,
                'default_commission_rate',
                '5.00',
                'Taxa de comissão padrão para vendas (em %)'
            );
        }
    }
}
