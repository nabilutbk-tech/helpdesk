<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="flex flex-col gap-5">
        @csrf

        <div>
            <label for="email" class="block font-medium text-sm text-slate-700 dark:text-slate-300">Email Address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" 
                   class="mt-2 block w-full px-4 py-3 bg-slate-50 dark:bg-[#0f172a] border border-slate-300 dark:border-slate-600 text-slate-900 dark:text-white placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:border-blue-500 dark:focus:border-blue-400 focus:ring-1 focus:ring-blue-500 dark:focus:ring-blue-400 rounded-xl transition-colors" 
                   placeholder="e.g., john@example.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <label for="password" class="block font-medium text-sm text-slate-700 dark:text-slate-300">Password</label>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                   class="mt-2 block w-full px-4 py-3 bg-slate-50 dark:bg-[#0f172a] border border-slate-300 dark:border-slate-600 text-slate-900 dark:text-white placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:border-blue-500 dark:focus:border-blue-400 focus:ring-1 focus:ring-blue-500 dark:focus:ring-blue-400 rounded-xl transition-colors" 
                   placeholder="Enter your password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between mt-1">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" name="remember" class="rounded border-slate-300 dark:border-slate-600 text-blue-600 bg-white dark:bg-[#0f172a] cursor-pointer">
                <span class="ms-2 text-sm text-slate-600 dark:text-slate-400">Remember me</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm font-medium text-blue-600 dark:text-blue-400 hover:underline hover:text-blue-800 dark:hover:text-blue-300 transition-colors" href="{{ route('password.request') }}">
                    Forgot password?
                </a>
            @endif
        </div>

        <div class="mt-4">
            <button type="submit" class="w-full flex justify-center items-center gap-2 px-4 py-3.5 bg-blue-600 text-white rounded-xl font-semibold text-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all duration-200 shadow-lg shadow-blue-600/30">
                <span class="material-symbols-outlined text-[20px]">login</span>
                LOG IN
            </button>
        </div>
        
        <div class="text-center mt-3 text-sm text-slate-600 dark:text-slate-400">
            Don't have an account? 
            <a href="{{ route('register') }}" class="text-blue-600 dark:text-blue-400 font-bold hover:underline">Register here</a>
        </div>
    </form>
</x-guest-layout>