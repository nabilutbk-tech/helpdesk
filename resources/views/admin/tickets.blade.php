@extends('layouts.admin')

@section('title', 'Ticket Management')

@section('content')
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-6">
        <div>
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                <h1 class="text-3xl font-semibold text-gray-900 dark:text-white m-0">Ticket Management</h1>
                
                    <a href="/admin/report/pdf" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl font-medium transition-colors shadow-sm">
                        <span class="material-symbols-outlined text-[20px]">picture_as_pdf</span>
                        Download Report
                    </a>
            </div>
            <p class="text-sm text-dark-on-surface-variant mt-1">Review and manage all incoming facility requests.</p>
        </div>
        <div class="mt-4 md:mt-0">
            <button class="bg-dark-primary text-dark-on-primary font-medium text-sm px-6 py-2 rounded-lg flex items-center shadow-sm transition-colors hover:opacity-90">
                <span class="material-symbols-outlined mr-2 text-sm">add</span>
                New Ticket
            </button>
        </div>
    </div>

    <div class="bg-dark-surface border border-dark-surface-container-highest rounded-xl p-4 mb-6 flex flex-col lg:flex-row gap-4 shadow-sm">
        <div class="flex-1 min-w-[250px] relative">
            <label class="block text-xs text-dark-on-surface-variant mb-1 uppercase tracking-wider">Search Tickets</label>
            <div class="relative">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-dark-on-surface-variant text-[18px]">search</span>
                <input class="w-full pl-10 pr-4 py-2 bg-dark-surface-container border border-dark-surface-container-highest rounded-lg text-sm text-white focus:outline-none focus:border-dark-primary transition-shadow" placeholder="Search by ID, Title, or Reporter..." type="text"/>
            </div>
        </div>
        
        <div class="min-w-[150px]">
            <label class="block text-xs text-dark-on-surface-variant mb-1 uppercase tracking-wider">Status</label>
            <select class="w-full px-4 py-2 bg-dark-surface-container border border-dark-surface-container-highest rounded-lg text-sm text-white focus:outline-none focus:border-dark-primary appearance-none cursor-pointer">
                <option value="all">All Statuses</option>
                <option value="pending">Pending</option>
                <option value="in_progress">In Progress</option>
                <option value="resolved">Resolved</option>
            </select>
        </div>
    </div>

    <div class="bg-dark-surface border border-dark-surface-container-highest rounded-xl shadow-sm overflow-hidden flex flex-col">
        <div class="overflow-x-auto w-full">
            <table class="w-full text-left border-collapse whitespace-nowrap min-w-[900px]">
                <thead class="bg-dark-surface-container border-b border-dark-surface-container-highest shadow-sm">
                    <tr>
                        <th class="p-4 text-xs font-semibold text-dark-on-surface-variant uppercase tracking-wider">Ticket ID</th>
                        <th class="p-4 text-xs font-semibold text-dark-on-surface-variant uppercase tracking-wider">Title</th>
                        <th class="p-4 text-xs font-semibold text-dark-on-surface-variant uppercase tracking-wider">Reporter</th>
                        <th class="p-4 text-xs font-semibold text-dark-on-surface-variant uppercase tracking-wider">Date</th>
                        <th class="p-4 text-xs font-semibold text-dark-on-surface-variant uppercase tracking-wider">Status</th>
                        <th class="p-4 text-xs font-semibold text-dark-on-surface-variant uppercase tracking-wider text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-white divide-y divide-dark-surface-container-highest">
                    
                    @foreach($tickets as $ticket)
                    <tr class="hover:bg-dark-surface-container/50 transition-colors">
                        
                        <td class="p-4 font-medium text-dark-primary">#TKT-{{ $ticket->id }}</td>
                        <td class="p-4 max-w-[300px] truncate">{{ $ticket->title }}</td>
                        
                        <td class="p-4">{{ $ticket->user->name }}</td>
                        
                        <td class="p-4 text-dark-on-surface-variant">{{ $ticket->created_at->format('M d, Y') }}</td>
                        <td class="p-4">
                            @if($ticket->status === 'pending')
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-dark-error-container text-dark-error font-medium text-xs">Pending</span>
                            @elseif($ticket->status === 'in_progress')
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-yellow-500/20 text-yellow-400 font-medium text-xs">In Progress</span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-green-500/20 text-green-400 font-medium text-xs">Resolved</span>
                            @endif
                        </td>
                        <td class="p-4 text-right">
                            <a href="/admin/tickets/{{ $ticket->id }}" class="text-dark-primary hover:underline font-medium text-xs transition-colors">View Details</a>
                        </td>
                    </tr>
                    @endforeach
                    
                </tbody>
            </table>
        </div>
    </div>
@endsection