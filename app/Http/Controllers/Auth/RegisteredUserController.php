<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'company_name' => ['required', 'string', 'max:255'],
        ]);

        // Gerar CNPJ único baseado no timestamp
        $timestamp = now()->timestamp;
        $cnpj = sprintf('00.%03d.%03d/0001-%02d',
            ($timestamp % 1000),
            (($timestamp / 1000) % 1000),
            ($timestamp % 100)
        );

        // Verificar se o CNPJ já existe e gerar um novo se necessário
        while (Company::where('cnpj', $cnpj)->exists()) {
            $timestamp++;
            $cnpj = sprintf('00.%03d.%03d/0001-%02d',
                ($timestamp % 1000),
                (($timestamp / 1000) % 1000),
                ($timestamp % 100)
            );
        }

        // Criar a empresa primeiro
        $company = Company::create([
            'name' => $request->company_name,
            'cnpj' => $cnpj, // CNPJ único gerado automaticamente
            'email' => $request->email,
            'phone' => '(00) 00000-0000', // Telefone temporário
            'address' => 'Endereço não informado', // Endereço temporário
            'is_active' => true,
        ]);

        // Criar o usuário como admin da empresa
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'company_id' => $company->id,
            'role' => 'admin',
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false))
            ->with('success', 'Conta criada com sucesso! Complete as informações da sua empresa no perfil.');
    }
}
