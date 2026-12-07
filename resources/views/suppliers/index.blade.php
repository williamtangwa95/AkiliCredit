@extends('layouts.app')

@section('title', __('Suppliers List'))
@section('header_title', __('Suppliers'))
@section('header_subtitle', 'Usimamizi wa wadai (creditors), ankara zao, na salio la madeni')

@section('content')
<div class="space-y-6" x-data="supplierIndexData()">

    <!-- Header & Action -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <h2 class="text-lg font-black text-slate-900">{{ __('Suppliers List') }}</h2>
            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-50 text-[rgb(0,102,254)] border border-blue-200">
                {{ $suppliers->total() }} {{ __('Suppliers') }}
            </span>
        </div>
        <button
            @click="supplierModalOpen = true"
            id="btn-open-add-supplier-modal"
            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] text-white text-xs font-bold shadow-brand transition-all cursor-pointer">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Sajili Mdai Mpya (Creditor)</span>
        </button>
    </div>

    <!-- Search Bar -->
    <div class="p-4 rounded-2xl bg-white border border-slate-200/90 shadow-sm">
        <form method="GET" action="{{ route('suppliers.index') }}" class="flex gap-3 items-center">
            <div class="relative flex-1 flex items-center">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Tafuta mdai kwa jina, kampuni, simu, TIN..."
                       class="w-full h-10 pl-10 pr-4 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 placeholder-slate-400 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
            </div>
            <button type="submit" class="h-10 px-5 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] text-white text-xs font-bold transition-all shadow-sm flex items-center justify-center">Tafuta</button>
            @if(request('search'))
                <a href="{{ route('suppliers.index') }}" class="h-10 px-3 rounded-xl bg-slate-100 text-slate-600 hover:text-slate-900 border border-slate-200 text-xs flex items-center justify-center font-medium" title="Rejesha">
                    <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                </a>
            @endif
        </form>
    </div>

    <!-- Suppliers Table -->
    <div class="rounded-3xl bg-white border border-slate-200/90 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700">
                <thead class="uppercase bg-slate-50 text-slate-500 border-b border-slate-200 text-[11px] font-bold">
                    <tr>
                        <th class="px-5 py-3.5">#</th>
                        <th class="px-5 py-3.5">Kampuni / Mdai</th>
                        <th class="px-5 py-3.5">Simu</th>
                        <th class="px-5 py-3.5">TIN</th>
                        <th class="px-5 py-3.5 text-center">Ankara</th>
                        <th class="px-5 py-3.5 text-right">Madeni Yanayodaiwa</th>
                        <th class="px-5 py-3.5 text-center">Hali</th>
                        <th class="px-5 py-3.5 text-right">{{ __('Action') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($suppliers as $index => $supplier)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-5 py-4 text-slate-400 font-medium">
                                {{ $suppliers->firstItem() + $index }}
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="h-9 w-9 rounded-xl bg-blue-50 border border-blue-200 flex items-center justify-center font-black text-[rgb(0,102,254)] text-sm uppercase shrink-0">
                                        {{ substr($supplier->company, 0, 2) }}
                                    </div>
                                    <div>
                                        <a href="{{ route('suppliers.show', $supplier) }}" class="font-bold text-slate-900 hover:text-[rgb(0,102,254)] text-sm block">
                                            {{ $supplier->company }}
                                        </a>
                                        <span class="text-[11px] text-slate-400 font-medium">{{ $supplier->name ?: '-' }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4 font-medium text-slate-700">
                                {{ $supplier->phone ?: '-' }}
                            </td>
                            <td class="px-5 py-4 font-medium text-slate-500">
                                {{ $supplier->tin_number ?: '-' }}
                            </td>
                            <td class="px-5 py-4 text-center">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-50 text-[rgb(0,102,254)] border border-blue-100">
                                    {{ $supplier->debts_count ?? $supplier->debts->count() }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right font-black text-rose-600">
                                TZS {{ number_format($supplier->remaining_balance ?? $supplier->debts->sum('remaining_amount')) }}
                            </td>
                            <td class="px-5 py-4 text-center">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $supplier->status === 'Active' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                                    {{ $supplier->status }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right space-x-1">
                                <a href="{{ route('suppliers.show', $supplier) }}" class="inline-flex p-1.5 rounded-lg bg-blue-50 text-[rgb(0,102,254)] hover:bg-blue-100 transition-colors" title="{{ __('View') }}">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </a>
                                <button
                                    type="button"
                                    @click="openEditModal({{ json_encode($supplier) }})"
                                    class="inline-flex p-1.5 rounded-lg bg-slate-100 text-slate-600 hover:bg-slate-200 transition-colors cursor-pointer"
                                    title="{{ __('Edit') }}"
                                >
                                    <i data-lucide="pencil" class="w-4 h-4"></i>
                                </button>
                                <a href="{{ route('supplier-debts.index', ['open_modal' => 1, 'supplier_id' => $supplier->id]) }}" class="inline-flex p-1.5 rounded-lg bg-emerald-50 text-emerald-700 hover:bg-emerald-100 transition-colors" title="Ankara Mpya">
                                    <i data-lucide="plus-circle" class="w-4 h-4"></i>
                                </a>
                                <form method="POST" action="{{ route('suppliers.destroy', $supplier) }}" class="inline-block" onsubmit="return confirm('Una uhakika unataka kufuta mdai huyu?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex p-1.5 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 transition-colors cursor-pointer" title="{{ __('Delete') ?? 'Futa' }}">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center text-slate-400 text-xs">
                                Hakuna wadai waliosajiliwa bado.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination Footer -->
        @if($suppliers->hasPages() || $suppliers->total() > 0)
        <div class="p-4 border-t border-slate-100 bg-slate-50/60 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500">
            <div>
                @if($suppliers->total() > 0)
                    Inaonyesha <span class="font-bold text-slate-800">{{ $suppliers->firstItem() }}</span> hadi <span class="font-bold text-slate-800">{{ $suppliers->lastItem() }}</span> kati ya wadai <span class="font-bold text-slate-800">{{ $suppliers->total() }}</span>
                @else
                    Hakuna wadai waliopatikana
                @endif
            </div>
            @if($suppliers->hasPages())
            <div>
                {{ $suppliers->links() }}
            </div>
            @endif
        </div>
        @endif
    </div>

    <!-- CREATE SUPPLIER MODAL -->
    <div
        x-show="supplierModalOpen"
        x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto p-4 sm:p-6"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
    >
        <div
            class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity"
            @click="supplierModalOpen = false"
        ></div>

        <div
            class="relative w-full max-w-2xl bg-white rounded-3xl shadow-2xl border border-slate-100 overflow-hidden transform transition-all my-8 z-10"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95 translate-y-4"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-95 translate-y-4"
        >
            <!-- Modal Header -->
            <div class="flex items-center justify-between px-6 py-5 border-b border-slate-100 bg-slate-50/50">
                <div class="flex items-center gap-3">
                    <div class="h-10 w-10 rounded-2xl bg-blue-50 border border-blue-100 flex items-center justify-center text-[rgb(0,102,254)] shadow-xs">
                        <i data-lucide="store" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-black text-slate-900">Sajili Mdai Mpya</h3>
                        <p class="text-xs text-slate-500 font-medium">Taarifa za kampuni ya mdai, anwani, na mawasiliano</p>
                    </div>
                </div>
                <button
                    type="button"
                    @click="supplierModalOpen = false"
                    class="h-8 w-8 rounded-full bg-slate-100 text-slate-400 hover:text-slate-600 hover:bg-slate-200 flex items-center justify-center transition-colors"
                >
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>

            <!-- Modal Body: Form -->
            <div class="p-6 sm:p-8">
                <form
                    id="add-supplier-form"
                    method="POST"
                    action="{{ route('suppliers.store') }}"
                    class="space-y-5"
                >
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="space-y-1.5 sm:col-span-2">
                            <label for="modal_company" class="block text-xs font-bold text-slate-700">
                                Jina la Kampuni / Shirika la Mdai <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="company" id="modal_company" value="{{ old('company') }}" required
                                   class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium {{ ($errors->has('company') && old('_method') !== 'PUT') ? 'border-rose-400' : '' }}"
                                   placeholder="Mfano: Azam Group, Kibo Millers, n.k.">
                            @if($errors->has('company') && old('_method') !== 'PUT') <p class="text-rose-500 text-[11px] font-semibold mt-0.5">{{ $errors->first('company') }}</p> @endif
                        </div>

                        <div class="space-y-1.5">
                            <label for="modal_name" class="block text-xs font-bold text-slate-700">
                                Jina la Mwakilishi / Muhusika
                            </label>
                            <input type="text" name="name" id="modal_name" value="{{ old('name') }}"
                                   class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium"
                                   placeholder="Mfano: John Doe">
                        </div>

                        <div class="space-y-1.5">
                            <label for="modal_phone" class="block text-xs font-bold text-slate-700">
                                Nambari ya Simu <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="phone" id="modal_phone" value="{{ old('phone') }}" required
                                   class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium {{ ($errors->has('phone') && old('_method') !== 'PUT') ? 'border-rose-400' : '' }}"
                                   placeholder="Mfano: 0754000111">
                            @if($errors->has('phone') && old('_method') !== 'PUT') <p class="text-rose-500 text-[11px] font-semibold mt-0.5">{{ $errors->first('phone') }}</p> @endif
                        </div>

                        <div class="space-y-1.5">
                            <label for="modal_email" class="block text-xs font-bold text-slate-700">
                                Barua Pepe
                            </label>
                            <input type="email" name="email" id="modal_email" value="{{ old('email') }}"
                                   class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium"
                                   placeholder="info@supplier.co.tz">
                        </div>

                        <div class="space-y-1.5">
                            <label for="modal_status" class="block text-xs font-bold text-slate-700">
                                Hali ya Mdai <span class="text-rose-500">*</span>
                            </label>
                            <select name="status" id="modal_status" required
                                    class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                                <option value="Active" {{ old('status', 'Active') == 'Active' ? 'selected' : '' }}>Hai (Active)</option>
                                <option value="Inactive" {{ old('status') == 'Inactive' ? 'selected' : '' }}>Haitumiki (Inactive)</option>
                            </select>
                        </div>

                        <div class="space-y-1.5">
                            <label for="modal_tin_number" class="block text-xs font-bold text-slate-700">
                                Namba ya TIN (TRA) <span class="text-slate-400 font-normal">(Hiari)</span>
                            </label>
                            <input type="text" name="tin_number" id="modal_tin_number" value="{{ old('tin_number') }}"
                                   class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium"
                                   placeholder="Mfano: 100-234-567">
                        </div>

                        <div class="space-y-1.5">
                            <label for="modal_account_number" class="block text-xs font-bold text-slate-700">
                                Namba ya Akaunti ya Benki <span class="text-slate-400 font-normal">(Hiari)</span>
                            </label>
                            <input type="text" name="account_number" id="modal_account_number" value="{{ old('account_number') }}"
                                   class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium"
                                   placeholder="CRDB: 0150000000">
                        </div>

                        <div class="space-y-1.5 sm:col-span-2">
                            <label for="modal_address" class="block text-xs font-bold text-slate-700">
                                Anwani ya Ofisi / Mtu binafsi <span class="text-slate-400 font-normal">(Hiari)</span>
                            </label>
                            <input type="text" name="address" id="modal_address" value="{{ old('address') }}"
                                   class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium"
                                   placeholder="Dar es Salaam, Tanzania">
                        </div>

                        <div class="space-y-1.5 sm:col-span-2">
                            <label for="modal_company_description" class="block text-xs font-bold text-slate-700">
                                Maelezo ya Ziada
                            </label>
                            <textarea name="company_description" id="modal_company_description" rows="2"
                                      class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium"
                                      placeholder="Maelezo yoyote kuhusu mdai huyu...">{{ old('company_description') }}</textarea>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                        <button
                            type="button"
                            @click="supplierModalOpen = false"
                            class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-colors"
                        >
                            Ghairi
                        </button>
                        <button
                            type="submit"
                            id="btn-submit-supplier"
                            class="px-6 py-2.5 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] text-white text-xs font-bold shadow-brand transition-all flex items-center gap-2"
                        >
                            <i data-lucide="check-circle" class="w-4 h-4"></i>
                            <span>Hifadhi Mdai</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- END CREATE MODAL -->

    <!-- EDIT SUPPLIER MODAL -->
    <div
        x-show="editSupplierModalOpen"
        x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto p-4 sm:p-6"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
    >
        <div
            class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity"
            @click="editSupplierModalOpen = false"
        ></div>

        <div
            class="relative w-full max-w-2xl bg-white rounded-3xl shadow-2xl border border-slate-100 overflow-hidden transform transition-all my-8 z-10"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95 translate-y-4"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-95 translate-y-4"
        >
            <!-- Modal Header -->
            <div class="flex items-center justify-between px-6 py-5 border-b border-slate-100 bg-slate-50/50">
                <div class="flex items-center gap-3">
                    <div class="h-10 w-10 rounded-2xl bg-blue-50 border border-blue-100 flex items-center justify-center text-[rgb(0,102,254)] shadow-xs">
                        <i data-lucide="pencil" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-black text-slate-900">Hariri Taarifa za Mdai</h3>
                        <p class="text-xs text-slate-500 font-medium" x-text="editForm.company || 'Badilisha taarifa za mdai'"></p>
                    </div>
                </div>
                <button
                    type="button"
                    @click="editSupplierModalOpen = false"
                    class="h-8 w-8 rounded-full bg-slate-100 text-slate-400 hover:text-slate-600 hover:bg-slate-200 flex items-center justify-center transition-colors"
                >
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>

            <!-- Modal Body: Form -->
            <div class="p-6 sm:p-8">
                <form
                    id="edit-supplier-form"
                    method="POST"
                    :action="'{{ url('/creditors') }}/' + editForm.id"
                    class="space-y-5"
                >
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="edit_supplier_id" :value="editForm.id">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="space-y-1.5 sm:col-span-2">
                            <label for="edit_company" class="block text-xs font-bold text-slate-700">
                                Jina la Kampuni / Shirika la Mdai <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="company" id="edit_company" x-model="editForm.company" required
                                   class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium {{ ($errors->has('company') && old('_method') === 'PUT') ? 'border-rose-400' : '' }}"
                                   placeholder="Mfano: Azam Group, Kibo Millers, n.k.">
                            @if($errors->has('company') && old('_method') === 'PUT') <p class="text-rose-500 text-[11px] font-semibold mt-0.5">{{ $errors->first('company') }}</p> @endif
                        </div>

                        <div class="space-y-1.5">
                            <label for="edit_name" class="block text-xs font-bold text-slate-700">
                                Jina la Mwakilishi / Muhusika
                            </label>
                            <input type="text" name="name" id="edit_name" x-model="editForm.name"
                                   class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium"
                                   placeholder="Mfano: John Doe">
                        </div>

                        <div class="space-y-1.5">
                            <label for="edit_phone" class="block text-xs font-bold text-slate-700">
                                Nambari ya Simu <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="phone" id="edit_phone" x-model="editForm.phone" required
                                   class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium {{ ($errors->has('phone') && old('_method') === 'PUT') ? 'border-rose-400' : '' }}"
                                   placeholder="Mfano: 0754000111">
                            @if($errors->has('phone') && old('_method') === 'PUT') <p class="text-rose-500 text-[11px] font-semibold mt-0.5">{{ $errors->first('phone') }}</p> @endif
                        </div>

                        <div class="space-y-1.5">
                            <label for="edit_email" class="block text-xs font-bold text-slate-700">
                                Barua Pepe
                            </label>
                            <input type="email" name="email" id="edit_email" x-model="editForm.email"
                                   class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium"
                                   placeholder="info@supplier.co.tz">
                        </div>

                        <div class="space-y-1.5">
                            <label for="edit_status" class="block text-xs font-bold text-slate-700">
                                Hali ya Mdai <span class="text-rose-500">*</span>
                            </label>
                            <select name="status" id="edit_status" x-model="editForm.status" required
                                    class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                                <option value="Active">Hai (Active)</option>
                                <option value="Inactive">Haitumiki (Inactive)</option>
                            </select>
                        </div>

                        <div class="space-y-1.5">
                            <label for="edit_tin_number" class="block text-xs font-bold text-slate-700">
                                Namba ya TIN (TRA) <span class="text-slate-400 font-normal">(Hiari)</span>
                            </label>
                            <input type="text" name="tin_number" id="edit_tin_number" x-model="editForm.tin_number"
                                   class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium"
                                   placeholder="Mfano: 100-234-567">
                        </div>

                        <div class="space-y-1.5">
                            <label for="edit_account_number" class="block text-xs font-bold text-slate-700">
                                Namba ya Akaunti ya Benki <span class="text-slate-400 font-normal">(Hiari)</span>
                            </label>
                            <input type="text" name="account_number" id="edit_account_number" x-model="editForm.account_number"
                                   class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium"
                                   placeholder="CRDB: 0150000000">
                        </div>

                        <div class="space-y-1.5 sm:col-span-2">
                            <label for="edit_address" class="block text-xs font-bold text-slate-700">
                                Anwani ya Ofisi / Mtu binafsi <span class="text-slate-400 font-normal">(Hiari)</span>
                            </label>
                            <input type="text" name="address" id="edit_address" x-model="editForm.address"
                                   class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium"
                                   placeholder="Dar es Salaam, Tanzania">
                        </div>

                        <div class="space-y-1.5 sm:col-span-2">
                            <label for="edit_company_description" class="block text-xs font-bold text-slate-700">
                                Maelezo ya Ziada
                            </label>
                            <textarea name="company_description" id="edit_company_description" x-model="editForm.company_description" rows="2"
                                      class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium"
                                      placeholder="Maelezo yoyote kuhusu mdai huyu..."></textarea>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                        <button
                            type="button"
                            @click="editSupplierModalOpen = false"
                            class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-colors"
                        >
                            Ghairi
                        </button>
                        <button
                            type="submit"
                            id="btn-update-supplier"
                            class="px-6 py-2.5 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] text-white text-xs font-bold shadow-brand transition-all flex items-center gap-2"
                        >
                            <i data-lucide="check-circle" class="w-4 h-4"></i>
                            <span>Sasisha Mdai</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- END EDIT MODAL -->

</div>

<script>
function supplierIndexData() {
    const editSupplierId = '{{ request('edit_supplier_id', old('edit_supplier_id', '')) }}';
    const suppliers = @json($suppliers->items());
    const initialEditSupplier = suppliers.find(s => s.id == editSupplierId) || {
        id: '{{ old('edit_supplier_id', '') }}',
        company: '{{ old('company', '') }}',
        name: '{{ old('name', '') }}',
        phone: '{{ old('phone', '') }}',
        email: '{{ old('email', '') }}',
        status: '{{ old('status', 'Active') }}',
        tin_number: '{{ old('tin_number', '') }}',
        account_number: '{{ old('account_number', '') }}',
        address: '{{ old('address', '') }}',
        company_description: '{{ old('company_description', '') }}'
    };

    return {
        supplierModalOpen: {{ ($errors->any() && old('_method') !== 'PUT' && !request('edit_supplier_id')) ? 'true' : 'false' }},
        editSupplierModalOpen: {{ (($errors->any() && old('_method') === 'PUT') || request('edit_supplier_id')) ? 'true' : 'false' }},
        editForm: initialEditSupplier,
        openEditModal(supplier) {
            this.editForm = Object.assign({}, supplier);
            this.editSupplierModalOpen = true;
        }
    };
}
</script>
@endsection
