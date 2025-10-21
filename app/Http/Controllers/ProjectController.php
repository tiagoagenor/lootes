<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class ProjectController extends Controller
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

        // Admin pode ver todos os projetos da empresa
        // Corretor só pode ver projetos vinculados a ele (responsável ou atribuído)
        if ($user instanceof User && $user->isAdmin()) {
            $projects = $company->projects()->latest()->paginate(10);
        } else {
            // Para corretores, mostrar projetos onde são responsáveis OU atribuídos
            $projects = $company->projects()
                ->where(function($query) use ($user) {
                    $query->where('user_id', $user->id) // Responsável
                          ->orWhereHas('users', function($q) use ($user) {
                              $q->where('user_id', $user->id); // Atribuído
                          });
                })
                ->latest()
                ->paginate(10);
        }

        return view('projects.index', compact('projects'));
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

        // Buscar usuários da empresa para seleção
        $users = $company->users()->where('is_active', true)->get();

        return view('projects.create', compact('users'));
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
            'description' => 'nullable|string',
            'address' => 'required|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'user_ids' => 'nullable|array',
            'user_ids.*' => 'exists:users,id',
        ]);

        $data = $request->all();
        $data['user_id'] = $user->id; // Definir o usuário responsável pelo projeto

        $project = $company->projects()->create($data);

        // Sincronizar usuários selecionados
        if ($request->has('user_ids')) {
            $project->users()->sync($request->user_ids);
        }

        return redirect()->route('projects.index')
            ->with('success', 'Projeto criado com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {
        // $this->authorize('view', $project);

        // $project->load(['lots', 'sales']);

        return view('projects.show', compact('project'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project)
    {
        // $this->authorize('update', $project);

        $user = Auth::user();
        $company = $user->company;

        // Buscar usuários da empresa para seleção
        $users = $company->users()->where('is_active', true)->get();

        // Carregar usuários já vinculados ao projeto
        $project->load('users');

        return view('projects.edit', compact('project', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project)
    {
        // $this->authorize('update', $project);

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'address' => 'required|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'user_ids' => 'nullable|array',
            'user_ids.*' => 'exists:users,id',
        ]);

        $project->update($request->all());

        // Sincronizar usuários selecionados
        if ($request->has('user_ids')) {
            $project->users()->sync($request->user_ids);
        } else {
            // Se não há usuários selecionados, remover todos
            $project->users()->detach();
        }

        return redirect()->route('projects.index')
            ->with('success', 'Projeto atualizado com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        // $this->authorize('delete', $project);

        $project->delete();

        return redirect()->route('projects.index')
            ->with('success', 'Projeto excluído com sucesso!');
    }

    /**
     * Show the map view for a project.
     */
    public function map(Project $project)
    {
        // $this->authorize('view', $project);

        $project->load('lots');

        return view('projects.map', compact('project'));
    }

    /**
     * Upload and process KML file for preview.
     */
    public function uploadKml(Request $request, Project $project)
    {
        $this->authorize('update', $project);

        \Log::info('KML Upload Started', [
            'project_id' => $project->id,
            'has_file' => $request->hasFile('kml_file'),
            'file_info' => $request->hasFile('kml_file') ? [
                'name' => $request->file('kml_file')->getClientOriginalName(),
                'size' => $request->file('kml_file')->getSize(),
                'mime' => $request->file('kml_file')->getMimeType(),
            ] : null
        ]);

        $request->validate([
            'kml_file' => 'required|file|max:10240',
        ]);

        try {
            $kmlProcessor = new \App\Services\KmlProcessor();
            $result = $kmlProcessor->processKmlFile($request->file('kml_file'), $project, false);

            if ($result['success']) {
                // Armazenar dados temporariamente na sessão
                session(['kml_preview_data' => $result]);

                \Log::info('KML Preview Data:', $result);

                return redirect()->route('projects.kml-preview', $project)
                    ->with('success', $result['message']);
            } else {
                \Log::error('KML Processing Failed:', $result);
                return redirect()->route('projects.map', $project)
                    ->with('error', $result['message']);
            }
        } catch (\Exception $e) {
            \Log::error('KML Upload Exception:', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return redirect()->route('projects.map', $project)
                ->with('error', 'Erro ao processar arquivo KML: ' . $e->getMessage());
        }
    }

    /**
     * Show KML preview page.
     */
    public function kmlPreview(Project $project)
    {
        $this->authorize('update', $project);

        $previewData = session('kml_preview_data');

        \Log::info('KML Preview Method Called', [
            'project_id' => $project->id,
            'has_preview_data' => !empty($previewData),
            'session_data' => $previewData
        ]);

        if (!$previewData) {
            \Log::warning('No KML preview data found in session');
            return redirect()->route('projects.map', $project)
                ->with('error', 'Nenhum arquivo KML para preview encontrado.');
        }

        return view('projects.kml-preview', compact('project', 'previewData'));
    }

    /**
     * Confirm and save KML data to database.
     */
    public function confirmKml(Request $request, Project $project)
    {
        $this->authorize('update', $project);

        $previewData = session('kml_preview_data');

        if (!$previewData) {
            return redirect()->route('projects.map', $project)
                ->with('error', 'Nenhum arquivo KML para confirmar encontrado.');
        }

        try {
            $kmlProcessor = new \App\Services\KmlProcessor();

            // Salvar os lotes diretamente usando os dados do preview
            $createdLots = [];
            foreach ($previewData['lots_data'] as $lotData) {
                $lot = $kmlProcessor->createLotFromKmlData($lotData, $project);
                if ($lot) {
                    $createdLots[] = $lot;
                }
            }

            // Atualizar o projeto com o caminho do arquivo KML
            $project->update(['kml_file' => basename($previewData['file_path'])]);

            $result = [
                'success' => true,
                'message' => count($createdLots) . ' lotes criados com sucesso!',
                'lots' => $createdLots
            ];

            // Limpar dados da sessão
            session()->forget('kml_preview_data');

            if ($result['success']) {
                return redirect()->route('projects.map', $project)
                    ->with('success', $result['message']);
            } else {
                return redirect()->route('projects.map', $project)
                    ->with('error', $result['message']);
            }
        } catch (\Exception $e) {
            return redirect()->route('projects.map', $project)
                ->with('error', 'Erro ao salvar dados KML: ' . $e->getMessage());
        }
    }

    /**
     * Get lots for a project (API endpoint)
     */
    public function getLots(Project $project)
    {
        $this->authorize('view', $project);

        $lots = $project->lots()->get();

        return response()->json($lots);
    }

    /**
     * Get available lots for a specific project (for sales)
     */
    public function getAvailableLots(Project $project)
    {
        $this->authorize('view', $project);

        $lots = $project->lots()
            ->where('status', 'available')
            ->get();

        return response()->json($lots);
    }
}
