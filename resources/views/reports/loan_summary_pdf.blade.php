@php
    $isWord = $isWord ?? false;
    $computedInterest = max(0, (float) $loan->total_payable_amount - (float) $loan->principal_amount);
    $progressPct = min(100, max(0, (float) $loan->progress_percentage));
@endphp
<!DOCTYPE html>
<html lang="sw" @if($isWord) xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:w="urn:schemas-microsoft-com:office:word" xmlns="http://www.w3.org/TR/REC-html40" @endif>
<head>
    <meta charset="utf-8">
    <title>Muhtasari wa Mkopo {{ $loan->loan_code }}</title>
    <style>
        body {
            font-family: DejaVu Sans, Arial, Helvetica, sans-serif;
            font-size: 11px;
            color: #1e293b;
            line-height: 1.45;
            margin: 0;
            padding: 18px;
        }
        .header-table {
            width: 100%;
            border-bottom: 2px solid #0066fe;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }
        .brand-name {
            font-size: 18px;
            font-weight: bold;
            color: #0066fe;
            margin: 0;
        }
        .doc-title {
            font-size: 14px;
            font-weight: bold;
            color: #0f172a;
            margin: 2px 0 0 0;
        }
        .muted {
            color: #64748b;
            font-size: 10px;
        }
        .section-title {
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            color: #0066fe;
            background-color: #eff6ff;
            border-left: 3px solid #0066fe;
            padding: 5px 8px;
            margin: 14px 0 8px 0;
        }
        table.grid {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        table.grid td, table.grid th {
            border: 1px solid #cbd5e1;
            padding: 6px 8px;
            vertical-align: top;
        }
        table.grid th {
            background-color: #f8fafc;
            color: #334155;
            font-weight: bold;
            text-align: left;
            font-size: 10px;
            text-transform: uppercase;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .bold { font-weight: bold; }
        .text-green { color: #059669; }
        .text-amber { color: #d97706; }
        .text-red { color: #dc2626; }
        .text-blue { color: #0066fe; }
        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 9px;
            font-weight: bold;
            background-color: #f1f5f9;
            color: #334155;
        }
        .badge-paid { background-color: #dcfce7; color: #166534; }
        .badge-partial { background-color: #fef3c7; color: #92400e; }
        .badge-pending { background-color: #f1f5f9; color: #475569; }
        .footer {
            margin-top: 20px;
            border-top: 1px solid #e2e8f0;
            padding-top: 8px;
            font-size: 9px;
            color: #64748b;
            text-align: center;
        }
    </style>
</head>
<body>

    {{-- Header --}}
    <table class="header-table" cellpadding="0" cellspacing="0">
        <tr>
            <td style="width: 65%; border: none;">
                <p class="brand-name">{{ $businessName }}</p>
                <p class="doc-title">MUHTASARI KAMILI WA MKOPO: #{{ $loan->loan_code }}</p>
                <span class="muted">Hali ya Mkopo: <strong>{{ $loan->status }}</strong> &bull; Kikundi: <strong>{{ $loan->borrower->group?->name ?: 'Hakuna' }}</strong></span>
            </td>
            <td style="width: 35%; text-align: right; border: none;">
                <span class="muted">Imetolewa Tarehe:</span><br>
                <strong>{{ now()->format('d/m/Y H:i') }}</strong><br>
                @if(!empty($company->phone))
                    <span class="muted">Simu: {{ $company->phone }}</span>
                @endif
            </td>
        </tr>
    </table>

    {{-- 1. Taarifa za Mkopaji & Dhamana --}}
    <div class="section-title">1. Taarifa za Mkopaji (KYC) &amp; Dhamana</div>
    <table class="grid">
        <tr>
            <th style="width: 22%;">Jina Kamili</th>
            <td style="width: 28%;" class="bold">{{ $loan->borrower->full_name }}</td>
            <th style="width: 22%;">Namba ya Simu</th>
            <td style="width: 28%;" class="bold">{{ $loan->borrower->phone_number }}</td>
        </tr>
        <tr>
            <th>NIDA / Kitambulisho</th>
            <td>{{ $loan->borrower->national_id_nin ?: 'Hakuna' }}</td>
            <th>Kikundi</th>
            <td class="bold text-blue">{{ $loan->borrower->group?->name ?: 'Hakuna' }}</td>
        </tr>
        <tr>
            <th>Anwani ya Makazi</th>
            <td>{{ $loan->borrower->physical_address ?: 'Hakuna' }}</td>
            <th>Dhamana ya Mkopo</th>
            <td class="bold">{{ $loan->collateral_description ?: ($loan->borrower->collateral_description ?: 'Haijawekwa') }}</td>
        </tr>
    </table>

    {{-- 2. Muhtasari wa Fedha --}}
    <div class="section-title">2. Muhtasari wa Fedha</div>
    <table class="grid">
        <tr>
            <th style="width: 25%;">Mkopo Halisi (Principal)</th>
            <td style="width: 25%;" class="text-right bold">TZS {{ number_format($loan->principal_amount) }}</td>
            <th style="width: 25%;">Jumla Iliyolipwa</th>
            <td style="width: 25%;" class="text-right bold text-green">TZS {{ number_format($loan->total_paid_amount) }}</td>
        </tr>
        <tr>
            <th>Riba ({{ number_format($loan->interest_rate ?? 20, 0) }}%)</th>
            <td class="text-right bold">TZS {{ number_format($computedInterest) }}</td>
            <th>Baki Inayodaiwa</th>
            <td class="text-right bold text-amber">TZS {{ number_format($loan->remaining_balance) }}</td>
        </tr>
        <tr>
            <th>Jumla ya Kulipwa</th>
            <td class="text-right bold text-blue">TZS {{ number_format($loan->total_payable_amount) }}</td>
            <th>Maendeleo ya Ulipaji</th>
            <td class="text-right bold">{{ number_format($progressPct, 0) }}%</td>
        </tr>
        <tr>
            <th>Ada ya Fomu</th>
            <td class="text-right bold">TZS {{ number_format($loan->application_fee ?? 0) }}</td>
            <th>Hali ya Ada ya Fomu</th>
            <td class="text-right bold">
                {{ $loan->application_fee_paid ? 'Imelipwa (' . ($loan->application_fee_payment_method ?: 'Cash') . ')' : 'Haijalipwa' }}
            </td>
        </tr>
    </table>

    {{-- 3. Mpango wa Marejesho & Mdhamini --}}
    <div class="section-title">3. Mpango wa Marejesho &amp; Mdhamini</div>
    <table class="grid">
        <tr>
            <th style="width: 22%;">Mzunguko / Awamu</th>
            <td style="width: 28%;">{{ $loan->installment_frequency }} ({{ $loan->total_installments }} Awamu)</td>
            <th style="width: 22%;">Jina la Mdhamini</th>
            <td style="width: 28%;" class="bold">{{ $loan->guarantor_name ?: ($loan->guarantorBorrower?->full_name ?: '-') }}</td>
        </tr>
        <tr>
            <th>Tarehe ya Kuanza</th>
            <td>{{ $loan->start_date->format('d/m/Y') }}</td>
            <th>Simu ya Mdhamini</th>
            <td>{{ $loan->guarantor_phone ?: ($loan->guarantorBorrower?->phone_number ?: '-') }}</td>
        </tr>
        <tr>
            <th>Tarehe ya Mwisho</th>
            <td class="bold">{{ $loan->maturity_date->format('d/m/Y') }}</td>
            <th>Kitambulisho cha Mdhamini</th>
            <td>{{ $loan->guarantor_id_number ?: ($loan->guarantorBorrower?->national_id_nin ?: '-') }}</td>
        </tr>
        <tr>
            <th>Dhamana ya Mdhamini</th>
            <td colspan="3">{{ $loan->guarantor_collateral ?: '-' }}</td>
        </tr>
    </table>

    {{-- 4. Ratiba Kamili ya Awamu --}}
    <div class="section-title">4. Ratiba Kamili ya Awamu (Installment Schedule)</div>
    <table class="grid">
        <thead>
            <tr>
                <th style="width: 7%;">SN</th>
                <th style="width: 15%;">Awamu #</th>
                <th style="width: 18%;">Tarehe ya Kulipa</th>
                <th class="text-right" style="width: 18%;">Kinachotakiwa</th>
                <th class="text-right" style="width: 16%;">Kilicholipwa</th>
                <th class="text-right" style="width: 14%;">Baki</th>
                <th class="text-center" style="width: 12%;">Hali</th>
            </tr>
        </thead>
        <tbody>
            @forelse($loan->installments as $idx => $inst)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td class="bold">Awamu #{{ $inst->installment_number }}</td>
                    <td>{{ $inst->due_date->format('d/m/Y') }}</td>
                    <td class="text-right">TZS {{ number_format($inst->amount_due) }}</td>
                    <td class="text-right text-green">TZS {{ number_format($inst->paid_amount) }}</td>
                    <td class="text-right text-amber bold">TZS {{ number_format($inst->remaining_amount) }}</td>
                    <td class="text-center">
                        <span class="badge {{ $inst->status === 'Paid' ? 'badge-paid' : ($inst->status === 'Partial' ? 'badge-partial' : 'badge-pending') }}">
                            {{ $inst->status }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center muted">Hakuna ratiba ya awamu iliyorekodiwa.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- 5. Historia ya Malipo Yaliyopokelewa --}}
    <div class="section-title">5. Historia ya Malipo Yaliyopokelewa</div>
    <table class="grid">
        <thead>
            <tr>
                <th style="width: 8%;">SN</th>
                <th style="width: 24%;">Risiti #</th>
                <th style="width: 20%;">Tarehe</th>
                <th style="width: 24%;">Njia ya Malipo</th>
                <th class="text-right" style="width: 24%;">Kiasi (TZS)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($loan->payments as $idx => $payment)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td class="bold">{{ $payment->receipt_number }}</td>
                    <td>{{ $payment->payment_date->format('d/m/Y') }}</td>
                    <td>{{ $payment->payment_method }}</td>
                    <td class="text-right bold text-green">TZS {{ number_format($payment->amount) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center muted">Hakuna malipo yaliyopokelewa bado.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Imetolewa na {{ $businessName }} kupitia mfumo wa AkiliCredit System &bull; {{ now()->format('d/m/Y H:i') }}
    </div>
</body>
</html>
