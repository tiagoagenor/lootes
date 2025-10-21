<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Criar empresa de exemplo
        $company = Company::create([
            'name' => 'Loteamentos Premium Ltda',
            'cnpj' => '12.345.678/0001-90',
            'email' => 'contato@loteamentospremium.com',
            'phone' => '(11) 99999-9999',
            'address' => 'Rua das Flores, 123 - Centro - São Paulo/SP',
            'is_active' => true,
        ]);

        // Criar usuário admin para a empresa
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@loteamentospremium.com',
            'password' => Hash::make('password'),
            'company_id' => $company->id,
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // Criar usuário corretor
        User::create([
            'name' => 'João Silva',
            'email' => 'joao@loteamentospremium.com',
            'password' => Hash::make('password'),
            'company_id' => $company->id,
            'role' => 'broker',
            'email_verified_at' => now(),
        ]);

        // Criar usuário visualizador
        User::create([
            'name' => 'Maria Santos',
            'email' => 'maria@loteamentospremium.com',
            'password' => Hash::make('password'),
            'company_id' => $company->id,
            'role' => 'viewer',
            'email_verified_at' => now(),
        ]);
    }
}
