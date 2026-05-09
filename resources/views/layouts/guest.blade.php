<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>FacilityDesk - Authentication</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>

        <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
        <script>
            tailwind.config = {
                darkMode: "class",
                theme: { extend: {} }
            }
        </script>

        <script>
            if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        </script>
    </head>
    
    <body class="font-sans text-slate-900 dark:text-slate-100 antialiased bg-slate-50 dark:bg-[#0f172a] transition-colors duration-300 relative">
        
        <div class="fixed top-6 right-6 z-50">
            <button id="theme-toggle" class="p-3 rounded-full text-slate-600 bg-white hover:bg-slate-200 dark:text-slate-300 dark:bg-slate-800 dark:hover:bg-slate-700 transition-all shadow-lg shadow-slate-200/50 dark:shadow-none flex items-center justify-center w-12 h-12 border border-slate-200 dark:border-slate-700">
                <span id="theme-toggle-light-icon" class="material-symbols-outlined absolute hidden dark:block text-[22px]">light_mode</span>
                <span id="theme-toggle-dark-icon" class="material-symbols-outlined absolute block dark:hidden text-[22px]">dark_mode</span>
            </button>
        </div>

        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-12 sm:pt-0">
            
            <div class="mb-8">
                <a href="/" class="flex flex-col items-center gap-3">
                    <div class="w-16 h-16 bg-blue-600 rounded-2xl flex items-center justify-center text-white shadow-lg shadow-blue-500/30">
                        <span class="material-symbols-outlined text-4xl">domain</span>
                    </div>
                    <span class="text-2xl font-bold text-blue-700 dark:text-blue-400">FacilityDesk</span>
                </a>
            </div>

            <div class="w-full sm:max-w-md px-8 py-8 bg-white dark:bg-[#1e293b] shadow-xl sm:rounded-2xl border border-slate-100 dark:border-slate-700 transition-colors duration-300 relative z-10">
                {{ $slot }}
            </div>
            
            <div class="mt-8 text-sm text-slate-500 dark:text-slate-400">
                &copy; {{ date('Y') }} Facility Management System
            </div>
        </div>

        <script>
            const themeToggleBtn = document.getElementById('theme-toggle');
            
            themeToggleBtn.addEventListener('click', function() {
                // Jika saat ini dark mode, ubah ke light
                if (document.documentElement.classList.contains('dark')) {
                    localStorage.setItem('theme', 'light');
                    document.documentElement.classList.remove('dark');
                } 
                // Jika saat ini light mode, ubah ke dark
                else {
                    localStorage.setItem('theme', 'dark');
                    document.documentElement.classList.add('dark');
                }
            });
        </script>
    </body>
</html>