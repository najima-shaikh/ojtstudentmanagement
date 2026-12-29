<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Division;
use App\Models\ParentProfile;
use App\Models\Role;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\StudentDocument;
use App\Models\StudentEnrollment;
use App\Models\User;
use App\Services\AuditService;
use App\Services\QrCodeService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Reader\XLSX\Reader as XlsxReader;
use OpenSpout\Writer\XLSX\Writer as XlsxWriter;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::with(['currentClass', 'currentDivision', 'currentAcademicYear', 'parents']);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn ($q) => $q->where('full_name', 'like', "%$s%")
                ->orWhere('student_uid', 'like', "%$s%")
                ->orWhere('admission_number', 'like', "%$s%")
                ->orWhere('roll_number', 'like', "%$s%"));
        }
        if ($request->filled('class_id')) {
            $query->where('current_class_id', $request->class_id);
        }
        if ($request->filled('division_id')) {
            $query->where('current_division_id', $request->division_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $sort = in_array($request->sort, ['full_name', 'admission_number', 'roll_number', 'created_at']) ? $request->sort : 'id';
        $dir = $request->dir === 'asc' ? 'asc' : 'desc';

        $students = $query->orderBy($sort, $dir)->paginate(15)->withQueryString();
        $classes = SchoolClass::with('divisions')->orderBy('numeric_level')->get();
        $academicYears = AcademicYear::orderByDesc('start_date')->get();

        return view('modules.students.index', compact('students', 'classes', 'academicYears'));
    }

    public function create()
    {
        $classes = SchoolClass::with('divisions')->orderBy('numeric_level')->get();
        $academicYears = AcademicYear::orderByDesc('start_date')->get();
        return view('modules.students.form', ['student' => null, 'classes' => $classes, 'academicYears' => $academicYears]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'dob' => ['required', 'date'],
            'gender' => ['required', 'in:male,female,other'],
            'blood_group' => ['nullable', 'string', 'max:10'],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'unique:users,email'],
            'address' => ['nullable', 'string'],
            'emergency_contact' => ['nullable', 'string', 'max:20'],
            'admission_date' => ['required', 'date'],
            'previous_school' => ['nullable', 'string', 'max:255'],
            'current_class_id' => ['required', 'exists:school_classes,id'],
            'current_division_id' => ['required', 'exists:divisions,id'],
            'current_academic_year_id' => ['required', 'exists:academic_years,id'],
            'parent_name' => ['required', 'string', 'max:255'],
            'parent_phone' => ['required', 'string', 'max:20'],
            'parent_email' => ['nullable', 'email'],
            'parent_relation' => ['nullable', 'string', 'max:40'],
            'photo' => ['nullable', 'image', 'max:2048'],
        ]);

        DB::transaction(function () use ($request, $data) {
            $nextSeq = (Student::max('id') ?? 0) + 1;
            $uid = 'STU' . date('Y') . str_pad($nextSeq, 4, '0', STR_PAD_LEFT);
            $admNo = 'ADM-' . date('Y') . '-' . str_pad($nextSeq, 4, '0', STR_PAD_LEFT);
            $rollCount = Student::where('current_class_id', $data['current_class_id'])
                ->where('current_division_id', $data['current_division_id'])->count() + 1;

            $studentRole = Role::where('slug', 'student')->first();
            $studentEmail = $data['email'] ?: strtolower($uid) . '@student.school.edu';
            $user = User::create([
                'name' => $data['full_name'],
                'email' => $studentEmail,
                'phone' => $data['phone'] ?? null,
                'password' => Hash::make('password123'),
                'is_active' => true,
            ]);
            if ($studentRole) {
                $user->roles()->attach($studentRole->id);
            }

            $photoPath = $request->hasFile('photo') ? $request->file('photo')->store('students/photos', 'public') : null;

            $student = Student::create([
                'user_id' => $user->id,
                'student_uid' => $uid,
                'admission_number' => $admNo,
                'full_name' => $data['full_name'],
                'dob' => $data['dob'],
                'gender' => $data['gender'],
                'blood_group' => $data['blood_group'] ?? null,
                'phone' => $data['phone'] ?? null,
                'email' => $studentEmail,
                'address' => $data['address'] ?? null,
                'emergency_contact' => $data['emergency_contact'] ?? null,
                'admission_date' => $data['admission_date'],
                'previous_school' => $data['previous_school'] ?? null,
                'photo' => $photoPath,
                'status' => 'active',
                'current_class_id' => $data['current_class_id'],
                'current_division_id' => $data['current_division_id'],
                'current_academic_year_id' => $data['current_academic_year_id'],
                'roll_number' => str_pad($rollCount, 2, '0', STR_PAD_LEFT),
            ]);

            StudentEnrollment::create([
                'student_id' => $student->id,
                'academic_year_id' => $data['current_academic_year_id'],
                'school_class_id' => $data['current_class_id'],
                'division_id' => $data['current_division_id'],
                'roll_number' => $student->roll_number,
                'status' => 'enrolled',
            ]);

            $parent = ParentProfile::firstOrCreate(
                ['phone' => $data['parent_phone']],
                [
                    'full_name' => $data['parent_name'],
                    'relation' => $data['parent_relation'] ?? 'Guardian',
                    'email' => $data['parent_email'] ?? null,
                    'address' => $data['address'] ?? null,
                ]
            );
            $student->parents()->syncWithoutDetaching([$parent->id => ['is_primary' => true]]);

            AuditService::log('student_created', Student::class, $student->id, null, ['student_uid' => $uid]);
        });

        return redirect()->route('students.index')->with('success', 'Student admitted and enrolled successfully.');
    }

    public function show(Student $student)
    {
        $student->load([
            'currentClass', 'currentDivision', 'currentAcademicYear', 'parents',
            'enrollments.academicYear', 'enrollments.schoolClass', 'enrollments.division',
            'documents', 'reportCards.examination', 'fees.feeStructure', 'payments',
            'activityParticipations.activity', 'sportsParticipations.sportsEvent',
            'achievements', 'certificates', 'behaviourRecords', 'healthRecord',
            'houseMemberships.house', 'bookIssues.book',
        ]);

        $totalAtt = $student->attendances()->count();
        $presentAtt = $student->attendances()->whereIn('status', ['present', 'late'])->count();
        $attendancePercentage = $totalAtt > 0 ? round(($presentAtt / $totalAtt) * 100, 1) : 0;

        $qrSvg = QrCodeService::svg(json_encode([
            'uid' => $student->student_uid,
            'name' => $student->full_name,
            'class' => $student->currentClass->name ?? '',
        ]));

        return view('modules.students.show', compact('student', 'attendancePercentage', 'qrSvg'));
    }

    public function edit(Student $student)
    {
        $classes = SchoolClass::with('divisions')->orderBy('numeric_level')->get();
        $academicYears = AcademicYear::orderByDesc('start_date')->get();
        return view('modules.students.form', compact('student', 'classes', 'academicYears'));
    }

    public function update(Request $request, Student $student)
    {
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'dob' => ['required', 'date'],
            'gender' => ['required', 'in:male,female,other'],
            'blood_group' => ['nullable', 'string', 'max:10'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string'],
            'emergency_contact' => ['nullable', 'string', 'max:20'],
            'status' => ['required', 'in:active,inactive,transferred,graduated'],
            'current_class_id' => ['required', 'exists:school_classes,id'],
            'current_division_id' => ['required', 'exists:divisions,id'],
            'roll_number' => ['nullable', 'string', 'max:20'],
            'photo' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('photo')) {
            if ($student->photo) {
                Storage::disk('public')->delete($student->photo);
            }
            $data['photo'] = $request->file('photo')->store('students/photos', 'public');
        }

        $student->update($data);
        if ($student->user) {
            $student->user->update(['name' => $data['full_name'], 'is_active' => $data['status'] === 'active']);
        }
        AuditService::log('student_updated', Student::class, $student->id);

        return redirect()->route('students.show', $student)->with('success', 'Student record updated.');
    }

    public function uploadDocument(Request $request, Student $student)
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'document_type' => ['required', 'string', 'max:60'],
            'file' => ['required', 'file', 'max:5120'],
        ]);

        $path = $request->file('file')->store('students/documents', 'public');
        StudentDocument::create([
            'student_id' => $student->id,
            'title' => $request->title,
            'document_type' => $request->document_type,
            'file_path' => $path,
            'uploaded_by' => auth()->id(),
        ]);

        return back()->with('success', 'Document uploaded.');
    }

    public function promote(Request $request)
    {
        $data = $request->validate([
            'student_ids' => ['required', 'array', 'min:1'],
            'student_ids.*' => ['exists:students,id'],
            'target_class_id' => ['required', 'exists:school_classes,id'],
            'target_division_id' => ['required', 'exists:divisions,id'],
            'target_academic_year_id' => ['required', 'exists:academic_years,id'],
        ]);

        DB::transaction(function () use ($data) {
            foreach ($data['student_ids'] as $idx => $studentId) {
                $student = Student::findOrFail($studentId);
                StudentEnrollment::where('student_id', $student->id)
                    ->where('academic_year_id', $student->current_academic_year_id)
                    ->update(['status' => 'promoted']);

                $roll = str_pad($idx + 1, 2, '0', STR_PAD_LEFT);
                StudentEnrollment::updateOrCreate(
                    ['student_id' => $student->id, 'academic_year_id' => $data['target_academic_year_id']],
                    [
                        'school_class_id' => $data['target_class_id'],
                        'division_id' => $data['target_division_id'],
                        'roll_number' => $roll,
                        'status' => 'enrolled',
                    ]
                );

                $student->update([
                    'current_class_id' => $data['target_class_id'],
                    'current_division_id' => $data['target_division_id'],
                    'current_academic_year_id' => $data['target_academic_year_id'],
                    'roll_number' => $roll,
                ]);
            }
            AuditService::log('students_promoted', Student::class, null, null, ['count' => count($data['student_ids'])]);
        });

        return back()->with('success', count($data['student_ids']) . ' student(s) promoted successfully.');
    }

    public function idCardPdf(Student $student)
    {
        $student->load(['currentClass', 'currentDivision', 'currentAcademicYear']);
        $qrSvg = base64_encode(QrCodeService::svg($student->student_uid));
        $pdf = Pdf::loadView('pdf.student-id-card', compact('student', 'qrSvg'));
        return $pdf->download('ID-Card-' . $student->student_uid . '.pdf');
    }

    public function exportExcel()
    {
        $path = storage_path('app/public/students_export_' . time() . '.xlsx');
        $writer = new XlsxWriter();
        $writer->openToFile($path);
        $writer->addRow(Row::fromValues(['Student UID', 'Admission No', 'Full Name', 'Class', 'Division', 'Roll No', 'Gender', 'DOB', 'Phone', 'Status']));

        $students = Student::with(['currentClass', 'currentDivision'])->orderBy('id')->get();
        foreach ($students as $s) {
            $writer->addRow(Row::fromValues([
                $s->student_uid,
                $s->admission_number,
                $s->full_name,
                $s->currentClass->name ?? '',
                $s->currentDivision->name ?? '',
                $s->roll_number ?? '',
                ucfirst($s->gender),
                $s->dob?->format('Y-m-d') ?? '',
                $s->phone ?? '',
                ucfirst($s->status),
            ]));
        }
        $writer->close();

        return response()->download($path)->deleteFileAfterSend(true);
    }

    public function importExcel(Request $request)
    {
        $request->validate(['file' => ['required', 'file', 'mimes:xlsx']]);
        $filePath = $request->file('file')->getRealPath();
        $reader = new XlsxReader();
        $reader->open($filePath);

        $year = AcademicYear::current();
        $defaultClass = SchoolClass::orderBy('numeric_level')->first();
        $defaultDiv = Division::where('school_class_id', $defaultClass->id)->first();
        $count = 0;

        DB::transaction(function () use ($reader, $year, $defaultClass, $defaultDiv, &$count) {
            $isHeader = true;
            foreach ($reader->getSheetIterator() as $sheet) {
                foreach ($sheet->getRowIterator() as $row) {
                    if ($isHeader) {
                        $isHeader = false;
                        continue;
                    }
                    $cells = $row->toArray();
                    if (empty($cells[0])) continue;

                    $nextSeq = (Student::max('id') ?? 0) + 1;
                    $uid = 'STU' . date('Y') . str_pad($nextSeq, 4, '0', STR_PAD_LEFT);
                    Student::create([
                        'student_uid' => $uid,
                        'admission_number' => 'ADM-' . date('Y') . '-' . str_pad($nextSeq, 4, '0', STR_PAD_LEFT),
                        'full_name' => (string) $cells[0],
                        'gender' => in_array(strtolower($cells[1] ?? 'male'), ['male', 'female', 'other']) ? strtolower($cells[1]) : 'male',
                        'dob' => !empty($cells[2]) ? date('Y-m-d', strtotime((string) $cells[2])) : '2012-01-01',
                        'phone' => (string) ($cells[3] ?? ''),
                        'admission_date' => now()->toDateString(),
                        'current_class_id' => $defaultClass->id,
                        'current_division_id' => $defaultDiv->id,
                        'current_academic_year_id' => $year->id,
                        'roll_number' => str_pad($nextSeq, 2, '0', STR_PAD_LEFT),
                        'status' => 'active',
                    ]);
                    $count++;
                }
                break;
            }
        });
        $reader->close();

        return back()->with('success', "Imported $count student(s) from Excel.");
    }

    public function destroy(Student $student)
    {
        $student->delete();
        AuditService::log('student_deleted', Student::class, $student->id);
        return redirect()->route('students.index')->with('success', 'Student archived.');
    }
}
