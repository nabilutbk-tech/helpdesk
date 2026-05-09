@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
    <header class="mb-6">
        <h1 class="text-3xl font-semibold text-white mb-1">Dashboard Overview</h1>
        <p class="text-sm text-dark-on-surface-variant">Real-time facility operations and technical support status.</p>
    </header>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
        <div class="bg-dark-surface border border-dark-surface-container-highest rounded-xl p-6 relative overflow-hidden">
            <div class="flex justify-between items-start mb-4">
                <h3 class="text-xs font-medium text-dark-on-surface-variant uppercase tracking-wider">Total Tickets Today</h3>
                <div class="p-2 bg-dark-surface-container rounded-lg text-dark-primary">
                    <span class="material-symbols-outlined">confirmation_number</span>
                </div>
            </div>
            <div class="flex items-baseline gap-2">
                <span class="text-4xl font-semibold text-white">24</span>
                <span class="text-xs text-green-400 flex items-center"><span class="material-symbols-outlined text-[12px]">arrow_upward</span> 12%</span>
            </div>
        </div>

        <div class="bg-dark-surface border border-dark-error/30 rounded-xl p-6 relative overflow-hidden shadow-[0_0_15px_rgba(242,184,181,0.05)]">
            <div class="absolute left-0 top-0 w-1 h-full bg-dark-error"></div>
            <div class="flex justify-between items-start mb-4">
                <h3 class="text-xs font-medium text-dark-error uppercase tracking-wider">Unresolved Issues</h3>
                <div class="p-2 bg-dark-error-container rounded-lg text-dark-on-error-container">
                    <span class="material-symbols-outlined fill-icon">warning</span>
                </div>
            </div>
            <div class="flex items-baseline gap-2">
                <span class="text-4xl font-semibold text-dark-error">9</span>
                <span class="text-xs text-dark-error">Requires attention</span>
            </div>
        </div>

        <div class="bg-dark-surface border border-dark-surface-container-highest rounded-xl p-6 relative overflow-hidden">
            <div class="flex justify-between items-start mb-4">
                <h3 class="text-xs font-medium text-dark-on-surface-variant uppercase tracking-wider">Completed Repairs</h3>
                <div class="p-2 bg-dark-surface-container rounded-lg text-green-400">
                    <span class="material-symbols-outlined">check_circle</span>
                </div>
            </div>
            <div class="flex items-baseline gap-2">
                <span class="text-4xl font-semibold text-white">15</span>
                <span class="text-xs text-dark-on-surface-variant">Since 08:00 AM</span>
            </div>
        </div>
    </div>

    <section class="bg-dark-surface border border-dark-surface-container-highest rounded-xl overflow-hidden">
        <div class="p-6 border-b border-dark-surface-container-highest flex justify-between items-center bg-dark-surface-container/30">
            <h2 class="text-xl font-medium text-white">Recent Activity</h2>
            <button class="text-sm font-medium text-dark-primary">View All</button>
        </div>
        <div class="divide-y divide-dark-surface-container-highest">
            <div class="p-4 flex items-start gap-4 hover:bg-dark-surface-container-highest/30 transition-colors cursor-pointer">
                <div class="mt-1 w-2 h-2 rounded-full bg-dark-error shadow-[0_0_8px_rgba(242,184,181,0.6)]"></div>
                <div class="flex-1">
                    <div class="flex justify-between items-start mb-1">
                        <h4 class="font-medium text-white">HVAC Failure in Sector 4</h4>
                        <span class="text-xs text-dark-on-surface-variant">10 min ago</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="px-2 py-0.5 bg-dark-error-container text-dark-on-error-container rounded text-xs font-medium">Critical</span>
                        <span class="text-sm text-dark-on-surface-variant">Assigned to: Unassigned</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection