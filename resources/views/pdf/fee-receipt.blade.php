<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Fee Receipt</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1e293b; }
        .box { border: 2px solid #334155; padding: 20px; }
        h1 { margin: 0; font-size: 18px; color: #4f46e5; text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #cbd5e1; padding: 8px; text-align: left; }
    </style>
</head>
<body>
<div class="box">
    <h1>{{ \App\Models\SchoolSetting::getValue('school_name', 'Chandneshwar Vidyalaya, Chandanapuri Sangamner') }}</h1>
    <p style="text-align:center; margin-top:4px;">FEE PAYMENT RECEIPT</p>
    <table>
        <tr><td><strong>Receipt No:</strong> {{ $payment->receipt_number }}</td><td><strong>Date:</strong> {{ $payment->payment_date->format('d M Y') }}</td></tr>
        <tr><td><strong>Student:</strong> {{ $payment->student->full_name }} ({{ $payment->student->student_uid }})</td><td><strong>Class:</strong> {{ $payment->student->currentClass->name ?? '' }} {{ $payment->student->currentDivision->name ?? '' }}</td></tr>
        <tr><td><strong>Fee Head:</strong> {{ $payment->studentFee->feeStructure->title ?? 'School Fee' }}</td><td><strong>Method:</strong> {{ strtoupper($payment->payment_method) }}</td></tr>
        <tr><td colspan="2" style="font-size:15px;"><strong>Amount Paid:</strong> INR {{ number_format($payment->amount, 2) }}</td></tr>
    </table>
    <p style="margin-top:30px; text-align:right;">Authorized Signatory</p>
</div>
</body>
</html>
