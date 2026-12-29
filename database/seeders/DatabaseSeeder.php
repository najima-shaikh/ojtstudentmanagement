<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\Activity;
use App\Models\Announcement;
use App\Models\Attendance;
use App\Models\BehaviourRecord;
use App\Models\Book;
use App\Models\BookIssue;
use App\Models\CurriculumChapter;
use App\Models\Division;
use App\Models\Examination;
use App\Models\ExamSubject;
use App\Models\FeeStructure;
use App\Models\GradingRule;
use App\Models\Homework;
use App\Models\House;
use App\Models\HouseMember;
use App\Models\LeaveRequest;
use App\Models\Mark;
use App\Models\Payment;
use App\Models\ReportCard;
use App\Models\Role;
use App\Models\SchoolClass;
use App\Models\SchoolEvent;
use App\Models\SchoolSetting;
use App\Models\SportsEvent;
use App\Models\Student;
use App\Models\StudentEnrollment;
use App\Models\StudentFee;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\TeacherAssignment;
use App\Models\Timetable;
use App\Models\TransportRoute;
use App\Models\TransportVehicle;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Active School Roles (No Principal, No Parent login accounts)
        $rolesData = [
            ['name' => 'School Admin', 'slug' => 'super_admin'],
            ['name' => 'Teacher', 'slug' => 'teacher'],
            ['name' => 'Student', 'slug' => 'student'],
            ['name' => 'Accountant', 'slug' => 'accountant'],
            ['name' => 'Librarian', 'slug' => 'librarian'],
            ['name' => 'Transport Manager', 'slug' => 'transport_manager'],
        ];
        $roles = [];
        foreach ($rolesData as $r) {
            $roles[$r['slug']] = Role::firstOrCreate(['slug' => $r['slug']], $r);
        }

        // 2. School Settings & Grading Rules
        SchoolSetting::setValue('school_name', 'Chandneshwar Vidyalaya, Chandanapuri Sangamner');
        SchoolSetting::setValue('school_code', 'EPHS-510');
        SchoolSetting::setValue('school_address', 'Chandanapuri, Maharashtra');
        SchoolSetting::setValue('school_phone', '+91 98765 43210');
        SchoolSetting::setValue('school_email', 'info@chandneshwar.edu');
        SchoolSetting::setValue('principal_name', 'Ashok Changdev Khemnar');
        SchoolSetting::setValue('min_attendance_percentage', '75');

        $rules = [
            ['grade' => 'A+', 'min_percentage' => 90, 'max_percentage' => 100, 'grade_point' => 10, 'description' => 'Outstanding'],
            ['grade' => 'A', 'min_percentage' => 80, 'max_percentage' => 89.99, 'grade_point' => 9, 'description' => 'Excellent'],
            ['grade' => 'B+', 'min_percentage' => 70, 'max_percentage' => 79.99, 'grade_point' => 8, 'description' => 'Very Good'],
            ['grade' => 'B', 'min_percentage' => 60, 'max_percentage' => 69.99, 'grade_point' => 7, 'description' => 'Good'],
            ['grade' => 'C', 'min_percentage' => 45, 'max_percentage' => 59.99, 'grade_point' => 6, 'description' => 'Average'],
            ['grade' => 'D', 'min_percentage' => 35, 'max_percentage' => 44.99, 'grade_point' => 4, 'description' => 'Pass'],
            ['grade' => 'F', 'min_percentage' => 0, 'max_percentage' => 34.99, 'grade_point' => 0, 'description' => 'Needs Improvement'],
        ];
        foreach ($rules as $rule) {
            GradingRule::firstOrCreate(['grade' => $rule['grade']], $rule);
        }

        // 3. Academic Year
        $year = AcademicYear::firstOrCreate(
            ['name' => '2026-2027'],
            ['start_date' => '2026-06-01', 'end_date' => '2027-04-30', 'is_current' => true]
        );

        // 4. Classes 5th to 10th & Divisions A, B, C
        $classes = [];
        for ($lvl = 5; $lvl <= 10; $lvl++) {
            $cls = SchoolClass::firstOrCreate(
                ['numeric_level' => $lvl],
                ['name' => "Class {$lvl}th", 'description' => "Standard {$lvl}"]
            );
            foreach (['A', 'B', 'C'] as $idx => $divName) {
                Division::firstOrCreate(
                    ['school_class_id' => $cls->id, 'name' => $divName],
                    ['capacity' => 40, 'room_number' => "R-{$lvl}0" . ($idx + 1)]
                );
            }
            $classes[$lvl] = $cls->load('divisions');
        }

        // 5. Subjects
        $subjectsData = [
            ['name' => 'Mathematics', 'code' => 'MATH-01', 'category' => 'math'],
            ['name' => 'Science & Technology', 'code' => 'SCI-01', 'category' => 'science'],
            ['name' => 'English', 'code' => 'ENG-01', 'category' => 'language'],
            ['name' => 'Hindi', 'code' => 'HIN-01', 'category' => 'language'],
            ['name' => 'Marathi', 'code' => 'MAR-01', 'category' => 'language'],
            ['name' => 'Social Studies', 'code' => 'SST-01', 'category' => 'social'],
            ['name' => 'Computer Science', 'code' => 'CS-01', 'category' => 'elective'],
        ];
        $subjects = [];
        foreach ($subjectsData as $sd) {
            $subjects[] = Subject::firstOrCreate(['code' => $sd['code']], $sd);
        }
        foreach ($classes as $cls) {
            $cls->subjects()->syncWithoutDetaching(collect($subjects)->pluck('id')->all());
        }

        // 6. ONE Single School Admin
        $adminUser = User::firstOrCreate(['email' => 'admin@school.edu'], [
            'name' => 'School Administrator',
            'login_id' => 'ADMIN001',
            'phone' => '9876543210',
            'password' => Hash::make('Admin@2026'),
            'must_change_password' => false,
            'is_active' => true,
        ]);
        $adminUser->roles()->sync([$roles['super_admin']->id]);

        // 7. ONE Accountant (Admin-created, temporary password, forced change on first login)
        $accountantUser = User::firstOrCreate(['email' => 'accountant@school.edu'], [
            'name' => 'Vikram Joshi',
            'login_id' => 'ACC0001',
            'phone' => '9876543220',
            'password' => Hash::make('Acc@2026'),
            'must_change_password' => true,
            'is_active' => true,
        ]);
        $accountantUser->roles()->sync([$roles['accountant']->id]);

        // 8. EXACTLY TWO Librarians (Admin-created, temporary password, forced change on first login)
        $librarians = [
            ['LIB0001', 'Meera Nair', 'librarian1@school.edu', '9876543231'],
            ['LIB0002', 'Prakash Kulkarni', 'librarian2@school.edu', '9876543232'],
        ];
        foreach ($librarians as [$lid, $lname, $lemail, $lphone]) {
            $lu = User::firstOrCreate(['email' => $lemail], [
                'name' => $lname,
                'login_id' => $lid,
                'phone' => $lphone,
                'password' => Hash::make('Lib@2026'),
                'must_change_password' => true,
                'is_active' => true,
            ]);
            $lu->roles()->sync([$roles['librarian']->id]);
        }

        // 9. EXACTLY 30 Teachers (Admin-created, TCH0001..TCH0030, forced password change on first login)
        $teacherList = [
            ['Prof. Rajesh Kulkarni', 'male', 'M.Sc (Math), B.Ed', 10],
            ['Mrs. Priya Deshpande', 'female', 'M.Sc (Physics), B.Ed', 8],
            ['Mr. Amit Gokhale', 'male', 'M.A (English), B.Ed', 7],
            ['Mrs. Sunita Shinde', 'female', 'M.A (Hindi), B.Ed', 9],
            ['Mr. Kiran Pawar', 'male', 'M.A (History), B.Ed', 11],
            ['Ms. Neha Patwardhan', 'female', 'M.C.A, B.Ed', 6],
            ['Mrs. Smita Joshi', 'female', 'M.A (Marathi), B.Ed', 8],
            ['Mr. Sanjay Bhosale', 'male', 'M.Sc (Chemistry), B.Ed', 9],
            ['Mrs. Kavita More', 'female', 'M.Sc (Biology), B.Ed', 7],
            ['Mr. Deepak Jadhav', 'male', 'M.Sc (Math), B.Ed', 5],
            ['Ms. Pooja Sawant', 'female', 'M.A (English), B.Ed', 4],
            ['Mr. Rahul Chavan', 'male', 'M.A (Geography), B.Ed', 6],
            ['Mrs. Anjali Kale', 'female', 'M.Sc (Physics), B.Ed', 8],
            ['Mr. Manoj Naik', 'male', 'M.C.A, B.Ed', 5],
            ['Mrs. Rekha Patil', 'female', 'M.A (Hindi), B.Ed', 12],
            ['Mr. Vivek Deshmukh', 'male', 'M.Sc (Math), B.Ed', 7],
            ['Ms. Snehal Kulkarni', 'female', 'M.A (Marathi), B.Ed', 3],
            ['Mr. Nilesh Kamble', 'male', 'M.Sc (Chemistry), B.Ed', 6],
            ['Mrs. Swati Rane', 'female', 'M.Sc (Biology), B.Ed', 5],
            ['Mr. Ganesh Salunkhe', 'male', 'M.A (History), B.Ed', 8],
            ['Mrs. Varsha Mane', 'female', 'M.A (English), B.Ed', 9],
            ['Mr. Tushar Kadam', 'male', 'M.Sc (Math), B.Ed', 4],
            ['Ms. Shraddha Bhide', 'female', 'M.C.A, B.Ed', 5],
            ['Mr. Rohan Ghadge', 'male', 'M.A (Geography), B.Ed', 6],
            ['Mrs. Madhuri Thorat', 'female', 'M.A (Hindi), B.Ed', 10],
            ['Mr. Ashish Jagtap', 'male', 'M.Sc (Physics), B.Ed', 7],
            ['Ms. Pallavi Phadke', 'female', 'M.A (Marathi), B.Ed', 4],
            ['Mr. Sachin Gaikwad', 'male', 'M.Sc (Chemistry), B.Ed', 8],
            ['Mrs. Jyoti Wagh', 'female', 'M.Sc (Biology), B.Ed', 6],
            ['Mr. Hemant Sawant', 'male', 'M.A (English), B.Ed', 7],
        ];

        $teachers = [];
        $teacherUsers = [];
        foreach ($teacherList as $idx => [$tName, $gender, $qual, $exp]) {
            $num = $idx + 1;
            $code = 'TCH' . str_pad($num, 4, '0', STR_PAD_LEFT);
            $email = 'teacher' . $num . '@school.edu';

            $tu = User::firstOrCreate(['email' => $email], [
                'name' => $tName,
                'login_id' => $code,
                'phone' => '987650' . str_pad($num, 4, '0', STR_PAD_LEFT),
                'password' => Hash::make('Teach@2026'),
                'must_change_password' => true,
                'is_active' => true,
            ]);
            $tu->roles()->sync([$roles['teacher']->id]);
            $teacherUsers[] = $tu;

            $t = Teacher::firstOrCreate(['teacher_code' => $code], [
                'user_id' => $tu->id,
                'full_name' => $tName,
                'gender' => $gender,
                'phone' => $tu->phone,
                'email' => $email,
                'qualification' => $qual,
                'experience_years' => $exp,
                'joining_date' => now()->subYears($exp)->toDateString(),
                'salary' => 35000 + (($num % 6) * 2500),
                'is_active' => true,
            ]);

            $clsLevel = 5 + ($idx % 6);
            $div = $classes[$clsLevel]->divisions[$idx % 3];
            $sub = $subjects[$idx % count($subjects)];
            TeacherAssignment::firstOrCreate([
                'teacher_id' => $t->id,
                'academic_year_id' => $year->id,
                'school_class_id' => $classes[$clsLevel]->id,
                'division_id' => $div->id,
                'subject_id' => $sub->id,
            ], ['is_class_teacher' => $idx < 18]);

            $teachers[] = $t;
        }

        // 10. Houses
        $housesData = [
            ['name' => 'Red House', 'color_code' => '#ef4444', 'motto' => 'Courage & Strength', 'points' => 145],
            ['name' => 'Blue House', 'color_code' => '#3b82f6', 'motto' => 'Wisdom & Truth', 'points' => 170],
            ['name' => 'Green House', 'color_code' => '#10b981', 'motto' => 'Growth & Harmony', 'points' => 130],
            ['name' => 'Yellow House', 'color_code' => '#f59e0b', 'motto' => 'Energy & Excellence', 'points' => 155],
        ];
        $houses = [];
        foreach ($housesData as $i => $hd) {
            $houses[] = House::firstOrCreate(['name' => $hd['name']], array_merge($hd, [
                'house_teacher_id' => $teachers[$i]->id,
            ]));
        }

        // 11. Demo Students (18 Students across Classes 5th-10th)
        $studentSeeds = [
            ['Aarav Sharma', 'male', 8, 'A', 'student@school.edu'],
            ['Diya Deshmukh', 'female', 5, 'A', 'diya@student.school.edu'],
            ['Rohan Patil', 'male', 6, 'A', 'rohan@student.school.edu'],
            ['Ananya Kulkarni', 'female', 7, 'A', 'ananya@student.school.edu'],
            ['Kabir Verma', 'male', 8, 'A', 'kabir@student.school.edu'],
            ['Sneha Joshi', 'female', 9, 'A', 'sneha@student.school.edu'],
            ['Arjun Nair', 'male', 10, 'A', 'arjun@student.school.edu'],
            ['Prisha Mehta', 'female', 10, 'A', 'prisha@student.school.edu'],
            ['Vivaan Shah', 'male', 8, 'A', 'vivaan@student.school.edu'],
            ['Ishita Rao', 'female', 8, 'A', 'ishita@student.school.edu'],
            ['Siddharth More', 'male', 8, 'B', 'siddharth@student.school.edu'],
            ['Tanvi Bhosale', 'female', 5, 'B', 'tanvi@student.school.edu'],
            ['Omkar Jadhav', 'male', 6, 'B', 'omkar@student.school.edu'],
            ['Kavya Iyer', 'female', 7, 'B', 'kavya@student.school.edu'],
            ['Aryan Sawant', 'male', 9, 'B', 'aryan@student.school.edu'],
            ['Riya Kale', 'female', 9, 'A', 'riya.k@student.school.edu'],
            ['Dev Chavan', 'male', 10, 'B', 'dev@student.school.edu'],
            ['Saanvi Gupta', 'female', 5, 'A', 'saanvi@student.school.edu'],
        ];

        $seededStudents = [];
        foreach ($studentSeeds as $i => [$name, $gender, $lvl, $divName, $email]) {
            $seq = $i + 1;
            $sUid = 'STU2026' . str_pad($seq, 4, '0', STR_PAD_LEFT);
            $cls = $classes[$lvl];
            $div = $cls->divisions->firstWhere('name', $divName) ?? $cls->divisions->first();

            $su = null;
            if ($i === 0) {
                $su = User::firstOrCreate(['email' => $email], [
                    'name' => $name,
                    'login_id' => $sUid,
                    'phone' => '9822001101',
                    'password' => Hash::make('Student@2026'),
                    'must_change_password' => false,
                    'is_active' => true,
                ]);
                $su->roles()->sync([$roles['student']->id]);
            }

            $st = Student::firstOrCreate(['student_uid' => $sUid], [
                'user_id' => $su?->id,
                'admission_number' => 'ADM-2026-' . str_pad($seq, 4, '0', STR_PAD_LEFT),
                'full_name' => $name,
                'dob' => (2026 - ($lvl + 5)) . '-' . str_pad(($i % 11) + 1, 2, '0', STR_PAD_LEFT) . '-14',
                'gender' => $gender,
                'blood_group' => ['O+', 'A+', 'B+', 'AB+'][$i % 4],
                'email' => $email,
                'phone' => '98220011' . str_pad($seq, 2, '0', STR_PAD_LEFT),
                'admission_date' => '2026-06-05',
                'status' => 'active',
                'current_class_id' => $cls->id,
                'current_division_id' => $div->id,
                'current_academic_year_id' => $year->id,
                'roll_number' => str_pad($seq, 2, '0', STR_PAD_LEFT),
            ]);

            StudentEnrollment::firstOrCreate(
                ['student_id' => $st->id, 'academic_year_id' => $year->id],
                ['school_class_id' => $cls->id, 'division_id' => $div->id, 'roll_number' => $st->roll_number, 'status' => 'enrolled']
            );

            HouseMember::firstOrCreate(
                ['student_id' => $st->id, 'academic_year_id' => $year->id],
                ['house_id' => $houses[$i % 4]->id]
            );

            for ($d = 0; $d < 5; $d++) {
                $date = now()->subDays($d)->toDateString();
                $status = ($i % 7 === 0 && $d === 2) ? 'absent' : (($i % 5 === 0 && $d === 1) ? 'late' : 'present');
                Attendance::firstOrCreate(
                    ['student_id' => $st->id, 'date' => $date],
                    ['academic_year_id' => $year->id, 'school_class_id' => $cls->id, 'division_id' => $div->id, 'status' => $status, 'marked_by' => $adminUser->id]
                );
            }

            $seededStudents[] = $st;
        }

        // 12. Weekly Timetable for Class 8th A
        $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'];
        $periodSchedule = [
            1 => ['09:00', '09:45', false],
            2 => ['09:45', '10:30', false],
            3 => ['10:30', '11:00', true],
            4 => ['11:00', '11:45', false],
            5 => ['11:45', '12:30', false],
            6 => ['12:30', '13:15', false],
        ];
        $class8DivA = $classes[8]->divisions->firstWhere('name', 'A');
        $rot = [0, 1, 2, 3, 5, 6];
        $teacherMap = [0 => 0, 1 => 1, 2 => 2, 3 => 3, 5 => 4, 6 => 5];

        foreach ($days as $dIdx => $day) {
            foreach ($periodSchedule as $p => [$stTime, $endTime, $isBreak]) {
                if ($isBreak) {
                    Timetable::firstOrCreate(
                        ['academic_year_id' => $year->id, 'school_class_id' => $classes[8]->id, 'division_id' => $class8DivA->id, 'day_of_week' => $day, 'period_number' => $p],
                        ['start_time' => $stTime, 'end_time' => $endTime, 'is_break' => true]
                    );
                } else {
                    $subIdx = $rot[($dIdx + $p) % count($rot)];
                    Timetable::firstOrCreate(
                        ['academic_year_id' => $year->id, 'school_class_id' => $classes[8]->id, 'division_id' => $class8DivA->id, 'day_of_week' => $day, 'period_number' => $p],
                        [
                            'subject_id' => $subjects[$subIdx]->id,
                            'teacher_id' => $teachers[$teacherMap[$subIdx]]->id,
                            'start_time' => $stTime,
                            'end_time' => $endTime,
                            'room_number' => 'R-801',
                            'is_break' => false,
                        ]
                    );
                }
            }
        }

        // 13. Exams, Papers, Marks & Report Cards
        $exam = Examination::firstOrCreate(['name' => 'First Terminal Examination 2026', 'academic_year_id' => $year->id], [
            'exam_type' => 'terminal', 'start_date' => now()->subDays(12)->toDateString(), 'end_date' => now()->subDays(4)->toDateString(), 'is_published' => true,
        ]);
        $exam2 = Examination::firstOrCreate(['name' => 'Half-Yearly Examination 2026', 'academic_year_id' => $year->id], [
            'exam_type' => 'half_yearly', 'start_date' => now()->addDays(25)->toDateString(), 'end_date' => now()->addDays(34)->toDateString(), 'is_published' => false,
        ]);

        $class8Students = collect($seededStudents)->where('current_class_id', $classes[8]->id)->values();
        foreach ([[0, 0, 'Hall-A'], [1, 1, 'Hall-A'], [2, 2, 'Hall-B'], [6, 5, 'Lab-1']] as $pi => [$subIdx, $tIdx, $room]) {
            $es = ExamSubject::firstOrCreate(
                ['examination_id' => $exam->id, 'school_class_id' => $classes[8]->id, 'subject_id' => $subjects[$subIdx]->id],
                ['exam_date' => now()->subDays(11 - $pi)->toDateString(), 'start_time' => '10:00', 'end_time' => '12:30', 'room_number' => $room, 'invigilator_id' => $teachers[$tIdx]->id, 'max_marks' => 100, 'passing_marks' => 35]
            );
            ExamSubject::firstOrCreate(
                ['examination_id' => $exam2->id, 'school_class_id' => $classes[8]->id, 'subject_id' => $subjects[$subIdx]->id],
                ['exam_date' => now()->addDays(25 + $pi)->toDateString(), 'start_time' => '10:00', 'end_time' => '12:30', 'room_number' => $room, 'invigilator_id' => $teachers[$tIdx]->id, 'max_marks' => 100, 'passing_marks' => 35]
            );
            foreach ($class8Students as $si => $st) {
                $total = min(99, 68 + (($si * 7 + $pi * 5) % 28));
                Mark::firstOrCreate(['exam_subject_id' => $es->id, 'student_id' => $st->id], [
                    'examination_id' => $exam->id, 'written_marks' => $total - 16, 'practical_marks' => 8, 'oral_marks' => 0, 'internal_marks' => 8,
                    'total_marks' => $total, 'percentage' => $total, 'grade' => GradingRule::gradeFor($total), 'is_passed' => $total >= 35, 'entered_by' => $teacherUsers[0]->id,
                ]);
            }
        }
        $ranked = [];
        foreach ($class8Students as $st) {
            $m = Mark::where('examination_id', $exam->id)->where('student_id', $st->id)->get();
            $max = $m->count() * 100;
            $obt = $m->sum('total_marks');
            $ranked[] = ['st' => $st, 'max' => $max, 'obt' => $obt, 'pct' => $max > 0 ? round(($obt / $max) * 100, 2) : 0];
        }
        usort($ranked, fn ($a, $b) => $b['pct'] <=> $a['pct']);
        foreach ($ranked as $i => $it) {
            ReportCard::firstOrCreate(['examination_id' => $exam->id, 'student_id' => $it['st']->id], [
                'academic_year_id' => $year->id, 'school_class_id' => $classes[8]->id, 'division_id' => $it['st']->current_division_id,
                'total_max_marks' => $it['max'], 'total_obtained_marks' => $it['obt'], 'percentage' => $it['pct'], 'grade' => GradingRule::gradeFor($it['pct']),
                'rank' => $i + 1, 'attendance_percentage' => 94, 'result_status' => 'pass', 'teacher_remarks' => 'Good progress!', 'generated_at' => now(),
            ]);
        }

        // 14. Per-Student Fees & Receipts
        $tuition8 = FeeStructure::firstOrCreate(['title' => 'Annual Tuition Fee', 'academic_year_id' => $year->id], [
            'school_class_id' => $classes[8]->id, 'fee_type' => 'tuition', 'amount' => 18000, 'due_date' => now()->addMonths(2)->toDateString(),
        ]);
        foreach ($seededStudents as $i => $st) {
            $paid = match ($i % 4) { 0 => 18000, 1 => 10000, 2 => 0, default => 6000 };
            $sf = StudentFee::firstOrCreate(['student_id' => $st->id, 'fee_structure_id' => $tuition8->id], [
                'academic_year_id' => $year->id, 'total_amount' => 18000, 'paid_amount' => $paid,
                'status' => $paid >= 18000 ? 'paid' : ($paid > 0 ? 'partial' : 'pending'), 'due_date' => $tuition8->due_date,
            ]);
            if ($paid > 0) {
                Payment::firstOrCreate(['receipt_number' => 'RCP-2026-' . str_pad($i + 1, 4, '0', STR_PAD_LEFT)], [
                    'student_fee_id' => $sf->id, 'student_id' => $st->id, 'amount' => $paid,
                    'payment_method' => ['upi', 'cash', 'online', 'bank_transfer'][$i % 4], 'payment_date' => now()->subDays($i % 10)->toDateString(), 'collected_by' => $accountantUser->id,
                ]);
            }
        }

        // 15. Library, Homework, Events, Announcements, Transport
        $b1 = Book::firstOrCreate(['isbn' => '978-0134685991'], ['title' => 'Concise Mathematics Class 8', 'author' => 'R.K. Bansal', 'category' => 'Textbook', 'total_copies' => 15, 'available_copies' => 14, 'shelf_location' => 'M-12']);
        Book::firstOrCreate(['isbn' => '978-0195697889'], ['title' => 'Wings of Fire', 'author' => 'A.P.J. Abdul Kalam', 'category' => 'Biography', 'total_copies' => 10, 'available_copies' => 10, 'shelf_location' => 'B-04']);
        BookIssue::firstOrCreate(['book_id' => $b1->id, 'student_id' => $seededStudents[0]->id], ['issued_by' => $adminUser->id, 'issue_date' => now()->subDays(5)->toDateString(), 'due_date' => now()->addDays(9)->toDateString(), 'status' => 'issued']);
        Homework::firstOrCreate(['title' => 'Algebra Practice Set 4.2', 'school_class_id' => $classes[8]->id], ['academic_year_id' => $year->id, 'subject_id' => $subjects[0]->id, 'teacher_id' => $teachers[0]->id, 'description' => 'Complete Exercise 4.2.', 'due_date' => now()->addDays(4)->toDateString(), 'max_marks' => 20]);
        CurriculumChapter::firstOrCreate(['school_class_id' => $classes[8]->id, 'subject_id' => $subjects[0]->id, 'chapter_number' => 1], ['academic_year_id' => $year->id, 'teacher_id' => $teachers[0]->id, 'title' => 'Rational & Irrational Numbers', 'status' => 'completed', 'completion_percentage' => 100]);
        SchoolEvent::firstOrCreate(['title' => 'Annual Science & Tech Exhibition'], ['event_type' => 'academic', 'start_date' => now()->addDays(15)->toDateString(), 'venue' => 'Main Auditorium']);
        Activity::firstOrCreate(['title' => 'Inter-House Debate Competition'], ['activity_type' => 'co_curricular', 'category' => 'Debate', 'activity_date' => now()->addDays(12)->toDateString(), 'venue' => 'Seminar Hall']);
        SportsEvent::firstOrCreate(['title' => 'Annual Inter-House Cricket Cup'], ['sport_category' => 'Cricket', 'event_date' => now()->addDays(20)->toDateString(), 'venue' => 'School Ground', 'house_based' => true]);
        BehaviourRecord::firstOrCreate(['student_id' => $seededStudents[0]->id, 'title' => 'Class Leadership Award'], ['recorded_by' => $teacherUsers[0]->id, 'record_type' => 'positive', 'incident_date' => now()->subDays(3)->toDateString(), 'description' => 'Excellent teamwork.', 'parent_notified' => false]);
        LeaveRequest::firstOrCreate(['applicant_type' => 'student', 'student_id' => $seededStudents[1]->id], ['start_date' => now()->addDays(2)->toDateString(), 'end_date' => now()->addDays(3)->toDateString(), 'leave_category' => 'sick', 'reason' => 'Mild fever.', 'status' => 'pending']);
        $v1 = TransportVehicle::firstOrCreate(['vehicle_number' => 'MH-12-EP-1001'], ['vehicle_type' => 'Bus', 'capacity' => 45, 'driver_name' => 'Ramesh Pawar', 'driver_phone' => '9822110099']);
        TransportRoute::firstOrCreate(['route_name' => 'Route 1 — Shivajinagar to Campus'], ['transport_vehicle_id' => $v1->id, 'stops_json' => ['Shivajinagar', 'FC Road', 'Campus'], 'monthly_fee' => 1500]);
        Announcement::firstOrCreate(['title' => 'Welcome to Academic Session 2026-2027'], ['content' => 'Separate secure login portals are now live for Students, Staff (Teachers, Accountant, Librarians), and Admin.', 'target_role' => 'all', 'published_at' => now(), 'created_by' => $adminUser->id]);

        $this->call(BulkStudentsSeeder::class);
        $this->call(CurriculumSyllabusSeeder::class);
    }
}
