<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Official Certificate</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 13px; line-height: 1.6; color: #1e293b; }
        .border { border: 4px double #312e81; padding: 30px; }
        h1 { text-align: center; color: #312e81; margin-bottom: 4px; }
        h2 { text-align: center; text-transform: uppercase; font-size: 16px; margin-top: 0; }
    </style>
</head>
<body>
<div class="border">
    <h1>{{ \App\Models\SchoolSetting::getValue('school_name', 'Chandneshwar Vidyalaya, Chandanapuri Sangamner') }}</h1>
    <h2>{{ strtoupper($certificate->certificate_type) }} CERTIFICATE</h2>
    <p><strong>Certificate No:</strong> {{ $certificate->certificate_number }} &nbsp;&nbsp; <strong>Date:</strong> {{ $certificate->issued_date?->format('d M Y') }}</p>
    <p style="margin-top:20px;">
        This is to certify that <strong>{{ $certificate->student->full_name }}</strong>
        (Student UID: <strong>{{ $certificate->student->student_uid }}</strong>, Admission No: <strong>{{ $certificate->student->admission_number }}</strong>)
        is a bonafide student of this institution, studying in <strong>{{ $certificate->student->currentClass->name ?? '' }} {{ $certificate->student->currentDivision->name ?? '' }}</strong>
        during the academic year <strong>{{ $certificate->student->currentAcademicYear->name ?? '' }}</strong>.
    </p>
    @if($certificate->purpose)
        <p><strong>Purpose:</strong> {{ $certificate->purpose }}</p>
    @endif
    <div style="margin-top:35px; display:flex; justify-content:space-between;">
        <img src="data:image/svg+xml;base64,{{ $qrSvg }}" width="80" height="80">
        <p style="text-align:right; margin-top:40px;">_______________________<br>Principal Signature & Seal</p>
    </div>
</div>
</body>
</html>
