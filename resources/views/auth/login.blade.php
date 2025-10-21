<x-guest-layout>
    <div class="max-w-md mx-auto">
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-[#1e3a5f] rounded-lg flex items-center justify-center mx-auto mb-4">
                <span class="text-white font-bold text-2xl">L</span>
            </div>
            <h2 class="text-2xl font-bold text-[#1e3a5f]">Entrar</h2>
            <p class="text-gray-600 mt-2">Acesse sua conta para gerenciar seus loteamentos</p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="space-y-6">
            @csrf

            <!-- Email -->
            <div>
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email" class="form-input mt-1 block w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="seu@email.com" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Senha -->
            <div>
                <x-input-label for="password" :value="__('Senha')" />
                <x-text-input id="password" class="form-input mt-1 block w-full"
                                type="password"
                                name="password"
                                required autocomplete="current-password"
                                placeholder="Digite sua senha" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Remember Me -->
            <div class="flex items-center justify-between">
                <label for="remember_me" class="inline-flex items-center">
                    <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-[#1e3a5f] shadow-sm focus:ring-[#1e3a5f]" name="remember">
                    <span class="ms-2 text-sm text-gray-600">{{ __('Lembrar de mim') }}</span>
                </label>

                @if (Route::has('password.request'))
                    <a class="text-sm text-[#1e3a5f] hover:underline" href="{{ route('password.request') }}">
                        {{ __('Esqueceu a senha?') }}
                    </a>
                @endif
            </div>

            <div class="space-y-4">
                <x-primary-button class="w-full btn-primary justify-center">
                    {{ __('Entrar') }}
                </x-primary-button>

                <div class="text-center">
                    <a class="text-sm text-[#1e3a5f] hover:underline" href="{{ route('register') }}">
                        {{ __('Não tem uma conta? Cadastre-se') }}
                    </a>
                </div>
            </div>
        </form>
    </div>
</x-guest-layout>
