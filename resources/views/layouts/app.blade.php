<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'Metopen') }}</title>
        
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-gray-900 bg-gray-50">
        <div class="flex h-screen overflow-hidden">
            
            <aside class="w-64 bg-white border-r border-gray-200 flex flex-col">
                <div class="h-16 flex items-center px-6 border-b border-gray-200">
                    <span class="text-xl font-bold text-blue-600">Metopen</span>
                </div>
                
                <nav class="flex-1 px-4 py-4 space-y-2 overflow-y-auto">
                    <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-2 rounded-lg font-medium transition-colors {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-100' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('inventory.index') }}" class="flex items-center px-4 py-2 rounded-lg font-medium transition-colors {{ request()->routeIs('inventory.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-100' }}">
                        Kelola Barang
                    </a>
                    <a href="{{ route('outbound.index') }}" class="flex items-center px-4 py-2 rounded-lg font-medium transition-colors {{ request()->routeIs('outbound.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-100' }}">
                        Barang Keluar
                    </a>
                    <a href="{{ route('prediction.index') }}" class="flex items-center px-4 py-2 rounded-lg font-medium transition-colors {{ request()->routeIs('prediction.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-100' }}">
                        Analisis Prediktif
                    </a>
                    <a href="{{ route('report.index') }}" class="flex items-center px-4 py-2 rounded-lg font-medium transition-colors {{ request()->routeIs('report.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-700 hover:bg-gray-100' }}">
                        Laporan
                    </a>
                </nav>

                <div class="p-4 border-t border-gray-100">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex items-center w-full px-4 py-2 text-red-600 hover:bg-red-50 hover:text-red-700 rounded-lg font-medium transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5 mr-3">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                                <polyline points="16 17 21 12 16 7"/>
                                <line x1="21" x2="9" y1="12" y2="12"/>
                            </svg>
                            Logout
                        </button>
                    </form>
                </div>
            </aside>

            <div class="flex-1 flex flex-col overflow-y-auto overflow-x-hidden">
                <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-8">
                    <div class="w-96">
                        <input type="text" placeholder="Cari barang..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="text-right">
                            <div class="text-sm font-bold">{{ Auth::user()->name }}</div>
                            <div class="text-xs text-gray-500">{{ Auth::user()->email }}</div>
                        </div>
                    </div>
                </header>

                <main class="p-8">
                    {{ $slot }}
                </main>
            </div>
            
        </div>
    </body>
</html>