@extends('layouts.admin')

@section('title', 'Ticket Details')

@section('content')
    <div class="mb-6 flex items-center gap-4">
        <a href="/admin/tickets" class="p-2 rounded-full hover:bg-dark-surface-container-highest text-dark-on-surface-variant transition-colors flex items-center justify-center">
            <span class="material-symbols-outlined">arrow_back</span>
        </a>
        <div>
            <h1 class="text-3xl font-semibold text-white m-0">Ticket #TKT-{{ $ticket->id }}</h1>
            <p class="text-sm text-dark-on-surface-variant mt-1">Reported by {{ $ticket->user->name }} on {{ $ticket->created_at->format('M d, Y') }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <div class="lg:col-span-2 bg-dark-surface border border-dark-surface-container-highest rounded-xl p-6 shadow-sm">
            <h2 class="text-lg font-medium text-white mb-4 border-b border-dark-surface-container-highest pb-2">Issue Details</h2>
            
            <div class="grid grid-cols-2 gap-4 mb-6">
                <div>
                    <span class="block text-xs font-medium text-dark-on-surface-variant uppercase tracking-wider mb-1">Title</span>
                    <span class="text-sm text-white font-medium">{{ $ticket->title }}</span>
                </div>
                <div>
                    <span class="block text-xs font-medium text-dark-on-surface-variant uppercase tracking-wider mb-1">Category</span>
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-dark-surface-container-highest text-dark-on-surface text-xs font-medium">
                        {{ $ticket->category }}
                    </span>
                </div>
                <div class="col-span-2">
                    <span class="block text-xs font-medium text-dark-on-surface-variant uppercase tracking-wider mb-1">Location</span>
                    <span class="text-sm text-white flex items-center gap-1">
                        <span class="material-symbols-outlined text-[16px] text-dark-on-surface-variant">location_on</span>
                        {{ $ticket->location }}
                    </span>
                </div>
            </div>

            <div>
                <span class="block text-xs font-medium text-dark-on-surface-variant uppercase tracking-wider mb-2">Description</span>
                <div class="bg-dark-background rounded-lg p-4 text-sm text-dark-on-surface-variant leading-relaxed border border-dark-surface-container-highest">
                    {{ $ticket->description }}
                </div>
            </div>

            @if($ticket->attachment)
            <div class="mt-8 pt-6 border-t border-dark-surface-container-highest">
                <h3 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined">attachment</span>
                    Bukti Lampiran
                </h3>
                
                @php
                    $extension = pathinfo($ticket->attachment, PATHINFO_EXTENSION);
                    $isImage = in_array(strtolower($extension), ['jpg', 'jpeg', 'png', 'webp']);
                @endphp

                <div class="max-w-2xl rounded-2xl overflow-hidden border border-dark-surface-container-highest bg-dark-background">
                    @if($isImage)
                        <img src="{{ asset('storage/' . $ticket->attachment) }}" class="w-full h-auto" alt="Bukti Kendala">
                    @else
                        <video controls class="w-full h-auto">
                            <source src="{{ asset('storage/' . $ticket->attachment) }}" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    @endif
                </div>
                
                <a href="{{ asset('storage/' . $ticket->attachment) }}" target="_blank" class="inline-flex items-center gap-2 mt-4 text-sm text-dark-primary font-medium hover:underline">
                    <span class="material-symbols-outlined text-[18px]">download</span>
                    Download Original File
                </a>
            </div>
            @endif
        </div> <div class="bg-dark-surface border border-dark-surface-container-highest rounded-xl p-6 shadow-sm h-fit">
            <h2 class="text-lg font-medium text-white mb-4 border-b border-dark-surface-container-highest pb-2">Action Panel</h2>
            
            <form action="/admin/tickets/{{ $ticket->id }}" method="POST" class="flex flex-col gap-4">
                @csrf
                @method('PUT') 
                <div>
                    <label class="block text-xs font-medium text-dark-on-surface-variant uppercase tracking-wider mb-2">Update Status</label>
                    <div class="relative">
                        <select name="status" class="w-full px-4 py-3 bg-dark-background border border-dark-outline rounded-lg text-sm text-white focus:outline-none focus:border-dark-primary appearance-none cursor-pointer">
                            <option value="pending" {{ $ticket->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="in_progress" {{ $ticket->status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="resolved" {{ $ticket->status == 'resolved' ? 'selected' : '' }}>Resolved</option>
                        </select>
                        <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none text-dark-on-surface-variant">expand_more</span>
                    </div>
                </div>

                <button type="submit" class="w-full bg-dark-primary text-dark-on-primary font-medium text-sm px-6 py-3 rounded-lg flex items-center justify-center gap-2 hover:bg-blue-600 transition-colors mt-2">
                    <span class="material-symbols-outlined text-[18px]">save</span>
                    Save Changes
                </button>
            </form>
            <form action="/admin/tickets/{{ $ticket->id }}" method="POST" class="mt-4 border-t border-dark-surface-container-highest pt-4" onsubmit="return confirm('Apakah Anda yakin ingin menghapus tiket ini? Data tidak dapat dikembalikan.');">
                @csrf
                @method('DELETE') 
                <button type="submit" class="w-full bg-dark-error-container/20 text-dark-error font-medium text-sm px-6 py-3 rounded-lg flex items-center justify-center gap-2 hover:bg-dark-error hover:text-white transition-colors">
                    <span class="material-symbols-outlined text-[18px]">delete</span>
                    Delete Ticket
                </button>
            </form>
        </div>
    </div>
@endsection