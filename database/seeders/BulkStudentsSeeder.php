<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\FeeStructure;
use App\Models\House;
use App\Models\HouseMember;
use App\Models\Payment;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\StudentEnrollment;
use App\Models\StudentFee;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BulkStudentsSeeder extends Seeder
{
    public function run(): void
    {
        $year = AcademicYear::current();
        $classes = SchoolClass::with('divisions')->orderBy('numeric_level')->get();
        $houses = House::all();
        $admin = User::where('email', 'admin@school.edu')->first() ?? User::first();
        $accountant = User::where('email', 'accountant@school.edu')->first() ?? $admin;

        $maleFirst = [
            'Aarav', 'Vivaan', 'Aditya', 'Vihaan', 'Arjun', 'Sai', 'Reyansh', 'Ayaan', 'Krishna', 'Ishaan',
            'Shaurya', 'Atharva', 'Advait', 'Pranav', 'Rohan', 'Siddharth', 'Kabir', 'Omkar', 'Dev', 'Aryan',
            'Nikhil', 'Kunal', 'Tushar', 'Harsh', 'Yash', 'Varun', 'Tanmay', 'Samarth', 'Vedant', 'Rishi',
        ];
        $femaleFirst = [
            'Aarohi', 'Ananya', 'Diya', 'Prisha', 'Saanvi', 'Ishita', 'Tanvi', 'Kavya', 'Riya', 'Sneha',
            'Aadhya', 'Myra', 'Ira', 'Anvi', 'Pari', 'Siya', 'Meera', 'Nandini', 'Shruti', 'Pooja',
            'Neha', 'Komal', 'Sakshi', 'Vaishnavi', 'Mrunal', 'Siddhi', 'Rutuja', 'Gauri', 'Kalyani', 'Avani',
        ];
        $lastNames = [
            'Sharma', 'Patil', 'Deshmukh', 'Kulkarni', 'Joshi', 'Pawar', 'Shinde', 'More', 'Jadhav', 'Chavan',
            'Sawant', 'Bhosale', 'Kale', 'Gaikwad', 'Kamble', 'Gokhale', 'Verma', 'Gupta', 'Nair', 'Iyer',
            'Mehta', 'Shah', 'Rao', 'Naik', 'Mane', 'Salunkhe', 'Thorat', 'Jagtap', 'Phadke', 'Deshpande',
        ];
        $bloodGroups = ['O+', 'A+', 'B+', 'AB+', 'O-', 'A-'];
        $methods = ['upi', 'cash', 'online', 'bank_transfer'];
        $today = now()->toDateString();

        $nextSeq = (int) (Student::withTrashed()->max('id') ?? 0) + 1;
        $nextPaymentSeq = (int) (Payment::max('id') ?? 0) + 1;

        DB::transaction(function () use (
            $classes, $year, $houses, $admin, $accountant,
            $maleFirst, $femaleFirst, $lastNames, $bloodGroups, $methods,
            $today, &$nextSeq, &$nextPaymentSeq
        ) {
            foreach ($classes as $cls) {
                $existingCount = Student::where('current_class_id', $cls->id)->count();
                $needed = max(0, 50 - $existingCount);

                if ($needed === 0) {
                    continue;
                }

                // Ensure a Tuition FeeStructure exists for this class
                $feeAmount = 14000 + (($cls->numeric_level - 5) * 1500);
                $feeStruct = FeeStructure::firstOrCreate(
                    ['title' => "Annual Tuition Fee - {$cls->name}", 'academic_year_id' => $year->id],
                    [
                        'school_class_id' => $cls->id,
                        'fee_type' => 'tuition',
                        'amount' => $feeAmount,
                        'due_date' => now()->addMonths(2)->toDateString(),
                    ]
                );

                $divisions = $cls->divisions->values();
                $divCount = max(1, $divisions->count());

                for ($i = 0; $i < $needed; $i++) {
                    $seq = $nextSeq++;
                    $sUid = 'STU2026' . str_pad($seq, 4, '0', STR_PAD_LEFT);
                    while (Student::withTrashed()->where('student_uid', $sUid)->exists()) {
                        $seq = $nextSeq++;
                        $sUid = 'STU2026' . str_pad($seq, 4, '0', STR_PAD_LEFT);
                    }

                    $gender = ($i % 2 === 0) ? 'male' : 'female';
                    $firstName = $gender === 'male'
                        ? $maleFirst[($seq + $cls->numeric_level) % count($maleFirst)]
                        : $femaleFirst[($seq + $cls->numeric_level) % count($femaleFirst)];
                    $lastName = $lastNames[($seq * 3 + $cls->numeric_level) % count($lastNames)];
                    $fullName = "{$firstName} {$lastName}";

                    $div = $divisions[$i % $divCount];
                    $rollNumber = str_pad($existingCount + $i + 1, 2, '0', STR_PAD_LEFT);
                    $email = strtolower($firstName . '.' . $lastName . $seq) . '@student.school.edu';

                    $student = Student::create([
                        'user_id' => null,
                        'student_uid' => $sUid,
                        'admission_number' => 'ADM-2026-' . str_pad($seq, 4, '0', STR_PAD_LEFT),
                        'full_name' => $fullName,
                        'dob' => (2026 - ($cls->numeric_level + 5)) . '-' . str_pad(($seq % 12) + 1, 2, '0', STR_PAD_LEFT) . '-' . str_pad(($seq % 28) + 1, 2, '0', STR_PAD_LEFT),
                        'gender' => $gender,
                        'blood_group' => $bloodGroups[$seq % count($bloodGroups)],
                        'email' => $email,
                        'phone' => '9823' . str_pad($seq, 6, '0', STR_PAD_LEFT),
                        'admission_date' => '2026-06-05',
                        'address' => 'Pune, Maharashtra',
                        'status' => 'active',
                        'current_class_id' => $cls->id,
                        'current_division_id' => $div->id,
                        'current_academic_year_id' => $year->id,
                        'roll_number' => $rollNumber,
                    ]);

                    StudentEnrollment::firstOrCreate(
                        ['student_id' => $student->id, 'academic_year_id' => $year->id],
                        [
                            'school_class_id' => $cls->id,
                            'division_id' => $div->id,
                            'roll_number' => $rollNumber,
                            'status' => 'enrolled',
                        ]
                    );

                    if ($houses->isNotEmpty()) {
                        HouseMember::firstOrCreate(
                            ['student_id' => $student->id, 'academic_year_id' => $year->id],
                            ['house_id' => $houses[$seq % $houses->count()]->id]
                        );
                    }

                    // Today's attendance (realistic mix: ~85% present, ~10% absent, ~5% late)
                    $attStatus = ($seq % 10 === 0) ? 'absent' : (($seq % 15 === 0) ? 'late' : 'present');
                    Attendance::firstOrCreate(
                        ['student_id' => $student->id, 'date' => $today],
                        [
                            'academic_year_id' => $year->id,
                            'school_class_id' => $cls->id,
                            'division_id' => $div->id,
                            'status' => $attStatus,
                            'marked_by' => $admin?->id,
                        ]
                    );

                    // Fee record (mix of paid / partial / pending)
                    $paid = match ($seq % 4) {
                        0 => $feeAmount,
                        1 => (int) round($feeAmount * 0.6),
                        2 => 0,
                        default => (int) round($feeAmount * 0.4),
                    };
                    $feeStatus = $paid >= $feeAmount ? 'paid' : ($paid > 0 ? 'partial' : 'pending');

                    $sf = StudentFee::create([
                        'student_id' => $student->id,
                        'fee_structure_id' => $feeStruct->id,
                        'academic_year_id' => $year->id,
                        'total_amount' => $feeAmount,
                        'paid_amount' => $paid,
                        'status' => $feeStatus,
                        'due_date' => $feeStruct->due_date,
                    ]);

                    if ($paid > 0) {
                        $pSeq = $nextPaymentSeq++;
                        Payment::create([
                            'student_fee_id' => $sf->id,
                            'student_id' => $student->id,
                            'receipt_number' => 'RCP-2026-' . str_pad($pSeq, 5, '0', STR_PAD_LEFT),
                            'amount' => $paid,
                            'payment_method' => $methods[$seq % count($methods)],
                            'payment_date' => now()->subDays($seq % 20)->toDateString(),
                            'collected_by' => $accountant?->id,
                        ]);
                    }
                }
            }
        });
    }
}
