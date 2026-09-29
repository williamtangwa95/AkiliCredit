@extends('layouts.app')

@section('title', __('Borrowers List'))
@section('header_title', __('Borrowers'))
@section('header_subtitle', 'Orodha kamili ya wakopaji, taarifa za mawasiliano, mikopo yao, na salio linalodaiwa')

@section('content')
<div class="space-y-6" x-data="{ 
    showCreateModal: {{ $errors->any() && !old('principal_amount') && !request('edit_borrower_id') ? 'true' : 'false' }},
    showRegisterLoanModal: {{ $errors->any() && old('principal_amount') ? 'true' : 'false' }},
    showEditModal: {{ request('edit_borrower_id') ? 'true' : 'false' }},
    editBorrower: {{ request('edit_borrower_id') && isset($editBorrower) ? Js::from($editBorrower) : 'null' }},
    selectedBorrowerId: '{{ old('borrower_id', '') }}',
    openEditModal(borrower) {
        this.editBorrower = borrower;
        this.showEditModal = true;
    },
    openLoanModal(borrowerId) {
        this.selectedBorrowerId = borrowerId;
        this.showRegisterLoanModal = true;
        this.$nextTick(() => {
            const selectEl = document.getElementById('modal_loan_borrower_id');
            if (selectEl) {
                selectEl.value = borrowerId;
                if (selectEl.tomselect) {
                    selectEl.tomselect.setValue(borrowerId);
                } else {
                    selectEl.dispatchEvent(new Event('change'));
                }
            }
        });
    }
}">
    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <h2 class="text-lg font-black text-slate-900">{{ __('Borrowers List') }}</h2>
            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-50 text-[rgb(0,102,254)] border border-blue-200">
                {{ $borrowers->total() }} {{ __('Borrowers') }}
            </span>
        </div>
        <div class="flex items-center gap-3">
            <button type="button" 
                    @click="showCreateModal = true"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] text-white text-xs font-bold shadow-brand transition-all">
                <i data-lucide="user-plus" class="w-4 h-4"></i>
                <span>Sajili Mkopaji Mpya</span>
            </button>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <!-- 1. Total Borrowers Card -->
        <div class="relative overflow-hidden p-5 rounded-3xl bg-white border border-slate-200/90 shadow-sm hover:shadow-md transition-all">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Jumla ya Wakopaji</span>
                <div class="h-9 w-9 rounded-2xl bg-blue-50 border border-blue-100 flex items-center justify-center text-[rgb(0,102,254)] shadow-xs">
                    <i data-lucide="users" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-3 flex items-baseline gap-2">
                <span class="text-2xl font-black text-slate-900 tracking-tight">{{ number_format($totalBorrowersCount) }}</span>
                <span class="text-xs text-slate-500 font-semibold">Wakopaji</span>
            </div>
            <div class="mt-2 pt-2 border-t border-slate-100 flex items-center justify-between text-[11px]">
                @if($isFiltered)
                    <span class="inline-flex items-center gap-1 font-semibold text-[rgb(0,102,254)]">
                        <i data-lucide="filter" class="w-3 h-3"></i> Orodha Iliyochujwa
                    </span>
                    <span class="text-slate-400">Yote: {{ $overallBorrowersCount }}</span>
                @else
                    <span class="text-slate-500 font-medium">Wakopaji Waliosajiliwa</span>
                    <span class="font-bold text-emerald-600">Hai & Tayari</span>
                @endif
            </div>
        </div>

        <!-- 2. Total Active Loans Card -->
        <div class="relative overflow-hidden p-5 rounded-3xl bg-white border border-slate-200/90 shadow-sm hover:shadow-md transition-all">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Mikopo Iliyokopwa</span>
                <div class="h-9 w-9 rounded-2xl bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-600 shadow-xs">
                    <i data-lucide="hand-coins" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-3 flex items-baseline gap-2">
                <span class="text-2xl font-black text-emerald-600 tracking-tight">TZS {{ number_format($borrowers->sum('total_borrowed')) }}</span>
            </div>
            <div class="mt-2 pt-2 border-t border-slate-100 flex items-center justify-between text-[11px]">
                <span class="text-slate-500 font-medium">Kiasi Kilicholipwa</span>
                <span class="font-bold text-emerald-600">TZS {{ number_format($borrowers->sum('total_paid')) }}</span>
            </div>
        </div>

        <!-- 3. Outstanding Balance Card -->
        <div class="relative overflow-hidden p-5 rounded-3xl bg-white border border-slate-200/90 shadow-sm hover:shadow-md transition-all">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Salio Linalodaiwa</span>
                <div class="h-9 w-9 rounded-2xl bg-amber-50 border border-amber-100 flex items-center justify-center text-amber-600 shadow-xs">
                    <i data-lucide="clock" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="mt-3 flex items-baseline gap-2">
                <span class="text-2xl font-black text-amber-700 tracking-tight">TZS {{ number_format($borrowers->sum('total_balance')) }}</span>
            </div>
            <div class="mt-2 pt-2 border-t border-slate-100 flex items-center justify-between text-[11px]">
                <span class="text-slate-500 font-medium">Baki Inayosubiriwa</span>
                <span class="font-bold text-amber-700">Madeni Yasiyolipwa</span>
            </div>
        </div>
    </div>

    <!-- Search & Filter Bar -->
    <div class="p-4 rounded-2xl bg-white border border-slate-200/90 shadow-sm">
        <form method="GET" action="{{ route('borrowers.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <div class="relative">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Tafuta mkopaji kwa jina, simu, NIDA..."
                       class="w-full pl-10 pr-4 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 placeholder-slate-400 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
            </div>

            <div>
                <select name="status" class="no-search w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium" onchange="this.form.submit()">
                    <option value="">{{ __('Status') }}: {{ __('All') ?? 'Zote' }}</option>
                    <option value="Active" {{ request('status') == 'Active' ? 'selected' : '' }}>Active (Inafanya kazi)</option>
                    <option value="Blacklisted" {{ request('status') == 'Blacklisted' ? 'selected' : '' }}>Blacklisted (Amezuiliwa)</option>
                    <option value="Inactive" {{ request('status') == 'Inactive' ? 'selected' : '' }}>Inactive (Haifanyi kazi)</option>
                </select>
            </div>

            <div>
                <select name="per_page" class="no-search w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium" onchange="this.form.submit()">
                    <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>Onyesha 10 kwa ukurasa</option>
                    <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>Onyesha 25 kwa ukurasa</option>
                    <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>Onyesha 50 kwa ukurasa</option>
                    <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>Onyesha 100 kwa ukurasa</option>
                </select>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="flex-1 px-4 py-2 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] text-white text-xs font-bold transition-all shadow-sm">
                    {{ __('Filter') ?? 'Chuja' }}
                </button>
                @if(request()->hasAny(['search', 'status', 'per_page']))
                    <a href="{{ route('borrowers.index') }}" class="px-3 py-2 rounded-xl bg-slate-100 text-slate-600 hover:text-slate-900 border border-slate-200 text-xs flex items-center justify-center font-medium" title="Rejesha Chujio">
                        <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Borrowers Data Table -->
    <div class="rounded-3xl bg-white border border-slate-200/90 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700">
                <thead class="uppercase bg-slate-50 text-slate-500 border-b border-slate-200 text-[11px] font-bold">
                    <tr>
                        <th class="px-5 py-3.5">Mkopaji</th>
                        <th class="px-5 py-3.5">Mawasiliano</th>
                        <th class="px-5 py-3.5">Kitambulisho (NIDA)</th>
                        <th class="px-5 py-3.5 text-center">Mikopo</th>
                        <th class="px-5 py-3.5 text-right">{{ __('Total Amount') }}</th>
                        <th class="px-5 py-3.5 text-right">{{ __('Amount Paid') }}</th>
                        <th class="px-5 py-3.5 text-right">{{ __('Remaining Balance') }}</th>
                        <th class="px-5 py-3.5 text-center">{{ __('Status') }}</th>
                        <th class="px-5 py-3.5 text-right">{{ __('Action') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($borrowers as $borrower)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <!-- Borrower Name & Avatar -->
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="h-10 w-10 rounded-xl bg-blue-50 border border-blue-200 flex items-center justify-center font-black text-[rgb(0,102,254)] text-xs uppercase shrink-0 shadow-xs">
                                        {{ substr($borrower->full_name, 0, 2) }}
                                    </div>
                                    <div>
                                        <a href="{{ route('borrowers.show', $borrower) }}" class="font-bold text-slate-900 hover:text-[rgb(0,102,254)] text-sm block">
                                            {{ $borrower->full_name }}
                                        </a>
                                        <div class="text-[10px] text-slate-400 font-medium">Alisajiliwa {{ $borrower->created_at ? $borrower->created_at->format('d/m/Y') : '-' }}</div>
                                    </div>
                                </div>
                            </td>

                            <!-- Contact Info -->
                            <td class="px-5 py-4">
                                <a href="tel:{{ $borrower->phone_number }}" class="font-semibold text-slate-800 hover:text-[rgb(0,102,254)] flex items-center gap-1">
                                    <i data-lucide="phone" class="w-3.5 h-3.5 text-slate-400"></i>
                                    <span>{{ $borrower->phone_number }}</span>
                                </a>
                                @if($borrower->email)
                                    <div class="text-[11px] text-slate-500 truncate max-w-[160px]">{{ $borrower->email }}</div>
                                @endif
                                @if($borrower->physical_address)
                                    <div class="text-[10px] text-slate-400 truncate max-w-[160px]">{{ $borrower->physical_address }}</div>
                                @endif
                            </td>

                            <!-- NIDA / NIN -->
                            <td class="px-5 py-4">
                                @if($borrower->national_id_nin)
                                    <span class="font-mono text-xs font-bold text-slate-800 bg-slate-100 px-2 py-1 rounded-lg border border-slate-200/80">
                                        {{ $borrower->national_id_nin }}
                                    </span>
                                @else
                                    <span class="text-slate-400 text-[11px] italic">Bila NIDA</span>
                                @endif
                            </td>

                            <!-- Loans Count -->
                            <td class="px-5 py-4 text-center">
                                <div class="inline-flex items-center gap-1.5">
                                    @if($borrower->active_loans_count > 0)
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                            {{ $borrower->active_loans_count }} Hai
                                        </span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                            0 Hai
                                        </span>
                                    @endif
                                    <span class="text-[11px] text-slate-400">({{ $borrower->total_loans_count }} Yote)</span>
                                </div>
                            </td>

                            <!-- Total Borrowed Amount -->
                            <td class="px-5 py-4 text-right font-semibold text-slate-800">
                                TZS {{ number_format($borrower->total_borrowed ?? 0) }}
                            </td>

                            <!-- Amount Paid -->
                            <td class="px-5 py-4 text-right text-emerald-600 font-bold">
                                TZS {{ number_format($borrower->total_paid ?? 0) }}
                            </td>

                            <!-- Remaining Balance -->
                            <td class="px-5 py-4 text-right font-black {{ ($borrower->total_balance ?? 0) > 0 ? 'text-amber-700' : 'text-slate-400' }}">
                                TZS {{ number_format($borrower->total_balance ?? 0) }}
                            </td>

                            <!-- Status -->
                            <td class="px-5 py-4 text-center">
                                @if($borrower->status === 'Active')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        Active
                                    </span>
                                @elseif($borrower->status === 'Blacklisted')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                        Blacklisted
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                        {{ $borrower->status }}
                                    </span>
                                @endif
                            </td>

                            <!-- Actions -->
                            <td class="px-5 py-4 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ route('borrowers.show', $borrower) }}" 
                                       title="Tazama Taarifa"
                                       class="p-1.5 rounded-lg bg-blue-50 text-[rgb(0,102,254)] hover:bg-[rgb(0,102,254)] hover:text-white transition-colors">
                                        <i data-lucide="eye" class="w-4 h-4"></i>
                                    </a>
                                    <button type="button" 
                                            @click="openLoanModal({{ $borrower->id }})"
                                            title="Sajili Mkopo Mpya"
                                            class="p-1.5 rounded-lg bg-amber-50 text-amber-700 hover:bg-amber-600 hover:text-white transition-colors">
                                        <i data-lucide="plus-circle" class="w-4 h-4"></i>
                                    </button>
                                    <button type="button"
                                            @click="openEditModal({{ Js::from($borrower->only(['id','full_name','phone_number','email','national_id_nin','physical_address','guarantor_name','guarantor_phone','status','notes'])) }})"
                                            title="Hariri Taarifa"
                                            class="p-1.5 rounded-lg bg-slate-100 text-slate-600 hover:bg-slate-200 hover:text-slate-900 transition-colors">
                                        <i data-lucide="edit-3" class="w-4 h-4"></i>
                                    </button>
                                    <form method="POST" action="{{ route('borrowers.destroy', $borrower) }}" class="inline" onsubmit="return confirm('Je, una uhakika unataka kumfuta mkopaji huyu? Taarifa zote zitaondolewa.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                title="Futa Mkopaji"
                                                class="p-1.5 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white transition-colors">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-5 py-12 text-center text-slate-400 text-xs">
                                <div class="max-w-xs mx-auto space-y-2">
                                    <div class="h-12 w-12 rounded-2xl bg-slate-100 flex items-center justify-center mx-auto text-slate-400">
                                        <i data-lucide="users" class="w-6 h-6"></i>
                                    </div>
                                    <p class="font-semibold text-slate-600">Hakuna wakopaji walioonekana.</p>
                                    <p class="text-[11px] text-slate-400">Jaribu kubadilisha vigezo vya utafutaji au sajili mkopaji mpya.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Table Pagination Footer -->
        <div class="p-4 border-t border-slate-100 bg-slate-50/60 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500">
            <div>
                @if($borrowers->total() > 0)
                    Inaonyesha <span class="font-bold text-slate-800">{{ $borrowers->firstItem() }}</span> hadi <span class="font-bold text-slate-800">{{ $borrowers->lastItem() }}</span> kati ya rekodi <span class="font-bold text-slate-800">{{ $borrowers->total() }}</span>
                @else
                    Hakuna rekodi zilizopatikana
                @endif
            </div>
            <div>
                {{ $borrowers->links() }}
            </div>
        </div>
    </div>
    <!-- Register Borrower Modal -->
    <div x-show="showCreateModal" 
         x-cloak 
         class="fixed inset-0 z-50 overflow-y-auto"
         @keydown.escape.window="showCreateModal = false"
         style="display: none;">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity"
             x-show="showCreateModal"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="showCreateModal = false"></div>

        <!-- Modal Body Container -->
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative w-full max-w-2xl bg-white rounded-3xl shadow-2xl border border-slate-200/80 overflow-hidden transform transition-all"
                 x-show="showCreateModal"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95">
                
                <!-- Modal Header -->
                <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="h-9 w-9 rounded-xl bg-blue-50 border border-blue-200 flex items-center justify-center text-[rgb(0,102,254)]">
                            <i data-lucide="user-plus" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h3 class="text-base font-black text-slate-900">Sajili Mkopaji Mpya</h3>
                            <p class="text-xs text-slate-500 font-medium">Weka taarifa za mawasiliano, NIDA na mdhamini</p>
                        </div>
                    </div>
                    <button type="button" @click="showCreateModal = false" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100 transition-colors">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                <!-- Modal Form Content -->
                <form method="POST" action="{{ route('borrowers.store') }}" class="p-6 space-y-4">
                    @csrf
                    
                    @if($errors->any())
                        <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs space-y-1">
                            <div class="font-bold flex items-center gap-1.5">
                                <i data-lucide="alert-circle" class="w-4 h-4"></i>
                                <span>Tafadhali rekebisha makosa yafuatayo:</span>
                            </div>
                            <ul class="list-disc list-inside space-y-0.5 text-[11px] pl-1">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="space-y-1.5 sm:col-span-2">
                            <label for="modal_full_name" class="block text-xs font-bold text-slate-700">Jina Kamili la Mkopaji <span class="text-rose-500">*</span></label>
                            <input type="text" name="full_name" id="modal_full_name" value="{{ old('full_name') }}" required
                                   class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                        </div>

                        <div class="space-y-1.5">
                            <label for="modal_phone_number" class="block text-xs font-bold text-slate-700">Nambari ya Simu (Kwa SMS) <span class="text-rose-500">*</span></label>
                            <input type="text" name="phone_number" id="modal_phone_number" value="{{ old('phone_number') }}" required placeholder="Mfano: 0712345678"
                                   class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                        </div>

                        <div class="space-y-1.5">
                            <label for="modal_email" class="block text-xs font-bold text-slate-700">Barua Pepe (Email)</label>
                            <input type="email" name="email" id="modal_email" value="{{ old('email') }}" placeholder="mkopaji@gmail.com"
                                   class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                        </div>

                        <div class="space-y-1.5">
                            <label for="modal_national_id_nin" class="block text-xs font-bold text-slate-700">Nambari ya NIDA / Kitambulisho</label>
                            <input type="text" name="national_id_nin" id="modal_national_id_nin" value="{{ old('national_id_nin') }}"
                                   class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                        </div>

                        <div class="space-y-1.5">
                            <label for="modal_status" class="block text-xs font-bold text-slate-700">Hali ya Mkopaji <span class="text-rose-500">*</span></label>
                            <select name="status" id="modal_status" required class="no-search w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                                <option value="Active" {{ old('status', 'Active') == 'Active' ? 'selected' : '' }}>Hai (Active)</option>
                                <option value="Inactive" {{ old('status') == 'Inactive' ? 'selected' : '' }}>Haitumiki (Inactive)</option>
                                <option value="Blacklisted" {{ old('status') == 'Blacklisted' ? 'selected' : '' }}>Amepigwa Marufuku (Blacklisted)</option>
                            </select>
                        </div>

                        <div class="space-y-1.5 sm:col-span-2">
                            <label for="modal_physical_address" class="block text-xs font-bold text-slate-700">Anwani ya Makazi / Mahali Anapopatikana</label>
                            <input type="text" name="physical_address" id="modal_physical_address" value="{{ old('physical_address') }}"
                                   class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                        </div>

                        <div class="space-y-1.5">
                            <label for="modal_guarantor_name" class="block text-xs font-bold text-slate-700">Jina la Mdhamini (Guarantor)</label>
                            <input type="text" name="guarantor_name" id="modal_guarantor_name" value="{{ old('guarantor_name') }}"
                                   class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                        </div>

                        <div class="space-y-1.5">
                            <label for="modal_guarantor_phone" class="block text-xs font-bold text-slate-700">Simu ya Mdhamini</label>
                            <input type="text" name="guarantor_phone" id="modal_guarantor_phone" value="{{ old('guarantor_phone') }}"
                                   class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                        </div>

                        <div class="space-y-1.5 sm:col-span-2">
                            <label for="modal_notes" class="block text-xs font-bold text-slate-700">Maelezo ya Ziada / Vidokezo</label>
                            <textarea name="notes" id="modal_notes" rows="2"
                                      class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">{{ old('notes') }}</textarea>
                        </div>
                    </div>

                    <!-- Modal Footer -->
                    <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                        <button type="button" @click="showCreateModal = false" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-colors">
                            Ghairi
                        </button>
                        <button type="submit" class="px-6 py-2.5 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] text-white text-xs font-bold shadow-brand transition-all flex items-center gap-2">
                            <i data-lucide="check-circle" class="w-4 h-4"></i>
                            <span>Hifadhi Mkopaji</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- ===================== REGISTER LOAN MODAL ===================== -->
    <div
        x-show="showRegisterLoanModal"
        x-cloak
        class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto pt-6 pb-10 px-4"
        @keydown.escape.window="showRegisterLoanModal = false"
        style="display: none;"
    >
        <!-- Backdrop -->
        <div
            class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm"
            @click="showRegisterLoanModal = false"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
        ></div>

        <!-- Modal Panel -->
        <div
            class="relative w-full max-w-3xl bg-white rounded-3xl shadow-2xl border border-slate-200/80"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95 translate-y-4"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-95 translate-y-4"
            x-data="{
                principal: '{{ number_format((float)old('principal_amount', 1000000)) }}',
                interest: '{{ old('interest_amount') ? number_format((float)old('interest_amount')) : '0' }}',
                totalPayable: '{{ number_format((float)old('total_payable_amount', 1000000)) }}',
                installments: {{ old('total_installments', 4) }},
                frequency: '{{ old('installment_frequency', 'Weekly') }}',
                get numPrincipal() { return parseFloat(this.principal.toString().replace(/,/g, '')) || 0; },
                get numInterest() { return parseFloat(this.interest.toString().replace(/,/g, '')) || 0; },
                get numTotalPayable() { return parseFloat(this.totalPayable.toString().replace(/,/g, '')) || 0; },
                updatePrincipal(val) {
                    this.principal = window.formatMoney ? window.formatMoney(val) : val;
                    this.totalPayable = window.formatMoney ? window.formatMoney(this.numPrincipal + this.numInterest) : (this.numPrincipal + this.numInterest);
                },
                updateInterest(val) {
                    this.interest = window.formatMoney ? window.formatMoney(val) : val;
                    this.totalPayable = window.formatMoney ? window.formatMoney(this.numPrincipal + this.numInterest) : (this.numPrincipal + this.numInterest);
                },
                updateTotalPayable(val) {
                    this.totalPayable = window.formatMoney ? window.formatMoney(val) : val;
                },
                get installmentAmount() {
                    return this.installments > 0 ? Math.round(this.numTotalPayable / this.installments) : 0;
                }
            }"
        >
            <!-- Modal Header -->
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 bg-slate-50 rounded-t-3xl">
                <div class="flex items-center gap-3">
                    <div class="h-9 w-9 rounded-xl bg-amber-50 border border-amber-200 flex items-center justify-center text-amber-600">
                        <i data-lucide="hand-coins" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-black text-slate-900">Sajili Mkopo Mpya</h3>
                        <p class="text-xs text-slate-500 font-medium">Weka taarifa za mkopo, kiasi, riba, na ratiba ya awamu</p>
                    </div>
                </div>
                <button type="button" @click="showRegisterLoanModal = false" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100 transition-colors">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <!-- Modal Body (scrollable) -->
            <div class="px-6 py-5 overflow-y-auto max-h-[75vh]">
                @if ($errors->any() && old('principal_amount'))
                    <div class="mb-4 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-xs text-rose-700 space-y-1">
                        <p class="font-bold">Kuna hitilafu:</p>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form id="register-loan-form-borrowers-page" method="POST" action="{{ route('custom-loans.store') }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <!-- Section 1: Borrower Selection -->
                    <div class="space-y-4">
                        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                            <h4 class="text-sm font-extrabold uppercase tracking-wider text-[rgb(0,102,254)] flex items-center gap-2">
                                <i data-lucide="user-check" class="w-4 h-4"></i>
                                <span>1. {{ __('Borrower') }}</span>
                            </h4>
                        </div>

                        <div class="space-y-1.5">
                            <label for="modal_loan_borrower_id" class="block text-xs font-bold text-slate-700">Chagua Mkopaji <span class="text-rose-500">*</span></label>
                            <select name="borrower_id" id="modal_loan_borrower_id" required x-model="selectedBorrowerId"
                                    class="no-search w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                                <option value="">-- Chagua Mkopaji --</option>
                                @foreach($allBorrowers as $b)
                                    <option value="{{ $b->id }}">
                                        {{ $b->full_name }} ({{ $b->phone_number }}) - NIDA: {{ $b->national_id_nin ?: 'N/A' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Section 2: Loan Financials & Installments Plan -->
                    <div class="space-y-4 pt-2">
                        <div class="border-b border-slate-100 pb-3">
                            <h4 class="text-sm font-extrabold uppercase tracking-wider text-[rgb(0,102,254)] flex items-center gap-2">
                                <i data-lucide="calculator" class="w-4 h-4"></i>
                                <span>2. Kiasi, Riba & Mpango wa Awamu</span>
                            </h4>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                            <div class="space-y-1.5">
                                <label for="modal_loan_principal_amount" class="block text-xs font-bold text-slate-700">Kiasi cha Mkopo (TZS) <span class="text-rose-500">*</span></label>
                                <input type="text" inputmode="numeric" name="principal_amount" id="modal_loan_principal_amount" required
                                       :value="principal" @input="updatePrincipal($event.target.value)"
                                       class="money-input w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium"
                                       placeholder="1,000,000">
                            </div>

                            <div class="space-y-1.5">
                                <label for="modal_loan_interest_amount" class="block text-xs font-bold text-slate-700">Riba / Faida ya Ziada (TZS)</label>
                                <input type="text" inputmode="numeric" name="interest_amount" id="modal_loan_interest_amount"
                                       :value="interest" @input="updateInterest($event.target.value)"
                                       class="money-input w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium"
                                       placeholder="0">
                            </div>

                            <div class="space-y-1.5">
                                <label for="modal_loan_total_payable_amount" class="block text-xs font-bold text-slate-700">Jumla Inayotakiwa Kulipwa (TZS) <span class="text-rose-500">*</span></label>
                                <input type="text" inputmode="numeric" name="total_payable_amount" id="modal_loan_total_payable_amount" required
                                       :value="totalPayable" @input="updateTotalPayable($event.target.value)"
                                       class="money-input w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-bold"
                                       placeholder="1,000,000">
                            </div>

                            <div class="space-y-1.5">
                                <label for="modal_loan_installment_frequency" class="block text-xs font-bold text-slate-700">Mzunguko wa Kulipa Awamu <span class="text-rose-500">*</span></label>
                                <select name="installment_frequency" id="modal_loan_installment_frequency" required x-model="frequency"
                                        class="no-search w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                                    <option value="Daily">{{ __('Daily') }}</option>
                                    <option value="Weekly">{{ __('Weekly') }}</option>
                                    <option value="Bi-Weekly">{{ __('Bi-Weekly') }}</option>
                                    <option value="Monthly">{{ __('Monthly') }}</option>
                                    <option value="Lump Sum">{{ __('Lump Sum') }}</option>
                                </select>
                            </div>

                            <div class="space-y-1.5">
                                <label for="modal_loan_total_installments" class="block text-xs font-bold text-slate-700">Idadi ya Awamu za Kulipa <span class="text-rose-500">*</span></label>
                                <input type="number" min="1" max="100" name="total_installments" id="modal_loan_total_installments" required x-model="installments"
                                       class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                            </div>

                            <div class="space-y-1.5">
                                <label for="modal_loan_start_date" class="block text-xs font-bold text-slate-700">Tarehe ya Kuanza Mkopo <span class="text-rose-500">*</span></label>
                                <input type="date" name="start_date" id="modal_loan_start_date" required value="{{ old('start_date', date('Y-m-d')) }}"
                                       class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                            </div>

                            <div class="space-y-1.5">
                                <label for="modal_loan_maturity_date" class="block text-xs font-bold text-slate-700">Tarehe ya Mwisho (Maturity Date)</label>
                                <input type="date" name="maturity_date" id="modal_loan_maturity_date" value="{{ old('maturity_date') }}"
                                       class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                            </div>
                        </div>

                        <!-- Live Installment Preview -->
                        <div class="p-4 rounded-2xl bg-blue-50 border border-blue-200 text-slate-800 flex flex-col sm:flex-row items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <div class="h-10 w-10 rounded-xl bg-[rgb(0,102,254)] flex items-center justify-center text-white shrink-0 shadow-sm">
                                    <i data-lucide="sparkles" class="w-5 h-5"></i>
                                </div>
                                <div>
                                    <span class="text-xs font-bold text-[rgb(0,102,254)] uppercase tracking-wide">Makadirio ya Kila Awamu</span>
                                    <div class="text-xs text-slate-600">
                                        <span x-text="installments"></span> Awamu za <span class="font-bold text-slate-900" x-text="frequency"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-lg font-black text-[rgb(0,102,254)]">
                                    TZS <span x-text="Number(installmentAmount).toLocaleString()"></span>
                                </div>
                                <span class="text-[10px] text-slate-500 font-medium">kwa kila awamu</span>
                            </div>
                        </div>
                    </div>

                    <!-- Section 3: Notification Target -->
                    <div class="space-y-4 pt-2">
                        <div class="border-b border-slate-100 pb-3">
                            <h4 class="text-sm font-extrabold uppercase tracking-wider text-[rgb(0,102,254)] flex items-center gap-2">
                                <i data-lucide="bell" class="w-4 h-4"></i>
                                <span>3. {{ __('Notification Target') }}</span>
                            </h4>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <label class="p-4 rounded-2xl bg-slate-50 border border-slate-200 hover:border-blue-300 cursor-pointer transition-all flex items-center gap-3">
                                <input type="radio" name="notification_target" value="both" {{ old('notification_target', 'both') == 'both' ? 'checked' : '' }} class="text-[rgb(0,102,254)]">
                                <div>
                                    <span class="block text-xs font-bold text-slate-900">{{ __('Both (Lender & Borrower)') }}</span>
                                    <span class="block text-[11px] text-slate-500">Mkopeshaji & Mkopaji</span>
                                </div>
                            </label>

                            <label class="p-4 rounded-2xl bg-slate-50 border border-slate-200 hover:border-blue-300 cursor-pointer transition-all flex items-center gap-3">
                                <input type="radio" name="notification_target" value="lender_only" {{ old('notification_target') == 'lender_only' ? 'checked' : '' }} class="text-[rgb(0,102,254)]">
                                <div>
                                    <span class="block text-xs font-bold text-slate-900">{{ __('Lender Only') }}</span>
                                    <span class="block text-[11px] text-slate-500">Kwa ofisi tu</span>
                                </div>
                            </label>

                            <label class="p-4 rounded-2xl bg-slate-50 border border-slate-200 hover:border-blue-300 cursor-pointer transition-all flex items-center gap-3">
                                <input type="radio" name="notification_target" value="borrower_only" {{ old('notification_target') == 'borrower_only' ? 'checked' : '' }} class="text-[rgb(0,102,254)]">
                                <div>
                                    <span class="block text-xs font-bold text-slate-900">{{ __('Borrower Only') }}</span>
                                    <span class="block text-[11px] text-slate-500">Kwa mteja tu</span>
                                </div>
                            </label>
                        </div>
                    </div>

                </form>
            </div>

            <!-- Modal Footer -->
            <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/60 rounded-b-3xl flex items-center justify-end gap-3">
                <button type="button" @click="showRegisterLoanModal = false"
                        class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-colors">
                    {{ __('Cancel') }}
                </button>
                <button type="submit" form="register-loan-form-borrowers-page"
                        class="px-6 py-2.5 rounded-xl bg-[rgb(0,102,254)] hover:bg-[#0052cc] text-white text-xs font-bold shadow-brand transition-all flex items-center gap-2">
                    <i data-lucide="check-circle" class="w-4 h-4"></i>
                    <span>Sajili Deni & Tengeneza Ratiba</span>
                </button>
            </div>
        </div>
    </div>

    <!-- ===================== EDIT BORROWER MODAL ===================== -->
    <div x-show="showEditModal"
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto"
         @keydown.escape.window="showEditModal = false"
         style="display: none;">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity"
             x-show="showEditModal"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="showEditModal = false"></div>

        <!-- Modal Body Container -->
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative w-full max-w-2xl bg-white rounded-3xl shadow-2xl border border-slate-200/80 flex flex-col max-h-[90vh] transform transition-all"
                 x-show="showEditModal"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95">

                <!-- Modal Header (fixed) -->
                <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 flex items-center justify-between rounded-t-3xl shrink-0">
                    <div class="flex items-center gap-3">
                        <div class="h-9 w-9 rounded-xl bg-amber-50 border border-amber-200 flex items-center justify-center text-amber-600">
                            <i data-lucide="user-pen" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h3 class="text-base font-black text-slate-900">Hariri Mkopaji</h3>
                            <p class="text-xs text-slate-500 font-medium" x-text="editBorrower ? editBorrower.full_name : ''"></p>
                        </div>
                    </div>
                    <button type="button" @click="showEditModal = false" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100 transition-colors">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                <!-- Modal Form Content -->
                <template x-if="editBorrower">
                    <form method="POST" :action="`/borrowers/${editBorrower.id}`" class="flex flex-col flex-1 min-h-0">
                        @csrf
                        @method('PUT')

                        <!-- Scrollable fields -->
                        <div class="p-6 space-y-4 overflow-y-auto flex-1">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="space-y-1.5 sm:col-span-2">
                                    <label class="block text-xs font-bold text-slate-700">Jina Kamili la Mkopaji <span class="text-rose-500">*</span></label>
                                    <input type="text" name="full_name" required
                                           :value="editBorrower.full_name"
                                           class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                                </div>

                                <div class="space-y-1.5">
                                    <label class="block text-xs font-bold text-slate-700">Nambari ya Simu <span class="text-rose-500">*</span></label>
                                    <input type="text" name="phone_number" required placeholder="Mfano: 0712345678"
                                           :value="editBorrower.phone_number"
                                           class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                                </div>

                                <div class="space-y-1.5">
                                    <label class="block text-xs font-bold text-slate-700">Barua Pepe (Email)</label>
                                    <input type="email" name="email" placeholder="mkopaji@gmail.com"
                                           :value="editBorrower.email"
                                           class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                                </div>

                                <div class="space-y-1.5">
                                    <label class="block text-xs font-bold text-slate-700">Nambari ya NIDA / Kitambulisho</label>
                                    <input type="text" name="national_id_nin"
                                           :value="editBorrower.national_id_nin"
                                           class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                                </div>

                                <div class="space-y-1.5">
                                    <label class="block text-xs font-bold text-slate-700">Hali ya Mkopaji <span class="text-rose-500">*</span></label>
                                    <select name="status" required class="no-search w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium"
                                            x-init="$watch('editBorrower', val => { if(val) $el.value = val.status; })"
                                            @change.stop>
                                        <option value="Active">Hai (Active)</option>
                                        <option value="Inactive">Haitumiki (Inactive)</option>
                                        <option value="Blacklisted">Amepigwa Marufuku (Blacklisted)</option>
                                    </select>
                                </div>

                                <div class="space-y-1.5 sm:col-span-2">
                                    <label class="block text-xs font-bold text-slate-700">Anwani ya Makazi / Mahali Anapopatikana</label>
                                    <input type="text" name="physical_address"
                                           :value="editBorrower.physical_address"
                                           class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                                </div>

                                <div class="space-y-1.5">
                                    <label class="block text-xs font-bold text-slate-700">Jina la Mdhamini (Guarantor)</label>
                                    <input type="text" name="guarantor_name"
                                           :value="editBorrower.guarantor_name"
                                           class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                                </div>

                                <div class="space-y-1.5">
                                    <label class="block text-xs font-bold text-slate-700">Simu ya Mdhamini</label>
                                    <input type="text" name="guarantor_phone"
                                           :value="editBorrower.guarantor_phone"
                                           class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium">
                                </div>

                                <div class="space-y-1.5 sm:col-span-2">
                                    <label class="block text-xs font-bold text-slate-700">Maelezo ya Ziada / Vidokezo</label>
                                    <textarea name="notes" rows="2"
                                              x-text="editBorrower.notes"
                                              class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[rgb(0,102,254)] font-medium"></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Pinned Footer -->
                        <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/60 rounded-b-3xl flex items-center justify-end gap-3 shrink-0">
                            <button type="button" @click="showEditModal = false" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-colors">
                                Ghairi
                            </button>
                            <button type="submit" class="px-6 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold shadow-sm transition-all flex items-center gap-2">
                                <i data-lucide="save" class="w-4 h-4"></i>
                                <span>Hifadhi Mabadiliko</span>
                            </button>
                        </div>
                    </form>
                </template>
            </div>
        </div>
    </div>
</div>
@endsection

