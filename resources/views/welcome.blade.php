<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Lotes') }} - Gestão de Loteamentos</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gray-50">
        <!-- Navigation -->
        <nav class="bg-white shadow-sm border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-[#1e3a5f] rounded-lg flex items-center justify-center mr-3">
                            <span class="text-white font-bold text-sm">L</span>
                        </div>
                        <span class="text-xl font-bold text-[#1e3a5f]">Lotes</span>
                    </div>
                    <div class="flex items-center space-x-4">
                        @if (Route::has('login'))
                            @auth
                                <a href="{{ url('/dashboard') }}" class="btn-primary">
                                    Dashboard
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="text-[#1e3a5f] hover:text-[#1a2f4f] font-medium">
                                    Entrar
                                </a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="btn-primary">
                                        Cadastrar
                                    </a>
                                @endif
                            @endauth
                        @endif
                    </div>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <div class="bg-gradient-to-br from-[#1e3a5f] to-[#1a2f4f] text-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
                <div class="text-center">
                    <h1 class="text-4xl md:text-6xl font-bold mb-6">
                        Gestão Completa de <br>
                        <span class="text-[#10b981]">Loteamentos</span>
                    </h1>
                    <p class="text-xl md:text-2xl text-gray-200 mb-8 max-w-3xl mx-auto">
                        Gerencie seus projetos imobiliários com eficiência. Controle lotes, vendas, corretores e muito mais em uma plataforma integrada.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn-success text-lg px-8 py-3">
                                Começar Agora
                            </a>
                        @endif
                        @if (Route::has('login'))
                            <a href="{{ route('login') }}" class="btn-secondary text-lg px-8 py-3">
                                Já tenho conta
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Features Section -->
        <div class="py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                        Tudo que você precisa para gerenciar loteamentos
                    </h2>
                    <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                        Uma plataforma completa com todas as ferramentas necessárias para o sucesso do seu negócio imobiliário.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <!-- Feature 1 -->
                    <div class="card text-center">
                        <div class="w-16 h-16 bg-[#10b981] rounded-lg flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Mapas Interativos</h3>
                        <p class="text-gray-600">Visualize seus lotes em mapas interativos com LeafletJS. Controle status, áreas e informações detalhadas.</p>
                    </div>

                    <!-- Feature 2 -->
                    <div class="card text-center">
                        <div class="w-16 h-16 bg-[#f59e0b] rounded-lg flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Calculadora Avançada</h3>
                        <p class="text-gray-600">Calcule parcelamentos com juros, índices de reajuste e tabelas de amortização completas.</p>
                    </div>

                    <!-- Feature 3 -->
                    <div class="card text-center">
                        <div class="w-16 h-16 bg-[#64748b] rounded-lg flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Gestão de Corretores</h3>
                        <p class="text-gray-600">Controle completo de corretores, comissões, vendas e relatórios de performance.</p>
                    </div>

                    <!-- Feature 4 -->
                    <div class="card text-center">
                        <div class="w-16 h-16 bg-[#1e3a5f] rounded-lg flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Dashboard Inteligente</h3>
                        <p class="text-gray-600">Acompanhe métricas importantes com gráficos e relatórios em tempo real.</p>
                    </div>

                    <!-- Feature 5 -->
                    <div class="card text-center">
                        <div class="w-16 h-16 bg-[#10b981] rounded-lg flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Upload de KML</h3>
                        <p class="text-gray-600">Importe arquivos KML para gerar lotes automaticamente com cálculo de áreas.</p>
                    </div>

                    <!-- Feature 6 -->
                    <div class="card text-center">
                        <div class="w-16 h-16 bg-[#f59e0b] rounded-lg flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Multiempresa</h3>
                        <p class="text-gray-600">Sistema multiempresa com controle de acesso e isolamento de dados por empresa.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- CTA Section -->
        <div class="bg-[#1e3a5f] text-white py-16">
            <div class="max-w-4xl mx-auto text-center px-4 sm:px-6 lg:px-8">
                <h2 class="text-3xl md:text-4xl font-bold mb-4">
                    Pronto para revolucionar sua gestão de loteamentos?
                </h2>
                <p class="text-xl text-gray-200 mb-8">
                    Cadastre-se agora e comece a gerenciar seus projetos com eficiência máxima.
                </p>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn-success text-lg px-8 py-3">
                        Criar Conta Gratuita
                    </a>
                @endif
            </div>
        </div>

        <!-- Footer -->
        <footer class="bg-gray-900 text-white py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center">
                    <div class="flex items-center justify-center mb-4">
                        <div class="w-8 h-8 bg-[#1e3a5f] rounded-lg flex items-center justify-center mr-3">
                            <span class="text-white font-bold text-sm">L</span>
                        </div>
                        <span class="text-xl font-bold">Lotes</span>
                    </div>
                    <p class="text-gray-400">
                        © {{ date('Y') }} Sistema de Gestão de Loteamentos. Todos os direitos reservados.
                    </p>
                </div>
            </div>
        </footer>
    </body>
</html>
