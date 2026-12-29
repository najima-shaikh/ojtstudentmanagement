<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Timetable</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #1e293b; }
        h1 { text-align: center; color: #0c2340; margin: 0 0 4px; font-size: 18px; }
        p { text-align: center; margin: 0 0 12px; color: #475569; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #cbd5e1; padding: 6px; text-align: center; vertical-align: middle; }
        th { background: #0c2340; color: #fff; font-size: 10px; }
        .break { background: #fef3c7; font-weight: bold; color: #92400e; }
    </style>
</head>
<body>
    <h1>{{ \App\Models\SchoolSetting::getValue('school_name', 'Chandneshwar Vidyalaya, Chandanapuri Sangamner') }}</h1>
    <p>{{ $schoolClass->name }} — Division {{ $division->name ?? '' }} | Weekly Class Timetable</p>
    <table>
        <thead>
            <tr>
                <th>Period</th>
                @foreach($days as $day)
                    <th>{{ ucfirst($day) }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach($periods as $p)
            <tr>
                <td><strong>P{{ $p }}</strong><br>{{ $periodTimes[$p] ?? '' }}</td>
                @foreach($days as $day)
                    @php $slot = $matrix[$p][$day] ?? null; @endphp
                    @if($slot && $slot->is_break)
                        <td class="break">BREAK</td>
                    @elseif($slot)
                        <td><strong>{{ $slot->subject->name ?? '-' }}</strong><br>{{ $slot->teacher->full_name ?? '' }}</td>
                    @else
                        <td>-</td>
                    @endif
                @endforeach
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
