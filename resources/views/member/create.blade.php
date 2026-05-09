@extends('layouts.member')

@section('title', 'Create Ticket')

@section('content')
<div class="max-w-4xl mx-auto w-full">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-slate-900 dark:text-white mb-1">Create New Ticket</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400">Report a facility issue to the maintenance team.</p>
    </div>

    @if ($errors->any())
        <div class="mb-6 p-4 bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-400 rounded-xl">
            <div class="font-bold mb-2 flex items-center gap-2">
                <span class="material-symbols-outlined">error</span>
                Please fix the following errors:
            </div>
            <ul class="list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl p-6 md:p-8 shadow-sm transition-colors">
        
        <form action="/member/ticket" method="POST" enctype="multipart/form-data" class="grid grid-cols-12 gap-6">
            @csrf
            
            <div class="col-span-12 flex flex-col gap-2">
                <label class="text-sm font-semibold text-slate-700 dark:text-slate-300">Upload Bukti (Foto/Video)</label>
                <input type="file" name="attachment" accept="image/*,video/*"
                    class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white p-2 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 dark:file:bg-blue-900/30 dark:file:text-blue-400"/>
                <p class="text-xs text-slate-500">Maksimal ukuran file: 10MB (Format: JPG, PNG, MP4, MOV)</p>
            </div>

            <div class="col-span-12 md:col-span-6 flex flex-col gap-2">
                <label class="text-sm font-semibold text-slate-700 dark:text-slate-300" for="category">Category</label>
                <select name="category" id="category" required 
                        class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white p-3 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all cursor-pointer">
                    <option value="" disabled {{ old('category') ? '' : 'selected' }}>Select category...</option>
                    <option value="Electrical" {{ old('category') == 'Electrical' ? 'selected' : '' }}>Electrical</option>
                    <option value="Plumbing" {{ old('category') == 'Plumbing' ? 'selected' : '' }}>Plumbing</option>
                    <option value="Security" {{ old('category') == 'Security' ? 'selected' : '' }}>Security</option>
                    <option value="IT & Network" {{ old('category') == 'IT & Network' ? 'selected' : '' }}>IT & Network</option>
                    <option value="Others" {{ old('category') == 'Others' ? 'selected' : '' }}>Others</option>
                </select>
            </div>

            <div class="col-span-12 md:col-span-6 flex flex-col gap-2">
                <label class="text-sm font-semibold text-slate-700 dark:text-slate-300" for="location">Location / Room</label>
                <input name="location" id="location" required value="{{ old('location') }}"
                       class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white placeholder:text-slate-400 p-3 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all" 
                       placeholder="e.g., Building A, Room 302"/>
            </div>

            <div class="col-span-12 flex flex-col gap-2">
                <label class="text-sm font-semibold text-slate-700 dark:text-slate-300" for="description">Description</label>
                <textarea name="description" id="description" required rows="4"
                          class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white placeholder:text-slate-400 p-3 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all resize-y" 
                          placeholder="Provide detailed information about the issue...">{{ old('description') }}</textarea>
            </div>

            <div class="col-span-12 flex justify-end pt-4 border-t border-slate-200 dark:border-slate-700">
                <button type="submit" class="flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-xl font-bold transition-all shadow-lg shadow-blue-600/20">
                    <span class="material-symbols-outlined text-[20px]">send</span>
                    Submit Ticket
                </button>
            </div>
            
        </form>
    </div>
</div>
@endsection