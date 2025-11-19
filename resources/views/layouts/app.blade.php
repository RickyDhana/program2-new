<!DOCTYPE html>
<html lang="id" class="h-full bg-gray-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Kitir</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="h-full flex flex-col antialiased text-gray-900">

    {{-- NAVBAR: Blue Corporate Style --}}
    <nav class="bg-blue-700 border-b border-blue-800 sticky top-0 z-40 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">

                {{-- LOGO SECTION --}}
                <div class="flex-shrink-0">
                    <a href="{{ route('kitir.index') }}" class="flex items-center gap-3 group">
                        {{-- Logo Image: Ditambahkan filter brightness agar logo menonjol jika diperlukan, atau biarkan default --}}
                        <img class="h-9 w-auto transition-transform duration-300 group-hover:scale-105"
                             src="{{ asset('images/logo_pal1.png') }}"
                             alt="Logo Perusahaan">

                        {{-- Separator Vertical --}}
                        <div class="h-6 w-px bg-blue-500 hidden sm:block"></div>

                        {{-- Text Logo: Putih Bersih --}}
                        <span class="font-bold text-lg text-white tracking-tight shadow-sm">
                            Sistem Kitir
                        </span>
                    </a>
                </div>

                {{-- RIGHT MENU SECTION --}}
                <div class="flex items-center space-x-6">
                    @auth
                        {{-- Navigation Link: Putih dengan efek hover transparan --}}
                        <a href="{{ route('kitir.index') }}"
                           class="hidden sm:block text-sm font-medium text-blue-100 hover:text-white hover:bg-blue-600 px-3 py-2 rounded-md transition-all">
                            Daftar Kitir
                        </a>

                        {{-- User Profile Badge --}}
                        <div class="flex items-center gap-3 pl-6 border-l border-blue-500">
                            <div class="text-right hidden sm:block">
                                <div class="text-sm font-bold text-white">
                                    {{ Auth::user()->username }}
                                </div>
                                <div class="text-xs font-medium text-blue-200 uppercase tracking-wider">
                                    {{ ucfirst(Auth::user()->role) }}
                                </div>
                            </div>

                            {{-- Logout Button: Background Putih, Teks Biru (Agar kontras di header biru) --}}
                            <form action="{{ route('logout') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit"
                                        class="inline-flex items-center justify-center px-4 py-2 border border-transparent shadow-sm text-sm font-bold rounded-lg text-blue-700 bg-white hover:bg-blue-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-blue-700 focus:ring-white transition-all duration-200">
                                    Logout
                                </button>
                            </form>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    {{-- MAIN CONTENT --}}
    <main class="flex-grow w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer class="bg-white border-t border-gray-200 mt-auto">
        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
            <p class="text-center text-sm text-gray-500">
                © {{ date('Y') }} Sistem Kitir. <span class="text-blue-700 font-semibold">PT PAL Indonesia</span>.
            </p>
        </div>
    </footer>

</body>
</html>