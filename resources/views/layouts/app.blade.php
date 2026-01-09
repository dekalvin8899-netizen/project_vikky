<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Unik</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200 transition-colors duration-300">
    <nav class="bg-white dark:bg-gray-800 shadow-md transition-colors duration-300">
        <div class="max-w-7xl mx-auto px-4 py-3 flex justify-between items-center">
            <div class="text-2xl font-bold text-blue-600">
                MyProject
            </div>

            <ul class="hidden md:flex space-x-8 font-medium items-center">
                <li><a href="/dashboard" class="hover:text-blue-600">Home</a></li>
                <li><a href="/karyawan" class="hover:text-blue-600">Karyawan</a></li>
                <li><a href="/admin" class="hover:text-blue-600">Admin</a></li>
                <li><a href="/about" class="hover:text-blue-600">About</a></li>
                
                <li>
                    <form method="POST" action="{{ route('auth.logout') }}">
                        @csrf
                        <button type="submit" class="text-red-500 hover:text-red-700 font-medium transition duration-150 ease-in-out">
                            Keluar
                        </button>
                    </form>
                </li>
            </ul>

            <button id="menuBtn" class="md:hidden">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-gray-700 dark:text-gray-200" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4
                    6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>

        <div id="mobileMenu" class="md:hidden hidden border-t">
            <ul class="px-4 py-2 space-y-2">
                <li><a href="/dashboard" class="block py-2 hover:text-blue-600">Home</a></li>
                <li><a href="/karyawan" class="block py-2 hover:text-blue-600">Karyawan</a></li>
                <li><a href="/admin" class="block py-2 hover:text-blue-600">Admin</a></li>
                <li><a href="/about" class="block py-2 hover:text-blue-600">About</a></li>
                
                <li class="border-t border-gray-200 dark:border-gray-700 mt-2 pt-2">
                    <form method="POST" action="{{ route('auth.logout') }}">
                        @csrf
                        <button type="submit" class="block w-full text-left py-2 text-red-500 hover:text-red-700 font-medium">
                            Keluar
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto mt-6 px-4">
        @yield('content')
    </main>

    <script>
        const btn = document.getElementById('menuBtn');
        const menu = document.getElementById('mobileMenu');

        btn.addEventListener('click', () => {
            menu.classList.toggle('hidden');
        });
    </script>

    @stack('scripts')
</body>
</html>