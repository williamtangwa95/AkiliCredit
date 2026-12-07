<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Ripoti ya Mikopo ya Wateja</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 10px; color: #1e293b; line-height: 1.4; margin: 0; padding: 15px; }
        .header { border-bottom: 2px solid #d97706; padding-bottom: 10px; margin-bottom: 12px; }
        .company-name { font-size: 16px; font-weight: bold; color: #0f172a; text-transform: uppercase; }
        .company-info { font-size: 9px; color: #475569; }
        .report-title { font-size: 13px; font-weight: bold; color: #d97706; margin-top: 8px; text-transform: uppercase; }
        .summary-box { background-color: #fffbeb; border: 1px solid #fde68a; border-radius: 6px; padding: 8px; margin-bottom: 12px; }
        .summary-table { width: 100%; border-collapse: collapse; }
        .summary-table td { padding: 3px 6px; font-size: 10px; }
        .table { width: 100%; border-collapse: collapse; margin-top: 8px; font-size: 9px; }
        .table th { background-color: #0f172a; color: white; padding: 5px 6px; text-align: left; font-weight: bold; }
        .table td { padding: 5px 6px; border-bottom: 1px solid #e2e8f0; }
        .table tr:nth-child(even) { background-color: #f8fafc; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .badge { padding: 2px 5px; border-radius: 3px; font-size: 8px; font-weight: bold; }
        .badge-completed { background: #dcfce7; color: #166534; }
        .badge-active { background: #fef3c7; color: #92400e; }
        .footer { margin-top: 25px; border-top: 1px solid #e2e8f0; padding-top: 6px; font-size: 8px; color: #64748b; text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <div class="company-name">{{ $businessName ?? $company->company_name }}</div>
        <div class="company-info">
            {{ $company->description }} | Simu: {{ $company->phone }} | Email: {{ $company->email }} | {{ $company->address }}
        </div>
        <div class="report-title">
            Ripoti ya Mikopo, Vikundi na Makusanyo
            @if(!empty($selectedGroup))
                - Kikundi: {{ $selectedGroup->name }}
            @endif
        </div>
        <div style="font-size: 9px; color: #64748b;">
            @if(!empty($startDate) && !empty($endDate))
                Kipindi: {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }} |
            @endif
            Hali: {{ !empty($status) && $status !== 'all' ? $status : 'Yote' }} |
            Tarehe ya Uzalishaji: {{ date('d/m/Y H:i') }}
        </div>
    </div>

    <!-- Summary Box -->
    <div class="summary-box">
        <table class="summary-table">
            <tr>
                <td><strong>Jumla Iliyokopeshwa:</strong> TZS {{ number_format($totalDisbursed) }}</td>
                <td><strong>Jumla Iliyokusanywa:</strong> <span style="color: #16a34a; font-weight: bold;">TZS {{ number_format($totalCollected) }}</span></td>
                <td><strong>Salio Linalodaiwa:</strong> <span style="color: #d97706; font-weight: bold;">TZS {{ number_format($totalOutstanding) }}</span></td>
                <td><strong>Ada za Fomu:</strong> <span style="color: #0284c7; font-weight: bold;">TZS {{ number_format($totalApplicationFees ?? 0) }}</span></td>
            </tr>
        </table>
    </div>

    <!-- Table of Loans -->
    <table class="table">
        <thead>
            <tr>
                <th>SN</th>
                <th>Mkopo #</th>
                <th>Kikundi</th>
                <th>Mkopaji</th>
                <th>Mdhamini</th>
                <th>Muda & Awamu</th>
                <th class="text-right">Ada</th>
                <th class="text-right">Kiasi (Riba)</th>
                <th class="text-right">Kilicholipwa</th>
                <th class="text-right">Salio</th>
                <th class="text-center">Hali</th>
            </tr>
        </thead>
        <tbody>
            @foreach($loans as $index => $loan)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><strong>{{ $loan->loan_code }}</strong></td>
                    <td>{{ $loan->borrower?->group?->name ?: '-' }}</td>
                    <td>{{ $loan->borrower?->full_name ?: '-' }}<br><span style="color:#64748b;font-size:8px;">{{ $loan->borrower?->phone_number }}</span></td>
                    <td>{{ $loan->guarantor_name ?: ($loan->guarantorBorrower?->full_name ?: '-') }}</td>
                    <td>{{ $loan->total_installments }} ({{ $loan->installment_frequency }})<br><span style="color:#64748b;font-size:8px;">{{ $loan->start_date->format('d/m/Y') }} - {{ $loan->maturity_date->format('d/m/Y') }}</span></td>
                    <td class="text-right">TZS {{ number_format($loan->application_fee ?? 0) }}</td>
                    <td class="text-right">TZS {{ number_format($loan->total_payable_amount) }}<br><span style="color:#64748b;font-size:8px;">({{ number_format($loan->interest_rate ?? 20, 0) }}%)</span></td>
                    <td class="text-right" style="color: #16a34a; font-weight: bold;">TZS {{ number_format($loan->total_paid_amount) }}</td>
                    <td class="text-right" style="color: #d97706; font-weight: bold;">TZS {{ number_format($loan->remaining_balance) }}</td>
                    <td class="text-center">
                        <span class="badge badge-{{ strtolower($loan->status) }}">
                            {{ $loan->status }}
                        </span>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Ripoti hii imezalishwa na mfumo wa AkiliCredit System tarehe {{ date('d/m/Y H:i:s') }}.
    </div>
</body>
</html>
