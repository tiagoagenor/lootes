<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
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

        // Apenas admins podem ver todos os usuários
        if (!$user->isAdmin()) {
            abort(403, 'Acesso negado. Apenas administradores podem gerenciar usuários.');
        }

        $users = User::with('company')
            ->where('company_id', $user->company_id)
            ->orderBy('name')
            ->get();

        return view('users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = Auth::user();

        // Apenas admins podem criar usuários
        if (!$user->isAdmin()) {
            abort(403, 'Acesso negado. Apenas administradores podem criar usuários.');
        }

        $companies = Company::where('is_active', true)->get();

        return view('users.create', compact('companies'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        // Apenas admins podem criar usuários
        if (!$user->isAdmin()) {
            abort(403, 'Acesso negado. Apenas administradores podem criar usuários.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,broker,viewer',
            'company_id' => 'required|exists:companies,id',
            'cpf' => 'nullable|string|max:14',
            'rg' => 'nullable|string|max:20',
            'birth_date' => 'nullable|date',
            'gender' => 'nullable|in:M,F,O',
            'phone' => 'nullable|string|max:20',
            'whatsapp' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'creci' => 'nullable|string|max:255',
            'hire_date' => 'nullable|date',
            'base_salary' => 'nullable|numeric|min:0',
            'commission_rate' => 'nullable|numeric|min:0|max:100',
            'notes' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        $data = $request->all();
        $data['password'] = Hash::make($data['password']);
        $data['is_active'] = (bool) $request->input('is_active', false);

        User::create($data);

        return redirect()->route('users.index')
            ->with('success', 'Usuário criado com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        $currentUser = Auth::user();

        // Apenas admins podem ver detalhes de usuários, ou o próprio usuário
        if (!$currentUser->isAdmin() && $currentUser->id !== $user->id) {
            abort(403, 'Acesso negado.');
        }

        // Verificar se o usuário pertence à mesma empresa (exceto se for admin global)
        if ($currentUser->company_id !== $user->company_id) {
            abort(403, 'Acesso negado. Usuário não pertence à sua empresa.');
        }

        $user->load(['company', 'sales', 'projects', 'assignedProjects']);

        return view('users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        $currentUser = Auth::user();

        // Apenas admins podem editar usuários, ou o próprio usuário pode editar seu perfil
        if (!$currentUser->isAdmin() && $currentUser->id !== $user->id) {
            abort(403, 'Acesso negado.');
        }

        // Verificar se o usuário pertence à mesma empresa
        if ($currentUser->company_id !== $user->company_id) {
            abort(403, 'Acesso negado. Usuário não pertence à sua empresa.');
        }

        $companies = Company::where('is_active', true)->get();

        // Buscar projetos da empresa para seleção
        $projects = $currentUser->company->projects()->get();

        // Carregar projetos já vinculados ao usuário
        $user->load('assignedProjects');

        return view('users.edit', compact('user', 'companies', 'projects'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $currentUser = Auth::user();

        // Apenas admins podem editar usuários, ou o próprio usuário pode editar seu perfil
        if (!$currentUser->isAdmin() && $currentUser->id !== $user->id) {
            abort(403, 'Acesso negado.');
        }

        // Verificar se o usuário pertence à mesma empresa
        if ($currentUser->company_id !== $user->company_id) {
            abort(403, 'Acesso negado. Usuário não pertence à sua empresa.');
        }

        $validationRules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'cpf' => 'nullable|string|max:14',
            'rg' => 'nullable|string|max:20',
            'birth_date' => 'nullable|date',
            'gender' => 'nullable|in:M,F,O',
            'phone' => 'nullable|string|max:20',
            'whatsapp' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'creci' => 'nullable|string|max:255',
            'hire_date' => 'nullable|date',
            'base_salary' => 'nullable|numeric|min:0',
            'commission_rate' => 'nullable|numeric|min:0|max:100',
            'notes' => 'nullable|string',
            'project_ids' => 'nullable|array',
            'project_ids.*' => 'exists:projects,id',
        ];

        // Apenas admins podem alterar role e company_id
        if ($currentUser->isAdmin()) {
            $validationRules['role'] = 'required|in:admin,broker,viewer';
            $validationRules['company_id'] = 'required|exists:companies,id';
            $validationRules['is_active'] = 'nullable|boolean';
        }

        // Apenas admins podem alterar senha, ou o próprio usuário
        if ($currentUser->isAdmin() || $currentUser->id === $user->id) {
            $validationRules['password'] = 'nullable|string|min:8|confirmed';
        }

        $request->validate($validationRules);

        $data = $request->all();

        // Remover campos que não devem ser alterados por não-admins
        if (!$currentUser->isAdmin()) {
            unset($data['role'], $data['company_id'], $data['is_active']);
        }

        // Atualizar senha se fornecida
        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        // Processar is_active
        if ($currentUser->isAdmin()) {
            $data['is_active'] = (bool) $request->input('is_active', false);
        }

        $user->update($data);

        // Sincronizar projetos selecionados (apenas para admins)
        if ($currentUser->isAdmin() && $request->has('project_ids')) {
            $user->assignedProjects()->sync($request->project_ids);
        } elseif ($currentUser->isAdmin()) {
            // Se não há projetos selecionados, remover todos
            $user->assignedProjects()->detach();
        }

        $message = $currentUser->id === $user->id
            ? 'Perfil atualizado com sucesso!'
            : 'Usuário atualizado com sucesso!';

        return redirect()->route('users.index')
            ->with('success', $message);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $currentUser = Auth::user();

        // Apenas admins podem deletar usuários
        if (!$currentUser->isAdmin()) {
            abort(403, 'Acesso negado. Apenas administradores podem deletar usuários.');
        }

        // Verificar se o usuário pertence à mesma empresa
        if ($currentUser->company_id !== $user->company_id) {
            abort(403, 'Acesso negado. Usuário não pertence à sua empresa.');
        }

        // Não permitir deletar a si mesmo
        if ($currentUser->id === $user->id) {
            return redirect()->route('users.index')
                ->with('error', 'Você não pode deletar seu próprio usuário.');
        }

        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'Usuário deletado com sucesso!');
    }

    /**
     * Toggle user active status
     */
    public function toggleStatus(User $user)
    {
        $currentUser = Auth::user();

        // Apenas admins podem alterar status
        if (!$currentUser->isAdmin()) {
            abort(403, 'Acesso negado. Apenas administradores podem alterar status de usuários.');
        }

        // Verificar se o usuário pertence à mesma empresa
        if ($currentUser->company_id !== $user->company_id) {
            abort(403, 'Acesso negado. Usuário não pertence à sua empresa.');
        }

        // Não permitir desativar a si mesmo
        if ($currentUser->id === $user->id) {
            return redirect()->route('users.index')
                ->with('error', 'Você não pode desativar seu próprio usuário.');
        }

        $user->update(['is_active' => !$user->is_active]);

        $message = $user->is_active
            ? 'Usuário ativado com sucesso!'
            : 'Usuário desativado com sucesso!';

        return redirect()->route('users.index')
            ->with('success', $message);
    }
}
