<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>School Summary Report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; }
        h1 { text-align: center; color: #312e81; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #cbd5e1; padding: 6px 8px; text-align: left; }
        th { background: #f1f5f9; }
    </style>
</head>
<body>
    <h1>{{ \App\Models\SchoolSetting::getValue('school_name', 'Chandneshwar Vidyalaya, Chandanapuri Sangamner') }} — {{ ucfirst($type) }} Report</h1>
    @if($type === 'fees')
        <table>
            <thead><tr><th>Receipt</th><th>Student</th><th>Fee</th><th>Amount (INR)</th><th>Date</th></tr></thead>
            <tbody>
                @foreach($payments as $p)
                <tr><td>{{ $p->receipt_number }}</td><td>{{ $p->student->full_name ?? '' }}</td><td>{{ $p->studentFee->feeStructure->title ?? '' }}</td><td>{{ number_format($p->amount, 2) }}</td><td>{{ $p->payment_date->format('d M Y') }}</td></tr>
                @endforeach
            </tbody>
        </table>
    @elseif($type === 'toppers')
        <table>
            <thead><tr><th>Rank</th><th>Student</th><th>Class</th><th>Exam</th><th>Percentage</th></tr></thead>
            <tbody>
                @foreach($toppers as $t)
                <tr><td>#{{ $t->rank }}</td><td>{{ $t->student->full_name ?? '' }}</td><td>{{ $t->schoolClass->name ?? '' }}</td><td>{{ $t->examination->name ?? '' }}</td><td>{{ $t->percentage }}%</td></tr>
                @endforeach
            </tbody>
        </table>
    @else
        <table>
            <thead><tr><th>UID</th><th>Name</th><th>Class</th><th>Gender</th><th>Status</th></tr></thead>
            <tbody>
                @foreach($students as $s)
                <tr><td>{{ $s->student_uid }}</td><td>{{ $s->full_name }}</td><td>{{ $s->currentClass->name ?? '' }} {{ $s->currentDivision->name ?? '' }}</td><td>{{ ucfirst($s->gender) }}</td><td>{{ ucfirst($s->status) }}</td></tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>
