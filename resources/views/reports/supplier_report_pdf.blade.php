<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Ripoti ya Madeni ya Wauzaji</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 11px; color: #1e293b; line-height: 1.4; margin: 0; padding: 20px; }
        .header { border-bottom: 2px solid #0284c7; padding-bottom: 12px; margin-bottom: 15px; }
        .company-name { font-size: 18px; font-weight: bold; color: #0f172a; text-transform: uppercase; }
        .company-info { font-size: 10px; color: #475569; }
        .report-title { font-size: 14px; font-weight: bold; color: #0284c7; margin-top: 10px; text-transform: uppercase; }
        .summary-box { background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 10px; margin-bottom: 15px; }
        .summary-table { width: 100%; border-collapse: collapse; }
        .summary-table td { padding: 4px 8px; font-size: 11px; }
        .table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 10px; }
        .table th { background-color: #0f172a; color: white; padding: 6px 8px; text-align: left; font-weight: bold; }
        .table td { padding: 6px 8px; border-bottom: 1px solid #e2e8f0; }
        .table tr:nth-child(even) { background-color: #f8fafc; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .badge { padding: 2px 6px; border-radius: 4px; font-size: 9px; font-weight: bold; }
        .badge-normal { background: #dcfce7; color: #166534; }
        .badge-coming { background: #dbeafe; color: #1e40af; }
        .badge-overdue { background: #fef3c7; color: #92400e; }
        .badge-critical { background: #fee2e2; color: #991b1b; }
        .footer { margin-top: 30px; border-top: 1px solid #e2e8f0; padding-top: 8px; font-size: 9px; color: #64748b; text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <div class="company-name">{{ $company->company_name }}</div>
        <div class="company-info">
            {{ $company->description }} | Simu: {{ $company->phone }} | Email: {{ $company->email }} | {{ $company->address }}
        </div>
        <div class="report-title">
            Ripoti ya Madeni ya Wauzaji ({{ strtoupper($type) }}) - {{ $selectedSupplier ? $selectedSupplier->company : 'Wauzaji Wote' }}
        </div>
        <div style="font-size: 10px; color: #64748b;">
            Kipindi: {{ $startDate->format('d/m/Y') }} mpaka {{ $endDate->format('d/m/Y') }} | Tarehe ya Uzalishaji: {{ date('d/m/Y H:i') }}
        </div>
    </div>

    <!-- Financial Summary Box -->
    <div class="summary-box">
        <table class="summary-table">
            <tr>
                <td><strong>Jumla ya Ankara:</strong> TZS {{ number_format($totalDebt) }}</td>
                <td><strong>Jumla Iliyolipwa:</strong> <span style="color: #16a34a; font-weight: bold;">TZS {{ number_format($totalPaid) }}</span></td>
                <td><strong>Salio Linalodaiwa:</strong> <span style="color: #dc2626; font-weight: bold;">TZS {{ number_format($totalRemain) }}</span></td>
            </tr>
        </table>
    </div>

    <!-- Invoices List -->
    <table class="table">
        <thead>
            <tr>
                <th>SN</th>
                <th>Ankara #</th>
                <th>Muuzaji</th>
                <th>Tarehe</th>
                <th>Ukomo</th>
                <th class="text-right">Kiasi</th>
                <th class="text-right">Salio</th>
                <th class="text-center">Hali</th>
            </tr>
        </thead>
        <tbody>
            @forelse($debts as $index => $debt)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><strong>{{ $debt->invoice_number }}</strong></td>
                    <td>{{ $debt->supplier->company }}</td>
                    <td>{{ $debt->invoice_date->format('d/m/Y') }}</td>
                    <td>{{ $debt->deadline_date->format('d/m/Y') }}</td>
                    <td class="text-right">TZS {{ number_format($debt->total_amount) }}</td>
                    <td class="text-right" style="font-weight: bold; color: #dc2626;">TZS {{ number_format($debt->remaining_amount) }}</td>
                    <td class="text-center">
                        <span class="badge badge-{{ strtolower($debt->urgency_status) }}">
                            {{ $debt->urgency_status }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center" style="padding: 20px;">Hakuna ankara zilizopatikana kwenye kipindi hiki.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Ripoti hii imezalishwa kiotomatiki na mfumo wa DebtTrack & Lending Control System tarehe {{ date('d/m/Y H:i:s') }}.
    </div>
</body>
</html>
