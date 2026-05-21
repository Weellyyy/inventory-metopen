<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Metopen') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-gray-900 bg-white h-screen overflow-hidden">
    <div class="flex h-full w-full">
        
        <div class="w-full lg:w-1/2 flex items-center justify-center p-8 bg-white overflow-y-auto">
            <div class="w-full max-w-md">
                
                <div class="flex items-center gap-3 mb-10">
                    <div class="bg-blue-600 p-2.5 rounded-xl text-white shadow-sm">
                        <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                            <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                            <line x1="12" y1="22.08" x2="12" y2="12"></line>
                        </svg>
                    </div>
                    <span class="text-2xl font-black text-gray-900 tracking-tight">Metopen</span>
                </div>

                @auth
                    <div class="text-center bg-blue-50 border border-blue-100 p-8 rounded-2xl">
                        <h2 class="text-xl font-bold text-gray-800 mb-2">Anda sudah login!</h2>
                        <p class="text-gray-600 mb-6 text-sm">Selamat datang kembali, {{ Auth::user()->name }}.</p>
                        <a href="{{ url('/dashboard') }}" class="inline-block w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-lg transition-colors">
                            Buka Dashboard
                        </a>
                    </div>
                @else
                    <h1 class="text-3xl font-extrabold text-gray-900 mb-2">Selamat Datang Kembali</h1>
                    <p class="text-sm text-gray-500 mb-8">Silakan login untuk mengelola inventory Anda</p>

                    @if ($errors->any())
                        <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 text-sm rounded-r-lg">
                            Kredensial yang Anda masukkan tidak cocok dengan data kami.
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}" class="space-y-5">
                        @csrf
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Email</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"></rect><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path></svg>
                                </div>
                                <input type="email" name="email" value="{{ old('email') }}" required autofocus class="w-full pl-11 pr-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors text-sm" placeholder="admin@metopen.com">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Password</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                                </div>
                                <input type="password" name="password" required class="w-full pl-11 pr-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors text-sm" placeholder="••••••••">
                            </div>
                        </div>

                        <div class="flex items-center justify-between pt-2">
                            <label class="flex items-center gap-2 text-sm text-gray-600 cursor-pointer">
                                <input type="checkbox" name="remember" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                Ingat saya
                            </label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-sm text-blue-600 hover:text-blue-700 font-medium hover:underline">Lupa password?</a>
                            @endif
                        </div>

                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-lg transition-colors mt-4 shadow-md shadow-blue-500/30">
                            Login
                        </button>
                    </form>

                    @if (Route::has('register'))
                        <p class="mt-8 text-center text-sm text-gray-500">
                            Belum punya akun? <a href="{{ route('register') }}" class="text-blue-600 hover:text-blue-700 font-bold hover:underline">Daftar sekarang</a>
                        </p>
                    @endif
                @endauth
            </div>
        </div>

        <div class="hidden lg:flex lg:w-1/2 bg-blue-600 flex-col justify-center items-center p-16 relative overflow-hidden">
            
            <div class="absolute top-0 right-0 -mr-24 -mt-24 w-96 h-96 rounded-full bg-blue-500 blur-3xl opacity-60"></div>
            <div class="absolute bottom-0 left-0 -ml-24 -mb-24 w-96 h-96 rounded-full bg-blue-700 blur-3xl opacity-60"></div>

            <div class="w-full max-w-lg relative z-10">
                <div class="grid grid-cols-2 gap-4 mb-14">
                    <div class="bg-white/10 backdrop-blur-md border border-white/20 p-5 rounded-xl text-white shadow-lg">
                        <svg class="w-7 h-7 mb-3 opacity-90" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
                        <p class="font-bold text-sm">Kelola Stok</p>
                    </div>
                    <div class="bg-white/10 backdrop-blur-md border border-white/20 p-5 rounded-xl text-white shadow-lg">
                        <svg class="w-7 h-7 mb-3 opacity-90" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect><line x1="8" y1="21" x2="16" y2="21"></line><line x1="12" y1="17" x2="12" y2="21"></line></svg>
                        <p class="font-bold text-sm">Monitoring Real-time</p>
                    </div>
                    <div class="bg-white/10 backdrop-blur-md border border-white/20 p-5 rounded-xl text-white shadow-lg">
                        <svg class="w-7 h-7 mb-3 opacity-90" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>
                        <p class="font-bold text-sm">Analisis Tren</p>
                    </div>
                    <div class="bg-white/10 backdrop-blur-md border border-white/20 p-5 rounded-xl text-white shadow-lg">
                        <svg class="w-7 h-7 mb-3 opacity-90" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                        <p class="font-bold text-sm">Laporan Lengkap</p>
                    </div>
                </div>

                <h2 class="text-3xl lg:text-4xl font-extrabold text-white mb-6 leading-tight">
                    Sistem Inventory Management Modern untuk UMKM
                </h2>
                <p class="text-blue-100 text-lg leading-relaxed">
                    Kelola stok barang dengan mudah, pantau tren penjualan, dan dapatkan notifikasi otomatis untuk stok yang menipis.
                </p>
            </div>
            
        </div>
    </div>
</body>
</html>