<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Risiti ya Malipo - {{ $payment->receipt_number }}</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 11px; color: #1e293b; line-height: 1.5; margin: 0; padding: 25px; }
        .receipt-card { border: 2px dashed #0284c7; border-radius: 8px; padding: 20px; background: #ffffff; }
        .header { text-align: center; border-bottom: 1px solid #e2e8f0; padding-bottom: 12px; margin-bottom: 15px; }
        .company-name { font-size: 18px; font-weight: bold; color: #0f172a; text-transform: uppercase; }
        .company-info { font-size: 10px; color: #64748b; }
        .receipt-title { font-size: 14px; font-weight: bold; color: #0284c7; margin-top: 8px; text-transform: uppercase; letter-spacing: 1px; }
        .info-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .info-table td { padding: 6px 8px; font-size: 11px; }
        .amount-box { background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 6px; padding: 12px; text-align: center; margin: 15px 0; }
        .amount-value { font-size: 20px; font-weight: bold; color: #15803d; }
        .footer { text-align: center; font-size: 9px; color: #94a3b8; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="receipt-card">
        @php
            $business = $payment->loan->borrower?->business;
            $headerTitle = $business?->name ?: ($company->company_name === 'DebtTrack Management' ? 'AkiliCredit System' : $company->company_name);
            $headerPhone = $business?->phone ?: $company->phone;
            $headerEmail = $business?->email ?: $company->email;
            $headerDesc = $company->description === 'Supplier Debt & Customer Lending Management System'
                ? 'Creditor & Lending Management System'
                : $company->description;
        @endphp
        <div class="header">
            <div class="company-name">{{ $headerTitle }}</div>
            <div class="company-info">{{ $headerDesc }} | Simu: {{ $headerPhone }} | Email: {{ $headerEmail }}</div>
            <div class="receipt-title">RISITI YA MALIPO YA MKOPO (PAYMENT RECEIPT)</div>
            <div style="font-size: 10px; color: #64748b; margin-top: 3px;">
                Namba ya Risiti: <strong>{{ $payment->receipt_number }}</strong> | Tarehe: {{ $payment->payment_date->format('d/m/Y') }}
            </div>
        </div>

        <table class="info-table">
            <tr>
                <td style="width: 30%; color: #64748b;">Mkopaji / Mlipaji:</td>
                <td><strong style="font-size: 12px;">{{ $payment->loan->borrower->full_name }}</strong></td>
            </tr>
            <tr>
                <td style="color: #64748b;">Namba ya Simu:</td>
                <td>{{ $payment->loan->borrower->phone_number }}</td>
            </tr>
            <tr>
                <td style="color: #64748b;">Namba ya Mkopo (Loan Code):</td>
                <td><strong>{{ $payment->loan->loan_code }}</strong></td>
            </tr>
            <tr>
                <td style="color: #64748b;">Njia ya Malipo:</td>
                <td>{{ $payment->payment_method }} {{ $payment->reference_number ? "({$payment->reference_number})" : '' }}</td>
            </tr>
            <tr>
                <td style="color: #64748b;">Mpokeaji wa Malipo:</td>
                <td>{{ $payment->user?->name ?: 'Msimamizi' }}</td>
            </tr>
            <tr>
                <td style="color: #64748b;">Maelezo:</td>
                <td>{{ $payment->notes ?: 'Malipo ya awamu ya mkopo.' }}</td>
            </tr>
        </table>

        <!-- Amount Highlight -->
        <div class="amount-box">
            <div style="font-size: 10px; color: #166534; text-transform: uppercase; font-weight: bold;">Kiasi Kilicholipwa</div>
            <div class="amount-value">TZS {{ number_format($payment->amount) }}</div>
        </div>

        <table class="info-table" style="background: #f8fafc; border-radius: 4px;">
            <tr>
                <td style="color: #64748b;">Jumla ya Mkopo:</td>
                <td style="text-align: right;">TZS {{ number_format($payment->loan->total_payable_amount) }}</td>
            </tr>
            <tr>
                <td style="color: #64748b;">Jumla Iliyolipwa Hadi Sasa:</td>
                <td style="text-align: right; color: #16a34a; font-weight: bold;">TZS {{ number_format($payment->loan->total_paid_amount) }}</td>
            </tr>
            <tr>
                <td style="color: #64748b; font-weight: bold;">Salio Lililobakia:</td>
                <td style="text-align: right; color: #dc2626; font-weight: bold; font-size: 13px;">TZS {{ number_format($payment->loan->remaining_balance) }}</td>
            </tr>
        </table>

        <div class="footer">
            Asante kwa kufanya malipo. Risiti hii ni uthibitisho rasmi wa kielektroniki.
        </div>
    </div>
</body>
</html>
