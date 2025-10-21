<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Company;
use App\Models\PaymentType;
use App\Models\CompanySetting;

class PaymentTypesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $companies = Company::all();

        foreach ($companies as $company) {
            // Criar tipos de pagamento padrão
            $defaultPaymentTypes = [
                [
                    'name' => 'À Vista',
                    'description' => 'Pagamento integral no ato da compra',
                ],
                [
                    'name' => 'Financiamento',
                    'description' => 'Pagamento parcelado através de financiamento',
                ],
                [
                    'name' => 'Consórcio',
                    'description' => 'Pagamento através de consórcio imobiliário',
                ],
                [
                    'name' => 'Entrada + Parcelas',
                    'description' => 'Entrada inicial + parcelas mensais',
                ],
            ];

            foreach ($defaultPaymentTypes as $paymentTypeData) {
                PaymentType::firstOrCreate([
                    'company_id' => $company->id,
                    'name' => $paymentTypeData['name'],
                ], [
                    'description' => $paymentTypeData['description'],
                    'is_active' => true,
                ]);
            }

            // Adicionar configuração de parcelas máximas
                        CompanySetting::setValue(
                            $company->id,
                            'max_installments',
                            '12',
                            'Quantidade máxima de parcelas permitidas para vendas'
                        );

                        CompanySetting::setValue(
                            $company->id,
                            'monthly_interest_rate',
                            '1.00',
                            'Taxa de juros mensal aplicada nas parcelas (em %)'
                        );
        }
    }
}
