<x-guest-layout>
    <div class="max-w-md mx-auto">
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-[#1e3a5f] rounded-lg flex items-center justify-center mx-auto mb-4">
                <span class="text-white font-bold text-2xl">L</span>
            </div>
            <h2 class="text-2xl font-bold text-[#1e3a5f]">Criar Conta</h2>
            <p class="text-gray-600 mt-2">Cadastre-se para gerenciar seus loteamentos</p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-6">
            @csrf

            <!-- Nome do Usuário -->
            <div>
                <x-input-label for="name" :value="__('Seu Nome')" />
                <x-text-input id="name" class="form-input mt-1 block w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Digite seu nome completo" />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <!-- Email -->
            <div>
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email" class="form-input mt-1 block w-full" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="seu@email.com" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Nome da Empresa -->
            <div>
                <x-input-label for="company_name" :value="__('Nome da Empresa')" />
                <x-text-input id="company_name" class="form-input mt-1 block w-full" type="text" name="company_name" :value="old('company_name')" required placeholder="Nome da sua empresa" />
                <x-input-error :messages="$errors->get('company_name')" class="mt-2" />
                <p class="text-sm text-gray-500 mt-1">Você será o administrador desta empresa</p>
            </div>

            <!-- Senha -->
            <div>
                <x-input-label for="password" :value="__('Senha')" />
                <x-text-input id="password" class="form-input mt-1 block w-full"
                                type="password"
                                name="password"
                                required autocomplete="new-password"
                                placeholder="Mínimo 8 caracteres" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Confirmar Senha -->
            <div>
                <x-input-label for="password_confirmation" :value="__('Confirmar Senha')" />
                <x-text-input id="password_confirmation" class="form-input mt-1 block w-full"
                                type="password"
                                name="password_confirmation" required autocomplete="new-password"
                                placeholder="Digite a senha novamente" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            <div class="space-y-4">
                <x-primary-button class="w-full btn-primary justify-center">
                    {{ __('Criar Conta') }}
                </x-primary-button>

                <div class="text-center">
                    <a class="text-sm text-[#1e3a5f] hover:underline" href="{{ route('login') }}">
                        {{ __('Já tem uma conta? Faça login') }}
                    </a>
                </div>
            </div>
        </form>
    </div>
</x-guest-layout>
