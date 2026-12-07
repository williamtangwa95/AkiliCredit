<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="utf-8">
    <title>Ripoti ya Historia ya Malipo</title>
    <style>
        body {
            font-family: DejaVu Sans, Arial, Helvetica, sans-serif;
            font-size: 10.5px;
            color: #1e293b;
            line-height: 1.4;
            margin: 0;
            padding: 16px;
        }
        .header-table {
            width: 100%;
            border-bottom: 2px solid #059669;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }
        .brand-name {
            font-size: 17px;
            font-weight: bold;
            color: #059669;
            margin: 0;
        }
        .doc-title {
            font-size: 13px;
            font-weight: bold;
            color: #0f172a;
            margin: 2px 0 0 0;
        }
        .muted { color: #64748b; font-size: 9.5px; }
        table.summary {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }
        table.summary td {
            border: 1px solid #cbd5e1;
            padding: 8px 10px;
            background-color: #f8fafc;
            width: 33.33%;
        }
        table.grid {
            width: 100%;
            border-collapse: collapse;
        }
        table.grid th, table.grid td {
            border: 1px solid #cbd5e1;
            padding: 6px 7px;
            vertical-align: top;
        }
        table.grid th {
            background-color: #f1f5f9;
            color: #334155;
            font-weight: bold;
            font-size: 9.5px;
            text-transform: uppercase;
            text-align: left;
        }
        table.grid tfoot td {
            background-color: #ecfdf5;
            font-weight: bold;
            color: #065f46;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .bold { font-weight: bold; }
        .text-green { color: #059669; }
        .footer {
            margin-top: 16px;
            border-top: 1px solid #e2e8f0;
            padding-top: 8px;
            font-size: 9px;
            color: #64748b;
            text-align: center;
        }
    </style>
</head>
<body>
    <table class="header-table" cellpadding="0" cellspacing="0">
        <tr>
            <td style="width: 65%; border: none;">
                <p class="brand-name">{{ $businessName }}</p>
                <p class="doc-title">RIPOTI YA HISTORIA YA MALIPO YALIYOPOKELEWA</p>
                <span class="muted">
                    Kikundi: <strong>{{ $selectedGroup ? $selectedGroup->name : 'Vikundi Vyote' }}</strong>
                    &bull; Njia: <strong>{{ $paymentMethod && $paymentMethod !== 'all' ? $paymentMethod : 'Zote' }}</strong>
                    @if($startDate && $endDate)
                        &bull; Kipindi: <strong>{{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</strong>
                    @endif
                </span>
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

    <table class="summary">
        <tr>
            <td>
                <div class="muted">Jumla Iliyopokelewa</div>
                <div class="bold text-green" style="font-size: 13px;">TZS {{ number_format($totalAmount) }}</div>
            </td>
            <td>
                <div class="muted">Malipo ya Taslimu (Cash)</div>
                <div class="bold" style="font-size: 13px;">TZS {{ number_format($cashAmount) }}</div>
            </td>
            <td>
                <div class="muted">Benki &amp; Mitandao ya Simu</div>
                <div class="bold" style="font-size: 13px;">TZS {{ number_format($digitalAmount) }}</div>
            </td>
        </tr>
    </table>

    <table class="grid">
        <thead>
            <tr>
                <th style="width: 5%;">SN</th>
                <th style="width: 17%;">Namba ya Risiti</th>
                <th style="width: 14%;">Mkopo #</th>
                <th style="width: 22%;">Mkopaji &amp; Kikundi</th>
                <th style="width: 11%;">Tarehe</th>
                <th style="width: 11%;">Njia</th>
                <th style="width: 10%;">Muamala</th>
                <th class="text-right" style="width: 10%;">Kiasi (TZS)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($payments as $idx => $p)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td class="bold">{{ $p->receipt_number }}</td>
                    <td>{{ $p->loan?->loan_code ?: '-' }}</td>
                    <td>
                        <div class="bold">{{ $p->loan?->borrower?->full_name ?: '-' }}</div>
                        <div class="muted">{{ $p->loan?->borrower?->group?->name ?: '-' }}</div>
                    </td>
                    <td>{{ $p->payment_date->format('d/m/Y') }}</td>
                    <td>{{ $p->payment_method }}</td>
                    <td>{{ $p->reference_number ?: '-' }}</td>
                    <td class="text-right bold text-green">{{ number_format($p->amount) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center muted">Hakuna malipo yaliyopatikana kwa vigezo hivi.</td>
                </tr>
            @endforelse
        </tbody>
        @if($payments->count() > 0)
        <tfoot>
            <tr>
                <td colspan="7" class="text-right">JUMLA KUU ({{ $payments->count() }} Malipo)</td>
                <td class="text-right">TZS {{ number_format($totalAmount) }}</td>
            </tr>
        </tfoot>
        @endif
    </table>

    <div class="footer">
        Imetolewa na {{ $businessName }} kupitia AkiliCredit System &bull; {{ now()->format('d/m/Y H:i') }}
    </div>
</body>
</html>
