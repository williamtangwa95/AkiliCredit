@extends('layouts.app')

@section('title', "Hariri: {$borrower->full_name}")
@section('header_title', "Hariri Mkopaji: {$borrower->full_name}")
@section('header_subtitle', 'Sasisha taarifa za msingi za mkopaji, kikundi chake, na viambatanisho vya utambulisho (PDF)')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div>
        <a href="{{ route('borrowers.show', $borrower) }}" class="text-xs text-slate-500 hover:text-[rgb(0,102,254)] font-bold inline-flex items-center gap-1">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Rudi kwenye wasifu wa mkopaji</span>
        </a>
    </div>

    <form method="POST" action="{{ route('borrowers.update', $borrower) }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- 1. Kikundi -->
        <div class="rounded-3xl bg-white border border-slate-200/90 p-6 sm:p-8 shadow-sm space-y-4"
             x-data="{
                chairMap: {{ Js::from($groupChairpersonsMap) }},
                selectedGroup: '{{ old('group_id', $borrower->group_id) }}',
                selectedRole: '{{ old('group_role', $borrower->group_role ?? 'member') }}',
                get existingChair() {
                    return this.chairMap[this.selectedGroup] || null;
                }
             }">
            <h3 class="text-base font-extrabold text-slate-900 border-b border-slate-100 pb-3">1. Kikundi cha Mkopaji</h3>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Chagua Kikundi *</label>
                    <select name="group_id" x-model="selectedGroup" @change="if (existingChair && selectedRole === 'mwenyekiti') selectedRole = 'member'" required
                            class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900 font-semibold">
                        <option value="">-- Chagua Kikundi --</option>
                        @foreach($groups as $group)
                            <option value="{{ $group->id }}" {{ old('group_id', $borrower->group_id) == $group->id ? 'selected' : '' }}>
                                {{ $group->name }} ({{ $group->location }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nafasi Kwenye Kikundi *</label>
                    <select name="group_role" x-model="selectedRole" required
                            class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900 font-semibold">
                        <option value="member">Member (Mwanachama)</option>
                        <option value="mwenyekiti" :disabled="Boolean(existingChair)" x-text="existingChair ? 'Mwenyekiti (Tayari yupo)' : 'Mwenyekiti wa Kikundi'"></option>
                    </select>
                    <p x-show="existingChair" x-cloak class="mt-1 text-[11px] font-semibold text-amber-700">
                        Mwenyekiti wa sasa: <span x-text="existingChair"></span>
                    </p>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Hali ya Mkopaji *</label>
                    <select name="status" required class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900 font-semibold">
                        <option value="Active" {{ old('status', $borrower->status) === 'Active' ? 'selected' : '' }}>Active</option>
                        <option value="Inactive" {{ old('status', $borrower->status) === 'Inactive' ? 'selected' : '' }}>Inactive</option>
                        <option value="Blacklisted" {{ old('status', $borrower->status) === 'Blacklisted' ? 'selected' : '' }}>Blacklisted</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- 2. Taarifa za Mkopaji -->
        @php
            $nameParts = preg_split('/\s+/', trim((string) $borrower->full_name));
            $fallbackFirst = $borrower->first_name ?: ($nameParts[0] ?? '');
            $fallbackLast = $borrower->last_name ?: (count($nameParts) > 1 ? $nameParts[count($nameParts) - 1] : '');
            $fallbackMiddle = $borrower->middle_name ?: (count($nameParts) > 2 ? implode(' ', array_slice($nameParts, 1, -1)) : '');
        @endphp
        <div class="rounded-3xl bg-white border border-slate-200/90 p-6 sm:p-8 shadow-sm space-y-5">
            <h3 class="text-base font-extrabold text-slate-900 border-b border-slate-100 pb-3">2. Taarifa za Mkopaji</h3>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Jina la Kwanza *</label>
                    <input type="text" name="first_name" value="{{ old('first_name', $fallbackFirst) }}" required
                           class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Jina la Kati *</label>
                    <input type="text" name="middle_name" value="{{ old('middle_name', $fallbackMiddle) }}" required
                           class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Jina la Mwisho *</label>
                    <input type="text" name="last_name" value="{{ old('last_name', $fallbackLast) }}" required
                           class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Jina Maarufu</label>
                    <input type="text" name="nickname" value="{{ old('nickname', $borrower->nickname) }}"
                           class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Hali ya Ndoa *</label>
                    <select name="marital_status" required class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900 font-semibold">
                        <option value="ameoa" {{ old('marital_status', $borrower->marital_status) === 'ameoa' ? 'selected' : '' }}>Ameoa / Ameolewa</option>
                        <option value="hajaoa" {{ old('marital_status', $borrower->marital_status) === 'hajaoa' ? 'selected' : '' }}>Hajaoa / Hajaolewa</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Hali ya Makazi *</label>
                    <select name="housing_status" required class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900 font-semibold">
                        <option value="amepanga" {{ old('housing_status', $borrower->housing_status) === 'amepanga' ? 'selected' : '' }}>Amepanga</option>
                        <option value="anayumba" {{ old('housing_status', $borrower->housing_status) === 'anayumba' ? 'selected' : '' }}>Anayumba / Ana Nyumba</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Namba ya Simu *</label>
                    <input type="text" name="phone_number" value="{{ old('phone_number', $borrower->phone_number) }}" required
                           class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Barua Pepe (Optional)</label>
                    <input type="email" name="email" value="{{ old('email', $borrower->email) }}"
                           class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Namba ya Kitambulisho</label>
                    <input type="text" name="national_id_nin" value="{{ old('national_id_nin', $borrower->national_id_nin) }}"
                           class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900">
                </div>
                <div class="sm:col-span-3">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Anwani ya Makazi</label>
                    <input type="text" name="physical_address" value="{{ old('physical_address', $borrower->physical_address) }}"
                           class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900">
                </div>
            </div>

            <!-- Viambatanisho vya Kudumu vya Mkopaji -->
            <div class="pt-5 border-t border-slate-100 space-y-4">
                <div>
                    <h4 class="text-xs font-extrabold uppercase tracking-wider text-[rgb(0,102,254)]">Badilisha Viambatanisho vya Utambulisho</h4>
                    <p class="text-[11px] text-slate-500">Acha wazi kama hutaki kubadilisha faili lililopo (PDF pekee, kiwango cha juu 5MB)</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-pdf-dropzone
                        name="id_document_pdf"
                        label="1. Copy ya Kitambulisho (PDF)"
                        :existing-url="$borrower->id_document_pdf ? route('borrowers.attachment', [$borrower, 'id_document']) : null"
                    />
                    <x-pdf-dropzone
                        name="local_gov_letter_pdf"
                        label="2. Barua ya Mwenyekiti wa Mtaa (PDF)"
                        :existing-url="$borrower->local_gov_letter_pdf ? route('borrowers.attachment', [$borrower, 'local_gov_letter']) : null"
                    />
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('borrowers.show', $borrower) }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-colors">
                Ghairi
            </a>
            <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] text-white text-xs font-bold shadow-brand transition-all">
                <i data-lucide="save" class="w-4 h-4"></i>
                <span>Sasisha Taarifa</span>
            </button>
        </div>
    </form>
</div>
@endsection
