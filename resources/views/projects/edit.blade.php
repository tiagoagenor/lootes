<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Editar Projeto') }} - {{ $project->name }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('projects.show', $project) }}" class="btn-secondary">
                    {{ __('Voltar') }}
                </a>
                <a href="{{ route('projects.index') }}" class="btn-secondary">
                    {{ __('Todos os Projetos') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('projects.update', $project) }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- Nome do Projeto -->
                        <div>
                            <x-input-label for="name" :value="__('Nome do Projeto')" />
                            <x-text-input id="name" class="form-input mt-1 block w-full" type="text" name="name" :value="old('name', $project->name)" required autofocus />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <!-- Descrição -->
                        <div>
                            <x-input-label for="description" :value="__('Descrição')" />
                            <textarea id="description" class="form-input mt-1 block w-full" name="description" rows="4">{{ old('description', $project->description) }}</textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>

                        <!-- Endereço -->
                        <div>
                            <x-input-label for="address" :value="__('Endereço')" />
                            <textarea id="address" class="form-input mt-1 block w-full" name="address" rows="3" required>{{ old('address', $project->address) }}</textarea>
                            <x-input-error :messages="$errors->get('address')" class="mt-2" />
                        </div>

                        <!-- Coordenadas -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <x-input-label for="latitude" :value="__('Latitude')" />
                                <x-text-input id="latitude" class="form-input mt-1 block w-full" type="number" step="any" name="latitude" :value="old('latitude', $project->latitude)" />
                                <x-input-error :messages="$errors->get('latitude')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="longitude" :value="__('Longitude')" />
                                <x-text-input id="longitude" class="form-input mt-1 block w-full" type="number" step="any" name="longitude" :value="old('longitude', $project->longitude)" />
                                <x-input-error :messages="$errors->get('longitude')" class="mt-2" />
                            </div>
                        </div>

                        <!-- Usuários do Projeto -->
                        <div>
                            <x-input-label for="user_ids" :value="__('Usuários do Projeto')" />
                            <div class="mt-2 space-y-2 max-h-40 overflow-y-auto border border-gray-300 rounded-md p-3">
                                @forelse($users as $user)
                                    <label class="flex items-center">
                                        <input type="checkbox"
                                               name="user_ids[]"
                                               value="{{ $user->id }}"
                                               class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                                               {{ in_array($user->id, old('user_ids', $project->users->pluck('id')->toArray())) ? 'checked' : '' }}>
                                        <span class="ml-2 text-sm text-gray-700">
                                            {{ $user->name }}
                                            <span class="text-gray-500">({{ $user->role_label }})</span>
                                        </span>
                                    </label>
                                @empty
                                    <p class="text-sm text-gray-500">Nenhum usuário disponível.</p>
                                @endforelse
                            </div>
                            <p class="mt-1 text-sm text-gray-500">Selecione os usuários que terão acesso a este projeto.</p>
                            <x-input-error :messages="$errors->get('user_ids')" class="mt-2" />
                        </div>

                        <!-- Status -->
                        <div>
                            <x-input-label for="is_active" :value="__('Status do Projeto')" />
                            <select id="is_active" name="is_active" class="form-input mt-1 block w-full">
                                <option value="1" {{ old('is_active', $project->is_active) ? 'selected' : '' }}>Ativo</option>
                                <option value="0" {{ !old('is_active', $project->is_active) ? 'selected' : '' }}>Inativo</option>
                            </select>
                            <x-input-error :messages="$errors->get('is_active')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end space-x-4">
                            <a href="{{ route('projects.show', $project) }}" class="btn-secondary">
                                {{ __('Cancelar') }}
                            </a>
                            <x-primary-button>
                                {{ __('Atualizar Projeto') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
