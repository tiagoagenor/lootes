<?php

namespace App\Http\Controllers;

use App\Models\CompanySetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CompanySettingsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the form for editing company settings
     */
    public function edit()
    {
        $user = Auth::user();

        if (!$user->isAdmin()) {
            abort(403, 'Apenas administradores podem acessar as configurações da empresa.');
        }

        $company = $user->company;
        $defaultCommissionRate = $company->getSetting('default_commission_rate', '5.00');
        $maxDiscountPercentage = $company->getSetting('max_discount_percentage', '10.00');
        $maxInstallments = $company->getSetting('max_installments', '12');
        $monthlyInterestRate = $company->getSetting('monthly_interest_rate', '1.00');

        return view('company-settings.edit', compact('company', 'defaultCommissionRate', 'maxDiscountPercentage', 'maxInstallments', 'monthlyInterestRate'));
    }

    /**
     * Update company settings
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        if (!$user->isAdmin()) {
            abort(403, 'Apenas administradores podem alterar as configurações da empresa.');
        }

        $request->validate([
            'default_commission_rate' => 'required|numeric|min:0|max:100',
            'max_discount_percentage' => 'required|numeric|min:0|max:100',
            'max_installments' => 'required|integer|min:1',
            'monthly_interest_rate' => 'required|numeric|min:0|max:100',
        ]);

        $company = $user->company;

        $company->setSetting(
            'default_commission_rate',
            $request->default_commission_rate,
            'Taxa de comissão padrão para vendas (em %)'
        );

        $company->setSetting(
            'max_discount_percentage',
            $request->max_discount_percentage,
            'Porcentagem máxima de desconto permitida (em %)'
        );

        $company->setSetting(
            'max_installments',
            $request->max_installments,
            'Quantidade máxima de parcelas permitidas para vendas'
        );

        $company->setSetting(
            'monthly_interest_rate',
            $request->monthly_interest_rate,
            'Taxa de juros mensal aplicada nas parcelas (em %)'
        );

        return redirect()->route('company-settings.edit')
            ->with('success', 'Configurações atualizadas com sucesso!');
    }
}
