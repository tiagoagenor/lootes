<?php

namespace App\Http\Controllers;

use App\Models\Lot;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LotController extends Controller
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

        $lots = $company->lots()->with('project')->latest()->paginate(15);

        return view('lots.index', compact('lots'));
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

        return view('lots.create', compact('projects'));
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
            'project_id' => 'required|exists:projects,id',
            'number' => 'required|string|max:255',
            'block' => 'required|string|max:255',
            'total_value' => 'required|numeric|min:0',
            'area' => 'required|numeric|min:0',
            'installments_count' => 'required|integer|min:1',
            'down_payment' => 'required|numeric|min:0',
            'adjustment_index' => 'required|numeric|min:0',
            'annual_interest_rate' => 'required|numeric|min:0',
        ]);

        // Verificar se o projeto pertence à empresa
        $project = $company->projects()->findOrFail($request->project_id);

        $lot = $project->lots()->create($request->all());

        return redirect()->route('lots.index')
            ->with('success', 'Lote criado com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Lot $lot)
    {
        $this->authorize('view', $lot);

        $lot->load(['project', 'sales.broker']);

        // Carregar todos os lotes do mesmo projeto
        $allLots = $lot->project->lots()->get();

        return view('lots.show', compact('lot', 'allLots'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Lot $lot)
    {
        $this->authorize('update', $lot);

        $user = Auth::user();
        $company = $user->company;
        $projects = $company->projects()->where('is_active', true)->get();

        return view('lots.edit', compact('lot', 'projects'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Lot $lot)
    {
        $this->authorize('update', $lot);

        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'number' => 'required|string|max:255',
            'block' => 'required|string|max:255',
            'status' => 'required|in:available,reserved,sold',
            'total_value' => 'required|numeric|min:0',
            'area' => 'required|numeric|min:0',
            'manual_area' => 'nullable|numeric|min:0',
            'installments_count' => 'required|integer|min:1',
            'down_payment' => 'required|numeric|min:0',
            'adjustment_index' => 'required|numeric|min:0',
            'annual_interest_rate' => 'required|numeric|min:0',
            'polygon_coordinates' => 'nullable|string',
        ]);

        $data = $request->all();

        // Processar coordenadas do polígono se fornecidas
        if (!empty($data['polygon_coordinates'])) {
            try {
                $coordinates = json_decode($data['polygon_coordinates'], true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($coordinates)) {
                    $data['polygon_coordinates'] = $coordinates;
                } else {
                    unset($data['polygon_coordinates']);
                }
            } catch (\Exception $e) {
                unset($data['polygon_coordinates']);
            }
        }

        $lot->update($data);

        return redirect()->route('lots.index')
            ->with('success', 'Lote atualizado com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Lot $lot)
    {
        $this->authorize('delete', $lot);

        $lot->delete();

        return redirect()->route('lots.index')
            ->with('success', 'Lote excluído com sucesso!');
    }

    /**
     * Display available lots.
     */
    public function available()
    {
        $user = Auth::user();
        $company = $user->company;

        if (!$company) {
            return redirect()->route('companies.create')
                ->with('error', 'Você precisa criar ou ser associado a uma empresa primeiro.');
        }

        $lots = $company->lots()
            ->where('status', 'available')
            ->with('project')
            ->latest()
            ->paginate(15);

        return view('lots.available', compact('lots'));
    }

    /**
     * Update lot status.
     */
    public function updateStatus(Request $request, Lot $lot)
    {
        $this->authorize('update', $lot);

        $request->validate([
            'status' => 'required|in:available,reserved,sold',
        ]);

        $lot->update(['status' => $request->status]);

        return response()->json([
            'success' => true,
            'message' => 'Status do lote atualizado com sucesso!',
            'status' => $lot->status,
            'status_label' => $lot->status_label,
            'status_color' => $lot->status_color,
        ]);
    }
}
