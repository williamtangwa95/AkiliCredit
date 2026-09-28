@extends('layouts.app')

@section('title', "Hariri Mkopaji: {$borrower->full_name}")
@section('header_title', "Hariri Taarifa za Mkopaji")
@section('header_subtitle', "Badilisha taarifa za mawasiliano au hali ya mkopaji")

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('borrowers.show', $borrower) }}" class="text-xs text-slate-400 hover:text-white flex items-center gap-1">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Rudi kwenye wasifu</span>
        </a>
    </div>

    <div class="rounded-3xl bg-slate-900/80 border border-slate-800 p-8 shadow-2xl">
        <form method="POST" action="{{ route('borrowers.update', $borrower) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-1.5 sm:col-span-2">
                    <label for="full_name" class="block text-xs font-semibold text-slate-300">Jina Kamili <span class="text-rose-400">*</span></label>
                    <input type="text" name="full_name" id="full_name" value="{{ old('full_name', $borrower->full_name) }}" required
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-amber-500">
                </div>

                <div class="space-y-1.5">
                    <label for="phone_number" class="block text-xs font-semibold text-slate-300">Nambari ya Simu <span class="text-rose-400">*</span></label>
                    <input type="text" name="phone_number" id="phone_number" value="{{ old('phone_number', $borrower->phone_number) }}" required
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-amber-500">
                </div>

                <div class="space-y-1.5">
                    <label for="email" class="block text-xs font-semibold text-slate-300">Barua Pepe</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $borrower->email) }}"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-amber-500">
                </div>

                <div class="space-y-1.5">
                    <label for="national_id_nin" class="block text-xs font-semibold text-slate-300">NIDA / Kitambulisho</label>
                    <input type="text" name="national_id_nin" id="national_id_nin" value="{{ old('national_id_nin', $borrower->national_id_nin) }}"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-amber-500">
                </div>

                <div class="space-y-1.5">
                    <label for="status" class="block text-xs font-semibold text-slate-300">Hali <span class="text-rose-400">*</span></label>
                    <select name="status" id="status" required class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-amber-500">
                        <option value="Active" {{ old('status', $borrower->status) == 'Active' ? 'selected' : '' }}>Hai (Active)</option>
                        <option value="Inactive" {{ old('status', $borrower->status) == 'Inactive' ? 'selected' : '' }}>Haitumiki (Inactive)</option>
                        <option value="Blacklisted" {{ old('status', $borrower->status) == 'Blacklisted' ? 'selected' : '' }}>Amepigwa Marufuku (Blacklisted)</option>
                    </select>
                </div>

                <div class="space-y-1.5 sm:col-span-2">
                    <label for="physical_address" class="block text-xs font-semibold text-slate-300">Anwani ya Makazi</label>
                    <input type="text" name="physical_address" id="physical_address" value="{{ old('physical_address', $borrower->physical_address) }}"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-amber-500">
                </div>

                <div class="space-y-1.5">
                    <label for="guarantor_name" class="block text-xs font-semibold text-slate-300">Jina la Mdhamini</label>
                    <input type="text" name="guarantor_name" id="guarantor_name" value="{{ old('guarantor_name', $borrower->guarantor_name) }}"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-amber-500">
                </div>

                <div class="space-y-1.5">
                    <label for="guarantor_phone" class="block text-xs font-semibold text-slate-300">Simu ya Mdhamini</label>
                    <input type="text" name="guarantor_phone" id="guarantor_phone" value="{{ old('guarantor_phone', $borrower->guarantor_phone) }}"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-amber-500">
                </div>

                <div class="space-y-1.5 sm:col-span-2">
                    <label for="notes" class="block text-xs font-semibold text-slate-300">Vidokezo / Maelezo</label>
                    <textarea name="notes" id="notes" rows="2"
                              class="w-full px-4 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-sm text-white focus:outline-none focus:border-amber-500">{{ old('notes', $borrower->notes) }}</textarea>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-800 flex items-center justify-end gap-3">
                <a href="{{ route('borrowers.show', $borrower) }}" class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-white text-xs font-semibold">Ghairi</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-400 hover:to-orange-500 text-white text-xs font-semibold shadow-lg shadow-amber-500/25">
                    Sasisha Taarifa
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
