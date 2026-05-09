@extends('layouts.member')

@section('title', 'Dashboard Member')

@section('content')
    <header class="mb-6">
        <h1 class="font-headline-lg text-3xl font-semibold text-on-surface tracking-tight">Good morning, John Doe</h1>
        <p class="font-body-md text-on-surface-variant mt-1">Here is the current operational status for your facilities.</p>
    </header>

    <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-4 transition-colors">
            <div class="flex justify-between items-start mb-2">
                <h3 class="text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase">Total Tickets</h3>
                <div class="w-8 h-8 rounded-full bg-blue-50 dark:bg-blue-900/30 flex items-center justify-center">
                    <span class="material-symbols-outlined text-blue-600 dark:text-blue-400 text-[18px]">confirmation_number</span>
                </div>
            </div>
            <span class="text-3xl font-bold text-slate-900 dark:text-white">{{ $stats['total'] }}</span>
        </div>

        <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-4 transition-colors">
            <div class="flex justify-between items-start mb-2">
                <h3 class="text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase">Pending</h3>
                <div class="w-8 h-8 rounded-full bg-red-50 dark:bg-red-900/30 flex items-center justify-center">
                    <span class="material-symbols-outlined text-red-600 dark:text-red-400 text-[18px]">warning</span>
                </div>
            </div>
            <span class="text-3xl font-bold text-slate-900 dark:text-white">{{ $stats['pending'] }}</span>
        </div>
    </section>

    <section class="bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl overflow-hidden shadow-sm transition-colors">
        <div class="p-4 border-b border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/50">
            <h2 class="text-lg font-bold text-slate-900 dark:text-white">Ticket History</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-slate-50 dark:bg-slate-900/50 text-slate-500 dark:text-slate-400 text-xs uppercase">
                    <tr>
                        <th class="py-3 px-4">ID Tiket</th>
                        <th class="py-3 px-4">Tanggal</th>
                        <th class="py-3 px-4">Judul</th>
                        <th class="py-3 px-4">Status</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-slate-100 dark:divide-slate-700">
                    @foreach($tickets as $ticket)
                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/50 text-slate-700 dark:text-slate-300">
                        <td class="py-4 px-4 font-bold text-blue-600 dark:text-blue-400">#TCK-{{ $ticket->id }}</td>
                        <td class="py-4 px-4">{{ $ticket->created_at->format('d M Y') }}</td>
                        <td class="py-4 px-4 font-medium">{{ $ticket->title }}</td>
                        <td class="py-4 px-4">
                            @php
                                $statusClasses = [
                                    'pending' => 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400',
                                    'in_progress' => 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-400',
                                    'resolved' => 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400'
                                ];
                            @endphp
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $statusClasses[$ticket->status] ?? '' }}">
                                {{ strtoupper(str_replace('_', ' ', $ticket->status)) }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection