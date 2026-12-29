<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\Examination;
use App\Models\FeeStructure;
use App\Models\GradingRule;
use App\Models\Homework;
use App\Models\Payment;
use App\Models\ReportCard;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\StudentFee;
use App\Models\StudyMaterial;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\Timetable;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ComprehensiveDummyDataSeeder extends Seeder
{
    public function run(): void
    {
        $year = AcademicYear::current();
        $classes = SchoolClass::with('divisions')->orderBy('numeric_level')->get();
        $subjects = Subject::whereIn('code', ['MATH-01', 'SCI-01', 'ENG-01', 'HIN-01', 'MAR-01', 'SST-01'])->orderBy('id')->get()->values();
        $teachers = Teacher::orderBy('teacher_code')->get()->values();
        $students = Student::with(['currentClass', 'currentDivision'])->orderBy('id')->get();
        $admin = User::where('email', 'admin@school.edu')->first() ?? User::first();
        $accountant = User::where('email', 'accountant@school.edu')->first() ?? $admin;
        $now = now();

        // ------------------------------------------------------------------
        // 1. ALL 18 CLASS-DIVISIONS TIMETABLE (Class 5th-10th x Div A,B,C)
        // ------------------------------------------------------------------
        $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'];
        $periods = [
            1 => ['09:00:00', '09:45:00', false],
            2 => ['09:45:00', '10:30:00', false],
            3 => ['10:30:00', '11:00:00', true],
            4 => ['11:00:00', '11:45:00', false],
            5 => ['11:45:00', '12:30:00', false],
            6 => ['12:30:00', '13:15:00', false],
        ];

        $ttRows = [];
        $divGlobalIdx = 0;
        $tCount = max(1, $teachers->count());
        $sCount = max(1, $subjects->count());

        foreach ($classes as $cls) {
            foreach ($cls->divisions as $di => $div) {
                $room = $div->room_number ?: ('R-' . $cls->numeric_level . '0' . ($di + 1));
                foreach ($days as $dIdx => $day) {
                    foreach ($periods as $p => [$stTime, $endTime, $isBreak]) {
                        $sub = $isBreak ? null : $subjects[($divGlobalIdx + $dIdx + $p) % $sCount];
                        // Spread across 30 teachers to minimize collisions across all 18 divisions
                        $teacherIdx = (($divGlobalIdx * 2) + $dIdx + $p) % $tCount;
                        $teacher = $isBreak ? null : $teachers[$teacherIdx];

                        $ttRows[] = [
                            'academic_year_id' => $year->id,
                            'school_class_id' => $cls->id,
                            'division_id' => $div->id,
                            'subject_id' => $sub?->id,
                            'teacher_id' => $teacher?->id,
                            'day_of_week' => $day,
                            'period_number' => $p,
                            'start_time' => $stTime,
                            'end_time' => $endTime,
                            'room_number' => $room,
                            'is_break' => $isBreak,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ];
                    }
                }
                $divGlobalIdx++;
            }
        }
        // Replace cleanly so every single class-division has a full 36-slot week
        DB::table('timetables')->truncate();
        foreach (array_chunk($ttRows, 200) as $chunk) {
            DB::table('timetables')->insert($chunk);
        }

        // ------------------------------------------------------------------
        // 2. STUDY MATERIALS FOR ALL 6 CLASSES x ALL 6 CORE SUBJECTS (36 PDFs)
        // ------------------------------------------------------------------
        $samplePdfPath = 'study_materials/edupulse-study-guide.pdf';
        if (!Storage::disk('public')->exists($samplePdfPath)) {
            $pdf = Pdf::loadHTML('<div style="font-family:sans-serif;padding:24px;"><h1>EduPulse High School</h1><h2>Official Study Material &amp; Revision Notes</h2><p>SPPU-structured unit summary, key formulas, practice questions, and model answers for Classes 5th to 10th.</p></div>');
            Storage::disk('public')->put($samplePdfPath, $pdf->output());
        }

        $matTypes = ['pdf', 'notes', 'worksheet', 'presentation'];
        foreach ($classes as $cls) {
            foreach ($subjects as $si => $sub) {
                StudyMaterial::firstOrCreate(
                    [
                        'school_class_id' => $cls->id,
                        'subject_id' => $sub->id,
                        'title' => "{$cls->name} {$sub->name} — Semester 1 Complete Notes",
                    ],
                    [
                        'teacher_id' => $teachers[($cls->numeric_level + $si) % $tCount]?->id,
                        'material_type' => $matTypes[$si % count($matTypes)],
                        'file_path' => $samplePdfPath,
                        'description' => "Comprehensive chapter-wise notes, solved examples, and revision worksheet for {$cls->name} {$sub->name}.",
                    ]
                );
            }
        }

        // ------------------------------------------------------------------
        // 3. ASSIGNMENTS / HOMEWORK FOR ALL 6 CLASSES (4 per class = 24+)
        // ------------------------------------------------------------------
        foreach ($classes as $cls) {
            foreach ($subjects->take(4) as $si => $sub) {
                Homework::firstOrCreate(
                    [
                        'school_class_id' => $cls->id,
                        'subject_id' => $sub->id,
                        'title' => "{$sub->name} Assignment — Unit " . ($si + 1) . " ({$cls->name})",
                    ],
                    [
                        'academic_year_id' => $year->id,
                        'division_id' => null,
                        'teacher_id' => $teachers[($cls->numeric_level + $si) % $tCount]->id,
                        'description' => "Solve all review questions and write a concise summary for Unit " . ($si + 1) . " of {$sub->name}. Submit neatly before the due date.",
                        'due_date' => now()->addDays(4 + $si * 3)->toDateString(),
                        'max_marks' => 20,
                    ]
                );
            }
        }

        // ------------------------------------------------------------------
        // 4. 2-3 FEE RECORDS & RECEIPTS FOR EVERY STUDENT (ALL 300 STUDENTS)
        // ------------------------------------------------------------------
        $examFeeStruct = FeeStructure::firstOrCreate(
            ['title' => 'Examination & Lab Fee (2026-27)', 'academic_year_id' => $year->id],
            ['school_class_id' => null, 'fee_type' => 'examination', 'amount' => 2500, 'due_date' => now()->addDays(30)->toDateString()]
        );
        $libFeeStruct = FeeStructure::firstOrCreate(
            ['title' => 'Library & Activity Fee (2026-27)', 'academic_year_id' => $year->id],
            ['school_class_id' => null, 'fee_type' => 'library', 'amount' => 1500, 'due_date' => now()->addDays(45)->toDateString()]
        );

        $methods = ['upi', 'cash', 'online', 'bank_transfer'];
        $nextPaySeq = (int) (Payment::max('id') ?? 0) + 1;

        foreach ($students as $idx => $st) {
            // Fee 2: Examination & Lab Fee
            if (!StudentFee::where('student_id', $st->id)->where('fee_structure_id', $examFeeStruct->id)->exists()) {
                $paid = ($idx % 3 === 0) ? 0 : (($idx % 3 === 1) ? 1500 : 2500);
                $status = $paid >= 2500 ? 'paid' : ($paid > 0 ? 'partial' : 'pending');
                $sf = StudentFee::create([
                    'student_id' => $st->id,
                    'fee_structure_id' => $examFeeStruct->id,
                    'academic_year_id' => $year->id,
                    'total_amount' => 2500,
                    'paid_amount' => $paid,
                    'status' => $status,
                    'due_date' => $examFeeStruct->due_date,
                ]);
                if ($paid > 0) {
                    Payment::create([
                        'student_fee_id' => $sf->id,
                        'student_id' => $st->id,
                        'receipt_number' => 'RCP-EXM-' . str_pad($nextPaySeq++, 5, '0', STR_PAD_LEFT),
                        'amount' => $paid,
                        'payment_method' => $methods[$idx % 4],
                        'payment_date' => now()->subDays(($idx % 25) + 1)->toDateString(),
                        'collected_by' => $accountant?->id,
                    ]);
                }
            }

            // Fee 3: Library & Activity Fee
            if (!StudentFee::where('student_id', $st->id)->where('fee_structure_id', $libFeeStruct->id)->exists()) {
                $paid = ($idx % 2 === 0) ? 1500 : 0;
                $sf = StudentFee::create([
                    'student_id' => $st->id,
                    'fee_structure_id' => $libFeeStruct->id,
                    'academic_year_id' => $year->id,
                    'total_amount' => 1500,
                    'paid_amount' => $paid,
                    'status' => $paid >= 1500 ? 'paid' : 'pending',
                    'due_date' => $libFeeStruct->due_date,
                ]);
                if ($paid > 0) {
                    Payment::create([
                        'student_fee_id' => $sf->id,
                        'student_id' => $st->id,
                        'receipt_number' => 'RCP-LIB-' . str_pad($nextPaySeq++, 5, '0', STR_PAD_LEFT),
                        'amount' => $paid,
                        'payment_method' => $methods[($idx + 1) % 4],
                        'payment_date' => now()->subDays(($idx % 30) + 1)->toDateString(),
                        'collected_by' => $accountant?->id,
                    ]);
                }
            }
        }

        // ------------------------------------------------------------------
        // 5. CUMULATIVE RESULTS & REPORT CARDS (Class 5th -> Current Class 1st Sem)
        // ------------------------------------------------------------------
        $pastExams = [];
        for ($lvl = 5; $lvl <= 9; $lvl++) {
            $pastYearName = (2026 - (10 - $lvl)) . '-' . (2027 - (10 - $lvl));
            $pastExams[$lvl] = Examination::firstOrCreate(
                ['name' => "Class {$lvl}th Annual Examination (Historical)", 'academic_year_id' => $year->id],
                [
                    'exam_type' => 'annual',
                    'start_date' => now()->subYears(10 - $lvl)->subMonths(2)->toDateString(),
                    'end_date' => now()->subYears(10 - $lvl)->subMonths(1)->toDateString(),
                    'is_published' => true,
                ]
            );
        }
        $sem1Exam = Examination::firstOrCreate(
            ['name' => '1st Semester Examination 2026', 'academic_year_id' => $year->id],
            [
                'exam_type' => 'half_yearly',
                'start_date' => now()->subDays(25)->toDateString(),
                'end_date' => now()->subDays(16)->toDateString(),
                'is_published' => true,
            ]
        );

        $classesByLevel = $classes->keyBy('numeric_level');
        $rcRows = [];

        foreach ($students as $si => $st) {
            $curLvl = $st->currentClass?->numeric_level ?? 8;

            // Historical Annual Report Cards for every completed class from 5th up to (curLvl - 1)
            for ($pastLvl = 5; $pastLvl < $curLvl; $pastLvl++) {
                $examObj = $pastExams[$pastLvl];
                if (ReportCard::where('examination_id', $examObj->id)->where('student_id', $st->id)->exists()) {
                    continue;
                }
                $max = 600;
                $obt = 370 + (($st->id * 17 + $pastLvl * 13) % 205); // 61.6% - 95.8%
                $pct = round(($obt / $max) * 100, 2);
                $rcRows[] = [
                    'examination_id' => $examObj->id,
                    'student_id' => $st->id,
                    'academic_year_id' => $year->id,
                    'school_class_id' => $classesByLevel[$pastLvl]->id,
                    'division_id' => $st->current_division_id,
                    'total_max_marks' => $max,
                    'total_obtained_marks' => $obt,
                    'percentage' => $pct,
                    'grade' => GradingRule::gradeFor($pct),
                    'rank' => ($si % 50) + 1,
                    'attendance_percentage' => 86 + ($st->id % 12),
                    'result_status' => 'pass',
                    'teacher_remarks' => $pct >= 85 ? 'Outstanding academic achievement!' : ($pct >= 70 ? 'Very good progress across all subjects.' : 'Good effort, keep practicing.'),
                    'generated_at' => $now,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            // Current Class 1st Semester Report Card
            if (!ReportCard::where('examination_id', $sem1Exam->id)->where('student_id', $st->id)->exists()) {
                $max = 600;
                $obt = 365 + (($st->id * 19 + $curLvl * 11) % 210);
                $pct = round(($obt / $max) * 100, 2);
                $rcRows[] = [
                    'examination_id' => $sem1Exam->id,
                    'student_id' => $st->id,
                    'academic_year_id' => $year->id,
                    'school_class_id' => $st->current_class_id,
                    'division_id' => $st->current_division_id,
                    'total_max_marks' => $max,
                    'total_obtained_marks' => $obt,
                    'percentage' => $pct,
                    'grade' => GradingRule::gradeFor($pct),
                    'rank' => ($si % 50) + 1,
                    'attendance_percentage' => 88 + ($st->id % 10),
                    'result_status' => 'pass',
                    'teacher_remarks' => $pct >= 85 ? 'Top performer in 1st Semester!' : 'Consistent effort in 1st Semester.',
                    'generated_at' => $now,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }
        foreach (array_chunk($rcRows, 200) as $chunk) {
            DB::table('report_cards')->insertOrIgnore($chunk);
        }

        // ------------------------------------------------------------------
        // 6. SEMESTER-TO-DATE ATTENDANCE (Last 50 Working Days for 300 students)
        // ------------------------------------------------------------------
        $schoolDays = [];
        $cursor = now()->copy();
        while (count($schoolDays) < 50) {
            if (!$cursor->isSunday()) {
                $schoolDays[] = $cursor->toDateString();
            }
            $cursor->subDay();
        }

        $attRows = [];
        foreach ($students as $st) {
            foreach ($schoolDays as $di => $dStr) {
                $hash = ($st->id * 31 + $di * 7) % 100;
                $status = $hash < 86 ? 'present' : ($hash < 94 ? 'absent' : 'late');
                $attRows[] = [
                    'student_id' => $st->id,
                    'academic_year_id' => $year->id,
                    'school_class_id' => $st->current_class_id,
                    'division_id' => $st->current_division_id,
                    'date' => $dStr,
                    'status' => $status,
                    'marked_by' => $admin?->id,
                    'method' => 'manual',
                    'remarks' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }
        foreach (array_chunk($attRows, 1000) as $chunk) {
            DB::table('attendances')->insertOrIgnore($chunk);
        }
    }
}
