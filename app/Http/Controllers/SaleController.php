<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Lot;
use App\Models\User;
use App\Models\PaymentType;
use App\Models\Installment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class SaleController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        $company = $user->company;

        if (!$company) {
            return redirect()->route('companies.create')
                ->with('error', 'Você precisa criar ou ser associado a uma empresa primeiro.');
        }

        // Admin pode ver todas as vendas da empresa
        // Corretor só pode ver suas próprias vendas
        if ($user->isAdmin()) {
            $sales = $company->sales()
                ->with(['lot.project', 'broker'])
                ->latest()
                ->paginate(15);
        } else {
            // Para corretores, mostrar apenas suas próprias vendas
            $sales = Sale::where('broker_id', $user->id)
                ->with(['lot.project', 'broker'])
                ->latest()
                ->paginate(15);
        }

        return view('sales.index', compact('sales'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = Auth::user();
        $company = $user->company;

        if (!$company) {
            return redirect()->route('companies.create')
                ->with('error', 'Você precisa criar ou ser associado a uma empresa primeiro.');
        }

        $projects = $company->projects()->where('is_active', true)->get();
        $lots = $company->lots()->where('status', 'available')->with('project')->get();
        $paymentTypes = $company->paymentTypes()->where('is_active', true)->get();

        // Se for corretor, só pode selecionar a si mesmo
        if ($user->isBroker()) {
            $brokers = collect([$user]);
        } else {
            // Se for admin, pode selecionar qualquer corretor OU admin (admins também podem vender)
            $brokers = $company->users()
                ->where('is_active', true)
                ->whereIn('role', ['broker', 'admin'])
                ->get();
        }

        return view('sales.create', compact('projects', 'lots', 'brokers', 'user', 'paymentTypes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        $company = $user->company;

        if (!$company) {
            return redirect()->route('companies.create')
                ->with('error', 'Você precisa criar ou ser associado a uma empresa primeiro.');
        }

        $request->validate([
            'lot_id' => 'required|exists:lots,id',
            'broker_id' => 'required|integer',
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:255',
            'customer_document' => 'required|string|max:255',
            'sale_value' => 'required|numeric|min:0',
            'commission_value' => 'nullable|numeric|min:0',
            'commission_rate' => 'nullable|numeric|min:0|max:100',
            'discount_percentage' => 'nullable|numeric|min:0|max:100',
            'discount_value' => 'nullable|numeric|min:0',
            'discount_description' => 'nullable|string|max:500',
            'sale_date' => 'required|date',
            'down_payment' => 'nullable|numeric|min:0',
            'installments_count' => 'required|integer|min:1',
            'payment_type_id' => 'required|exists:payment_types,id',
            'status' => 'required|in:pending,completed,cancelled',
            'notes' => 'nullable|string',
        ]);

        // Verificar se o lote pertence à empresa
        $lot = $company->lots()->findOrFail($request->lot_id);

        // Validar desconto máximo
        if ($request->discount_percentage) {
            $maxDiscountPercentage = $company->getSetting('max_discount_percentage', '10.00');
            if ($request->discount_percentage > $maxDiscountPercentage) {
                return back()->withErrors(['discount_percentage' => 'Você não pode dar desconto maior que o permitido.'])->withInput();
            }
        }

        // Validar quantidade máxima de parcelas
        $maxInstallments = $company->getSetting('max_installments', '12');
        if ($request->installments_count > $maxInstallments) {
            return back()->withErrors(['installments_count' => "A quantidade de parcelas não pode ser superior a {$maxInstallments}."])->withInput();
        }

        // Verificar se o tipo de pagamento pertence à empresa
        $paymentType = $company->paymentTypes()->findOrFail($request->payment_type_id);

        // Se for corretor, só pode criar vendas para si mesmo
        if ($user->isBroker() && $request->broker_id != $user->id) {
            return back()->withErrors(['broker_id' => 'Você só pode criar vendas para si mesmo.'])->withInput();
        }

        // Verificar se o responsável pela venda pertence à empresa (pode ser admin ou broker)
        $broker = $company->users()->whereIn('role', ['admin', 'broker'])->find($request->broker_id);
        if (!$broker) {
            return back()->withErrors(['broker_id' => 'Responsável pela venda não encontrado ou não pertence à sua empresa.'])->withInput();
        }

        $data = $request->all();

        // Calcular valor do desconto se porcentagem for fornecida
        if ($request->discount_percentage) {
            $data['discount_value'] = ($data['sale_value'] * $request->discount_percentage) / 100;
        }

        // Para corretores, sempre usar taxa padrão (não podem alterar)
        if ($user->isBroker()) {
            $defaultCommissionRate = $company->getSetting('default_commission_rate', '5.00');
            $data['commission_rate'] = $defaultCommissionRate;
            $data['commission_value'] = ($data['sale_value'] * $defaultCommissionRate) / 100;
        } else {
            // Para admins, usar taxa fornecida ou padrão
            if (empty($data['commission_rate'])) {
                $data['commission_rate'] = $company->getSetting('default_commission_rate', '5.00');
            }
            $data['commission_value'] = ($data['sale_value'] * $data['commission_rate']) / 100;
        }

        $sale = Sale::create($data);

        // Criar parcelas automaticamente
        $this->createInstallments($sale, $request->installments_count, $request->sale_date);

        // Atualizar status do lote se a venda for completada
        if ($request->status === 'completed') {
            $lot->update(['status' => 'sold']);
        }

        return redirect()->route('sales.index')
            ->with('success', 'Venda registrada com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Sale $sale)
    {
        $this->authorize('view', $sale);

        $sale->load(['lot.project', 'broker']);

        return view('sales.show', compact('sale'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Sale $sale)
    {
        $this->authorize('update', $sale);

        $user = Auth::user();
        $company = $user->company;
        $projects = $company->projects()->where('is_active', true)->get();
        $lots = $company->lots()->with('project')->get();
        $paymentTypes = $company->paymentTypes()->where('is_active', true)->get();

        // Se for corretor, só pode selecionar a si mesmo
        if ($user->isBroker()) {
            $brokers = collect([$user]);
        } else {
            // Se for admin, pode selecionar qualquer corretor OU admin (admins também podem vender)
            $brokers = $company->users()
                ->where('is_active', true)
                ->whereIn('role', ['broker', 'admin'])
                ->get();
        }

        return view('sales.edit', compact('sale', 'projects', 'lots', 'brokers', 'user', 'paymentTypes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Sale $sale)
    {
        $this->authorize('update', $sale);

        $request->validate([
            'lot_id' => 'required|exists:lots,id',
            'broker_id' => 'required|exists:users,id',
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:255',
            'customer_document' => 'required|string|max:255',
            'sale_value' => 'required|numeric|min:0',
            'commission_value' => 'nullable|numeric|min:0',
            'commission_rate' => 'nullable|numeric|min:0|max:100',
            'discount_percentage' => 'nullable|numeric|min:0|max:100',
            'discount_value' => 'nullable|numeric|min:0',
            'discount_description' => 'nullable|string|max:500',
            'sale_date' => 'required|date',
            'status' => 'required|in:pending,completed,cancelled',
            'notes' => 'nullable|string',
        ]);

        $user = Auth::user();
        $company = $user->company;

        // Validar desconto máximo
        if ($request->discount_percentage) {
            $maxDiscountPercentage = $company->getSetting('max_discount_percentage', '10.00');
            if ($request->discount_percentage > $maxDiscountPercentage) {
                return back()->withErrors(['discount_percentage' => 'Você não pode dar desconto maior que o permitido.'])->withInput();
            }
        }

        // Se for corretor, só pode editar vendas para si mesmo
        if ($user->isBroker() && $request->broker_id != $user->id) {
            return back()->withErrors(['broker_id' => 'Você só pode editar vendas para si mesmo.'])->withInput();
        }

        $data = $request->all();

        // Calcular valor do desconto se porcentagem for fornecida
        if ($request->discount_percentage) {
            $data['discount_value'] = ($data['sale_value'] * $request->discount_percentage) / 100;
        }

        // Para corretores, sempre usar taxa padrão (não podem alterar)
        if ($user->isBroker()) {
            $defaultCommissionRate = $company->getSetting('default_commission_rate', '5.00');
            $data['commission_rate'] = $defaultCommissionRate;
            $data['commission_value'] = ($data['sale_value'] * $defaultCommissionRate) / 100;
        } else {
            // Para admins, usar taxa fornecida ou padrão
            if (empty($data['commission_rate'])) {
                $data['commission_rate'] = $company->getSetting('default_commission_rate', '5.00');
            }
            $data['commission_value'] = ($data['sale_value'] * $data['commission_rate']) / 100;
        }

        $oldStatus = $sale->status;
        $sale->update($data);

        // Atualizar status do lote baseado no status da venda
        $lot = $sale->lot;
        if ($request->status === 'completed' && $oldStatus !== 'completed') {
            $lot->update(['status' => 'sold']);
        } elseif ($request->status !== 'completed' && $oldStatus === 'completed') {
            $lot->update(['status' => 'available']);
        }

        return redirect()->route('sales.index')
            ->with('success', 'Venda atualizada com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Sale $sale)
    {
        $this->authorize('delete', $sale);

        // Reverter status do lote se a venda for excluída
        if ($sale->status === 'completed') {
            $sale->lot->update(['status' => 'available']);
        }

        $sale->delete();

        return redirect()->route('sales.index')
            ->with('success', 'Venda excluída com sucesso!');
    }

    /**
     * Get installments for a sale
     */
    public function installments(Sale $sale)
    {
        $user = Auth::user();

        // Verificar se o usuário tem acesso à venda
        if ($sale->lot->project->company_id !== $user->company_id) {
            return response()->json([
                'success' => false,
                'message' => 'Acesso negado.'
            ], 403);
        }

        // Verificar se é broker e se a venda pertence a ele
        if ($user->isBroker() && $sale->broker_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Acesso negado.'
            ], 403);
        }

        $installments = $sale->installments()->orderBy('installment_number')->get();

        return response()->json([
            'success' => true,
            'installments' => $installments,
            'sale' => [
                'customer_name' => $sale->customer_name,
                'lot_number' => $sale->lot->number,
                'final_sale_value' => $sale->final_sale_value,
            ]
        ]);
    }

    /**
     * Create installments for a sale
     */
    private function createInstallments(Sale $sale, int $installmentsCount, string $saleDate): void
    {
        // Usar o valor final após desconto para calcular as parcelas
        $finalValue = $sale->final_sale_value;
        $downPayment = $sale->down_payment ?? 0;
        $financingValue = $finalValue - $downPayment;

        // Obter taxa de juros da empresa
        $company = $sale->lot->project->company;
        $monthlyInterestRate = $company->getSetting('monthly_interest_rate', '1.00');

        $saleDate = Carbon::parse($saleDate);

        for ($i = 1; $i <= $installmentsCount; $i++) {
            // Calcular data de vencimento (primeira parcela no mês seguinte)
            $dueDate = $saleDate->copy()->addMonths($i);

            // Calcular valor da parcela sem juros
            $baseAmount = ($i === $installmentsCount)
                ? $financingValue - (($financingValue / $installmentsCount) * ($installmentsCount - 1))
                : $financingValue / $installmentsCount;

            // Calcular juros sobre o saldo devedor
            $remainingBalance = $financingValue - (($financingValue / $installmentsCount) * ($i - 1));
            $interestAmount = ($remainingBalance * $monthlyInterestRate) / 100;

            // Valor total da parcela (capital + juros)
            $totalAmount = $baseAmount + $interestAmount;

            Installment::create([
                'sale_id' => $sale->id,
                'installment_number' => $i,
                'amount' => round($baseAmount, 2),
                'interest_rate' => $monthlyInterestRate,
                'interest_amount' => round($interestAmount, 2),
                'total_amount' => round($totalAmount, 2),
                'due_date' => $dueDate,
                'status' => 'pending',
            ]);
        }
    }
}
