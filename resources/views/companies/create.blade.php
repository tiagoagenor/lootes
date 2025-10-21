<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Criar Nova Empresa') }}
        </h2>
    </x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="card">
            <form method="POST" action="{{ route('companies.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="space-y-6">
                    <!-- Nome da Empresa -->
                    <div>
                        <x-input-label for="name" :value="__('Nome da Empresa')" />
                        <x-text-input id="name" class="form-input mt-1 block w-full" type="text" name="name" :value="old('name')" required autofocus />
                        <x-input-error class="mt-2" :messages="$errors->get('name')" />
                    </div>

                    <!-- CNPJ -->
                    <div>
                        <x-input-label for="cnpj" :value="__('CNPJ')" />
                        <x-text-input id="cnpj" class="form-input mt-1 block w-full" type="text" name="cnpj" :value="old('cnpj')" required />
                        <x-input-error class="mt-2" :messages="$errors->get('cnpj')" />
                    </div>

                    <!-- Email -->
                    <div>
                        <x-input-label for="email" :value="__('Email')" />
                        <x-text-input id="email" class="form-input mt-1 block w-full" type="email" name="email" :value="old('email')" required />
                        <x-input-error class="mt-2" :messages="$errors->get('email')" />
                    </div>

                    <!-- Telefone -->
                    <div>
                        <x-input-label for="phone" :value="__('Telefone')" />
                        <x-text-input id="phone" class="form-input mt-1 block w-full" type="text" name="phone" :value="old('phone')" required />
                        <x-input-error class="mt-2" :messages="$errors->get('phone')" />
                    </div>

                    <!-- Endereço -->
                    <div>
                        <x-input-label for="address" :value="__('Endereço')" />
                        <textarea id="address" name="address" rows="3" class="form-input mt-1 block w-full" required>{{ old('address') }}</textarea>
                        <x-input-error class="mt-2" :messages="$errors->get('address')" />
                    </div>

                    <!-- Logo -->
                    <div>
                        <x-input-label for="logo" :value="__('Logo (opcional)')" />
                        <input id="logo" type="file" name="logo" accept="image/*" class="form-input mt-1 block w-full" />
                        <x-input-error class="mt-2" :messages="$errors->get('logo')" />
                    </div>
                </div>

                <div class="flex items-center justify-end mt-6 space-x-4">
                    <a href="{{ route('dashboard') }}" class="btn-secondary">
                        {{ __('Cancelar') }}
                    </a>
                    <x-primary-button class="btn-primary">
                        {{ __('Criar Empresa') }}
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>


