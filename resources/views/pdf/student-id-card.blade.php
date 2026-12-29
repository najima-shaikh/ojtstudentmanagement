<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Student ID Card</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; }
        .card { width: 320px; border: 2px solid #4f46e5; border-radius: 10px; padding: 16px; margin: 20px auto; }
        .head { background: #4f46e5; color: #fff; padding: 8px; text-align: center; border-radius: 6px; margin-bottom: 12px; }
    </style>
</head>
<body>
<div class="card">
    <div class="head">
        <strong>{{ \App\Models\SchoolSetting::getValue('school_name', 'Chandneshwar Vidyalaya, Chandanapuri Sangamner') }}</strong><br>
        <small>STUDENT IDENTITY CARD ({{ $student->currentAcademicYear->name ?? '' }})</small>
    </div>
    <p><strong>Name:</strong> {{ $student->full_name }}</p>
    <p><strong>Student UID:</strong> {{ $student->student_uid }}</p>
    <p><strong>Class:</strong> {{ $student->currentClass->name ?? '' }} - {{ $student->currentDivision->name ?? '' }} (Roll {{ $student->roll_number }})</p>
    <p><strong>DOB:</strong> {{ $student->dob?->format('d M Y') }} | <strong>Blood:</strong> {{ $student->blood_group ?? 'N/A' }}</p>
    <div style="text-align:center; margin-top:12px;">
        <img src="data:image/svg+xml;base64,{{ $qrSvg }}" width="90" height="90">
    </div>
</div>
</body>
</html>
