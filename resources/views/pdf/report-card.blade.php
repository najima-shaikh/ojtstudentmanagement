<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Report Card</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1e293b; }
        .header { text-align: center; border-bottom: 2px solid #4f46e5; padding-bottom: 10px; margin-bottom: 16px; }
        .header h1 { margin: 0; font-size: 20px; color: #312e81; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #cbd5e1; padding: 7px 10px; text-align: left; }
        th { background: #f1f5f9; font-weight: bold; }
        .summary { margin-top: 16px; padding: 10px; background: #f8fafc; border: 1px solid #e2e8f0; }
        .sigs { margin-top: 40px; width: 100%; }
        .sigs td { border: none; text-align: center; padding-top: 25px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ \App\Models\SchoolSetting::getValue('school_name', 'Chandneshwar Vidyalaya, Chandanapuri Sangamner') }}</h1>
        <p style="margin:4px 0 0;">OFFICIAL ACADEMIC REPORT CARD — {{ $reportCard->examination->name }}</p>
    </div>

    <table>
        <tr>
            <td><strong>Student Name:</strong> {{ $reportCard->student->full_name }}</td>
            <td><strong>Student UID:</strong> {{ $reportCard->student->student_uid }}</td>
        </tr>
        <tr>
            <td><strong>Class & Division:</strong> {{ $reportCard->schoolClass->name }} - {{ $reportCard->division->name }}</td>
            <td><strong>Roll Number:</strong> {{ $reportCard->student->roll_number }}</td>
        </tr>
        <tr>
            <td><strong>Academic Year:</strong> {{ $reportCard->academicYear->name }}</td>
            <td><strong>Attendance:</strong> {{ $reportCard->attendance_percentage }}%</td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th>Subject</th>
                <th>Max Marks</th>
                <th>Obtained Marks</th>
                <th>Percentage</th>
                <th>Grade</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($marks as $m)
            <tr>
                <td>{{ $m->examSubject->subject->name ?? '-' }}</td>
                <td>{{ $m->examSubject->max_marks ?? 100 }}</td>
                <td>{{ $m->total_marks }}</td>
                <td>{{ $m->percentage }}%</td>
                <td>{{ $m->grade }}</td>
                <td>{{ $m->is_passed ? 'PASS' : 'FAIL' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary">
        <strong>Total:</strong> {{ $reportCard->total_obtained_marks }} / {{ $reportCard->total_max_marks }} &nbsp;|&nbsp;
        <strong>Percentage:</strong> {{ $reportCard->percentage }}% &nbsp;|&nbsp;
        <strong>Grade:</strong> {{ $reportCard->grade }} &nbsp;|&nbsp;
        <strong>Class Rank:</strong> #{{ $reportCard->rank ?? '-' }} &nbsp;|&nbsp;
        <strong>Result:</strong> {{ strtoupper($reportCard->result_status) }}
        <p style="margin:8px 0 0;"><strong>Teacher Remarks:</strong> {{ $reportCard->teacher_remarks }}</p>
    </div>

    <table class="sigs">
        <tr>
            <td>_______________________<br>Class Teacher</td>
            <td>_______________________<br>Principal Signature</td>
        </tr>
    </table>
</body>
</html>
