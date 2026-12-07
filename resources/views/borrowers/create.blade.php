@extends('layouts.app')

@section('title', 'Sajili Mkopaji Mpya')
@section('header_title', 'Sajili Mkopaji & Muunganishe na Kikundi')
@section('header_subtitle', 'Kusanya taarifa za msingi za mkopaji na viambatanisho vyake vya kudumu (PDF)')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div>
        <a href="{{ route('borrowers.index') }}" class="text-xs text-slate-500 hover:text-[rgb(0,102,254)] font-bold inline-flex items-center gap-1">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Rudi kwenye orodha ya wakopaji</span>
        </a>
    </div>

    @if($groups->isEmpty())
        <div class="rounded-3xl bg-amber-50 border border-amber-200 p-6 text-xs text-amber-900 flex items-center justify-between gap-4">
            <div>
                <h4 class="font-extrabold text-sm">Hakuna Kikundi Kilichosajiliwa Bado</h4>
                <p class="mt-1">Unapaswa kusajili kikundi angalau kimoja kabla ya kuassign mkopaji kwenye kikundi.</p>
            </div>
            <a href="{{ route('groups.create') }}" class="px-4 py-2.5 rounded-xl bg-[rgb(0,102,254)] text-white font-bold shrink-0">
                + Sajili Kikundi
            </a>
        </div>
    @endif

    <div class="rounded-2xl bg-blue-50/80 border border-blue-200 px-4 py-3 text-xs text-blue-900 flex items-start gap-2.5">
        <i data-lucide="info" class="w-4 h-4 text-[rgb(0,102,254)] shrink-0 mt-0.5"></i>
        <span>
            <strong>Kumbuka:</strong> Taarifa za <strong>Dhamana</strong>, <strong>Fomu ya Kuombea Mkopo yenye Passport</strong> (Ada Sh. 5,000), na <strong>Mdhamini</strong> hujazwa wakati wa kuomba mkopo kwa sababu zinaweza kubadilika kulingana na mkopo husika.
        </span>
    </div>

    <form method="POST" action="{{ route('borrowers.store') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <!-- 1. Kikundi -->
        <div class="rounded-3xl bg-white border border-slate-200/90 p-6 sm:p-8 shadow-sm space-y-4"
             x-data="{
                chairMap: {{ Js::from($groupChairpersonsMap) }},
                selectedGroup: '{{ old('group_id', $selectedGroupId) }}',
                selectedRole: '{{ old('group_role', 'member') }}',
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
                            <option value="{{ $group->id }}" {{ old('group_id', $selectedGroupId) == $group->id ? 'selected' : '' }}>
                                {{ $group->name }} ({{ $group->location }} - {{ $group->status }})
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
                        <option value="Active" {{ old('status', 'Active') === 'Active' ? 'selected' : '' }}>Active</option>
                        <option value="Inactive" {{ old('status') === 'Inactive' ? 'selected' : '' }}>Inactive</option>
                        <option value="Blacklisted" {{ old('status') === 'Blacklisted' ? 'selected' : '' }}>Blacklisted</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- 2. Taarifa za Mkopaji -->
        <div class="rounded-3xl bg-white border border-slate-200/90 p-6 sm:p-8 shadow-sm space-y-5">
            <h3 class="text-base font-extrabold text-slate-900 border-b border-slate-100 pb-3">2. Taarifa za Mkopaji</h3>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Jina la Kwanza *</label>
                    <input type="text" name="first_name" value="{{ old('first_name') }}" required
                           class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Jina la Kati *</label>
                    <input type="text" name="middle_name" value="{{ old('middle_name') }}" required
                           class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Jina la Mwisho *</label>
                    <input type="text" name="last_name" value="{{ old('last_name') }}" required
                           class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Jina Maarufu (Nickname)</label>
                    <input type="text" name="nickname" value="{{ old('nickname') }}"
                           class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Hali ya Ndoa *</label>
                    <select name="marital_status" required class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900 font-semibold">
                        <option value="">-- Chagua --</option>
                        <option value="ameoa" {{ old('marital_status') === 'ameoa' ? 'selected' : '' }}>Ameoa / Ameolewa</option>
                        <option value="hajaoa" {{ old('marital_status') === 'hajaoa' ? 'selected' : '' }}>Hajaoa / Hajaolewa</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Hali ya Makazi *</label>
                    <select name="housing_status" required class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900 font-semibold">
                        <option value="">-- Chagua --</option>
                        <option value="amepanga" {{ old('housing_status') === 'amepanga' ? 'selected' : '' }}>Amepanga</option>
                        <option value="anayumba" {{ old('housing_status') === 'anayumba' ? 'selected' : '' }}>Anayumba / Ana Nyumba</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Namba ya Simu *</label>
                    <input type="text" name="phone_number" value="{{ old('phone_number') }}" required
                           placeholder="0712 345 678"
                           class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Barua Pepe (Optional)</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                           class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Namba ya Kitambulisho (NIDA / Mpiga Kura)</label>
                    <input type="text" name="national_id_nin" value="{{ old('national_id_nin') }}"
                           class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900">
                </div>
                <div class="sm:col-span-3">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Anwani ya Makazi</label>
                    <input type="text" name="physical_address" value="{{ old('physical_address') }}"
                           placeholder="Mtaa, Kata, Wilaya"
                           class="w-full rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-900">
                </div>
            </div>

            <!-- Viambatanisho vya Kudumu vya Mkopaji (PDF) -->
            <div class="pt-5 border-t border-slate-100 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <h4 class="text-xs font-extrabold uppercase tracking-wider text-[rgb(0,102,254)]">Viambatanisho vya Utambulisho</h4>
                        <p class="text-[11px] text-slate-500">Pakia nyaraka za utambulisho wa mkopaji katika mfumo wa PDF (kiwango cha juu 5MB kwa kila faili)</p>
                    </div>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-50 text-[rgb(0,102,254)] border border-blue-200 w-fit">
                        <i data-lucide="file-check-2" class="w-3.5 h-3.5"></i>
                        <span>PDF Pekee</span>
                    </span>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-pdf-dropzone
                        name="id_document_pdf"
                        label="1. Copy ya Kitambulisho (NIDA / Mpiga Kura)"
                        :required="true"
                    />
                    <x-pdf-dropzone
                        name="local_gov_letter_pdf"
                        label="2. Barua ya Mwenyekiti wa Mtaa"
                        :required="true"
                    />
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('borrowers.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-colors">
                Ghairi
            </a>
            <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] text-white text-xs font-bold shadow-brand transition-all">
                <i data-lucide="user-plus" class="w-4 h-4"></i>
                <span>Sajili Mkopaji Kwenye Kikundi</span>
            </button>
        </div>
    </form>
</div>
@endsection
