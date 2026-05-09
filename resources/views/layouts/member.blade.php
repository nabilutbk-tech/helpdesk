<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>@yield('title', 'Member Dashboard') - FacilityDesk</title>
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;900&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    
    <script id="tailwind-config">
      tailwind.config = {
        darkMode: "class", // Ini wajib agar dark mode berfungsi
        theme: {
          extend: {
            "colors": {
                "error": "#ba1a1a",
                "primary": "#005bbf",
                "primary-container": "#1a73e8",
                "outline-variant": "#c1c6d6",
                // Warna Background Default
                "background": "#f7f9ff",
            }
          }
        }
      }
    </script>
</head>

<body class="bg-background dark:bg-slate-900 min-h-screen text-slate-900 dark:text-slate-100 transition-colors duration-300">

    <nav class="bg-white dark:bg-slate-800 font-inter fixed top-0 w-full z-50 flex justify-between items-center px-6 h-16 border-b border-slate-200 dark:border-slate-700 transition-colors duration-300">
        <div class="flex items-center gap-4">
            <span class="text-xl font-bold text-blue-700 dark:text-blue-400">FacilityDesk</span>
        </div>
        
        <div class="flex items-center gap-2">
            
            <button id="theme-toggle" class="p-2 rounded-full text-slate-500 hover:bg-slate-100 dark:text-slate-400 dark:hover:bg-slate-700 transition-colors relative flex items-center justify-center w-10 h-10 mr-2 border border-transparent dark:border-slate-600">
                <span id="theme-toggle-light-icon" class="material-symbols-outlined absolute hidden dark:block">light_mode</span>
                <span id="theme-toggle-dark-icon" class="material-symbols-outlined absolute block dark:hidden">dark_mode</span>
            </button>

            <div class="flex items-center gap-3 pl-4 border-l border-slate-200 dark:border-slate-700">
                <div class="flex flex-col items-end hidden sm:flex">
                    <span class="font-bold text-sm text-slate-700 dark:text-white leading-tight">{{ Auth::user()->name }}</span>
                    <a href="{{ route('profile.edit') }}" class="text-xs text-slate-500 dark:text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors mt-0.5">
                        Edit Profile
                    </a>
                </div>
                <div class="w-9 h-9 rounded-full overflow-hidden border border-slate-200 dark:border-slate-600 shadow-sm">
                    <img alt="User Profile" class="w-full h-full object-cover" src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=0D8ABC&color=fff"/>
                </div>
            </div>
        </div>
    </nav>

    <aside class="bg-slate-50 dark:bg-slate-800 font-inter text-sm font-medium fixed left-0 top-0 h-screen w-64 border-r border-slate-200 dark:border-slate-700 flex flex-col py-6 z-40 pt-20 transition-colors duration-300">
        <div class="px-6 mb-8 mt-4 flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg bg-blue-100 dark:bg-blue-900 text-blue-700 dark:text-blue-300 flex items-center justify-center">
                <span class="material-symbols-outlined">domain</span>
            </div>
            <div>
                <h2 class="text-lg font-black text-slate-900 dark:text-white leading-tight">FacilityCare</h2>
                <p class="text-xs text-slate-500 dark:text-slate-400 font-normal">Member Portal</p>
            </div>
        </div>
        
        <nav class="flex-1 px-4 flex flex-col gap-1">
            <a href="/member/dashboard" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors {{ request()->is('member/dashboard') ? 'text-blue-700 dark:text-blue-400 bg-blue-50 dark:bg-blue-900/30 border-r-2 border-blue-600' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-700' }}">
                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' {{ request()->is('member/dashboard') ? '1' : '0' }};">dashboard</span> 
                Dashboard
            </a>
            
            <a href="/member/ticket/create" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors {{ request()->is('member/ticket/create') ? 'text-blue-700 dark:text-blue-400 bg-blue-50 dark:bg-blue-900/30 border-r-2 border-blue-600' : 'text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-700' }}">
                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' {{ request()->is('member/ticket/create') ? '1' : '0' }};">add_circle</span> 
                Create Ticket
            </a>
        </nav>
        
        <div class="px-4 mt-auto">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-700 flex items-center gap-3 px-4 py-3 rounded-lg transition-colors text-left">
                    <span class="material-symbols-outlined">logout</span> Logout
                </button>
            </form>
        </div>
    </aside>

    <main class="ml-64 pt-20 p-6 max-w-7xl transition-colors duration-300">
        @yield('content')
    </main>

    <script>
        const themeToggleBtn = document.getElementById('theme-toggle');

        // Fungsi mengecek & mengaplikasikan tema
        function applyTheme() {
            if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        }

        // Jalankan saat pertama kali diload
        applyTheme();

        // Event listener ketika tombol Matahari/Bulan diklik
        themeToggleBtn.addEventListener('click', function() {
            if (document.documentElement.classList.contains('dark')) {
                // Ubah ke Light
                localStorage.setItem('theme', 'light');
            } else {
                // Ubah ke Dark
                localStorage.setItem('theme', 'dark');
            }
            applyTheme();
        });
    </script>
</body>
</html>