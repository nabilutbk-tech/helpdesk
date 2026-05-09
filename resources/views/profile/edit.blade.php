@extends(auth()->user()->role == 'admin' ? 'layouts.admin' : 'layouts.member')

@section('title', 'Edit Profile')

@section('content')
<div class="py-6 transition-colors duration-300">
    <div class="max-w-7xl mx-auto space-y-6">
        
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-slate-900 dark:text-white mb-1">Edit Profile</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400">Kelola informasi pribadi dan keamanan akun Anda.</p>
        </div>

        <div class="p-6 sm:p-10 bg-white dark:bg-slate-800 shadow-sm sm:rounded-2xl border border-slate-200 dark:border-slate-700 transition-colors">
            <div class="max-w-full">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <div class="p-6 sm:p-10 bg-white dark:bg-slate-800 shadow-sm sm:rounded-2xl border border-slate-200 dark:border-slate-700 transition-colors">
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <div class="p-6 sm:p-10 bg-white dark:bg-slate-800 shadow-sm sm:rounded-2xl border border-slate-200 dark:border-slate-700 transition-colors">
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
        
    </div>
</div>
@endsection