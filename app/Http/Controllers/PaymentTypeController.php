<?php

namespace App\Http\Controllers;

use App\Models\PaymentType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentTypeController extends Controller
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
        if (!$user->isAdmin()) {
            abort(403, 'Apenas administradores podem acessar os tipos de pagamento.');
        }

        $company = $user->company;
        $paymentTypes = $company->paymentTypes()->orderBy('name')->get();

        return view('payment-types.index', compact('paymentTypes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = Auth::user();
        if (!$user->isAdmin()) {
            abort(403, 'Apenas administradores podem criar tipos de pagamento.');
        }

        return view('payment-types.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        if (!$user->isAdmin()) {
            abort(403, 'Apenas administradores podem criar tipos de pagamento.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $company = $user->company;

        // Verificar se já existe um tipo de pagamento com o mesmo nome
        $existingPaymentType = $company->paymentTypes()
            ->where('name', $request->name)
            ->first();

        if ($existingPaymentType) {
            return back()->withErrors(['name' => 'Já existe um tipo de pagamento com este nome.'])->withInput();
        }

        PaymentType::create([
            'company_id' => $company->id,
            'name' => $request->name,
            'description' => $request->description,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('payment-types.index')->with('success', 'Tipo de pagamento criado com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(PaymentType $paymentType)
    {
        $user = Auth::user();
        if (!$user->isAdmin() || $paymentType->company_id !== $user->company_id) {
            abort(403, 'Acesso negado.');
        }

        return view('payment-types.show', compact('paymentType'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PaymentType $paymentType)
    {
        $user = Auth::user();
        if (!$user->isAdmin() || $paymentType->company_id !== $user->company_id) {
            abort(403, 'Acesso negado.');
        }

        return view('payment-types.edit', compact('paymentType'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PaymentType $paymentType)
    {
        $user = Auth::user();
        if (!$user->isAdmin() || $paymentType->company_id !== $user->company_id) {
            abort(403, 'Acesso negado.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        // Verificar se já existe outro tipo de pagamento com o mesmo nome
        $existingPaymentType = $user->company->paymentTypes()
            ->where('name', $request->name)
            ->where('id', '!=', $paymentType->id)
            ->first();

        if ($existingPaymentType) {
            return back()->withErrors(['name' => 'Já existe um tipo de pagamento com este nome.'])->withInput();
        }

        $paymentType->update([
            'name' => $request->name,
            'description' => $request->description,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('payment-types.index')->with('success', 'Tipo de pagamento atualizado com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PaymentType $paymentType)
    {
        $user = Auth::user();
        if (!$user->isAdmin() || $paymentType->company_id !== $user->company_id) {
            abort(403, 'Acesso negado.');
        }

        // Verificar se há vendas usando este tipo de pagamento
        if ($paymentType->sales()->count() > 0) {
            return back()->withErrors(['error' => 'Não é possível excluir este tipo de pagamento pois há vendas associadas a ele.']);
        }

        $paymentType->delete();

        return redirect()->route('payment-types.index')->with('success', 'Tipo de pagamento excluído com sucesso!');
    }
}
