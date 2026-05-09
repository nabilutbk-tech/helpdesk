<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>@yield('title', 'Admin Dashboard') - FacilityDesk</title>
    
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class", // Kunci untuk toggle theme
            theme: {
                extend: {
                    "colors": {
                        "primary": "#005bbf",
                        "error": "#ba1a1a",
                    }
                }
            }
        }
    </script>
    <style>
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        .fill-icon { font-variation-settings: 'FILL' 1; }
    </style>
</head>
<body class="bg-gray-50 dark:bg-[#121212] text-gray-900 dark:text-[#E3E3E3] min-h-screen font-body-md antialiased transition-colors duration-300">

    <nav class="fixed top-0 w-full z-50 flex justify-between items-center px-6 bg-white dark:bg-[#1E1E1E] h-16 border-b border-gray-200 dark:border-[#333537] font-inter flat transition-colors duration-300">
        <div class="flex items-center gap-4">
            <span class="text-xl font-bold text-blue-700 dark:text-[#A8C7FA]">FacilityDesk</span>
        </div>
        <div class="flex items-center gap-6">
            <div class="hidden md:flex relative">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 dark:text-[#C4C7C5] text-sm">search</span>
                <input class="pl-10 pr-4 py-2 bg-gray-100 dark:bg-[#2A2A2A] border border-gray-300 dark:border-[#8E918F] rounded-xl text-gray-900 dark:text-[#E3E3E3] placeholder:text-gray-500 dark:placeholder:text-[#C4C7C5] focus:outline-none focus:border-blue-600 dark:focus:border-[#A8C7FA] w-64 transition-colors" placeholder="Search tickets, assets..." type="text"/>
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
         </div>
        </nav>

    <div class="flex pt-16 h-screen overflow-hidden">
        <aside class="hidden md:flex fixed left-0 top-16 h-[calc(100vh-4rem)] flex-col py-6 bg-gray-50 dark:bg-[#1E1E1E] w-64 border-r border-gray-200 dark:border-[#333537] z-40 transition-colors duration-300">
            <div class="px-6 mb-8 flex items-center gap-3">
                <div class="w-10 h-10 bg-blue-100 dark:bg-[#0842A0] rounded-xl flex items-center justify-center text-blue-700 dark:text-white transition-colors">
                    <span class="material-symbols-outlined">domain</span>
                </div>
                <div>
                    <h2 class="text-lg font-black text-gray-900 dark:text-white leading-tight">FacilityCare</h2>
                    <p class="text-xs text-gray-500 dark:text-[#C4C7C5]">System Management</p>
                </div>
            </div>
            
            <nav class="flex-1 px-4 flex flex-col gap-1 mt-6">
                <a href="/admin/dashboard" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors {{ request()->is('admin/dashboard') ? 'text-blue-700 dark:text-[#A8C7FA] bg-blue-50 dark:bg-blue-500/10 border-r-2 border-blue-600 dark:border-blue-500' : 'text-gray-600 dark:text-[#C4C7C5] hover:bg-gray-200 dark:hover:bg-[#333537] hover:text-gray-900 dark:hover:text-white' }}">
                    <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' {{ request()->is('admin/dashboard') ? '1' : '0' }};">dashboard</span> 
                    Dashboard
                </a>

                <a href="/admin/tickets" class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors {{ request()->is('admin/tickets*') ? 'text-blue-700 dark:text-[#A8C7FA] bg-blue-50 dark:bg-blue-500/10 border-r-2 border-blue-600 dark:border-blue-500' : 'text-gray-600 dark:text-[#C4C7C5] hover:bg-gray-200 dark:hover:bg-[#333537] hover:text-gray-900 dark:hover:text-white' }}">
                    <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' {{ request()->is('admin/tickets*') ? '1' : '0' }};">confirmation_number</span> 
                    Ticket Management
                </a>
            </nav>

            <div class="px-4 mt-auto">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-gray-600 dark:text-[#C4C7C5] hover:bg-gray-200 dark:hover:bg-[#333537] hover:text-gray-900 dark:hover:text-white flex items-center gap-3 px-4 py-3 rounded-lg transition-colors text-left">
                        <span class="material-symbols-outlined">logout</span> Logout
                    </button>
                </form>
            </div>
        </aside>

        <main class="flex-1 md:ml-64 p-6 overflow-y-auto bg-gray-50 dark:bg-[#121212] transition-colors duration-300">
            @yield('content')
        </main>
    </div>

    <script>
        const themeToggleBtn = document.getElementById('theme-toggle');

        function applyTheme() {
            if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        }

        applyTheme();

        themeToggleBtn.addEventListener('click', function() {
            if (document.documentElement.classList.contains('dark')) {
                localStorage.setItem('theme', 'light');
            } else {
                localStorage.setItem('theme', 'dark');
            }
            applyTheme();
        });
    </script>
</body>
</html>