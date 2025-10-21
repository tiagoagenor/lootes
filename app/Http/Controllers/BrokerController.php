<?php

namespace App\Http\Controllers;

use App\Models\Broker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BrokerController extends Controller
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

        $brokers = $company->brokers()->latest()->paginate(10);

        return view('brokers.index', compact('brokers'));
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

        return view('brokers.create');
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
            'name' => 'required|string|max:255',
            'cpf' => 'nullable|string|max:14',
            'rg' => 'nullable|string|max:20',
            'birth_date' => 'nullable|date',
            'gender' => 'nullable|in:M,F,O',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'whatsapp' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'creci' => 'nullable|string|max:255',
            'hire_date' => 'required|date',
            'base_salary' => 'nullable|numeric|min:0',
            'commission_rate' => 'nullable|numeric|min:0|max:100',
            'notes' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $broker = $company->brokers()->create($request->all());

        return redirect()->route('brokers.index')
            ->with('success', 'Corretor criado com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Broker $broker)
    {
        $this->authorize('view', $broker);

        $broker->load(['sales.lot.project']);

        return view('brokers.show', compact('broker'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Broker $broker)
    {
        $this->authorize('update', $broker);

        return view('brokers.edit', compact('broker'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Broker $broker)
    {
        $this->authorize('update', $broker);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:255',
            'creci' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ]);

        $broker->update($request->all());

        return redirect()->route('brokers.index')
            ->with('success', 'Corretor atualizado com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Broker $broker)
    {
        $this->authorize('delete', $broker);

        $broker->delete();

        return redirect()->route('brokers.index')
            ->with('success', 'Corretor excluído com sucesso!');
    }
}
