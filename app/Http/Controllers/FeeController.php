<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\FeeStructure;
use App\Models\Payment;
use App\Models\Scholarship;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\StudentFee;
use App\Services\AuditService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FeeController extends Controller
{
    public function index(Request $request)
    {
        $structures = FeeStructure::with(['schoolClass', 'academicYear'])->latest('id')->get();
        $scholarships = Scholarship::where('is_active', true)->get();
        $classes = SchoolClass::orderBy('numeric_level')->get();
        $academicYears = AcademicYear::orderByDesc('start_date')->get();
        $allStudents = Student::with('currentClass')->where('status', 'active')->orderBy('full_name')->get();

        // Global Summary KPIs
        $summary = [
            'expected' => (float) StudentFee::selectRaw('COALESCE(SUM(total_amount - discount_amount + fine_amount), 0) as v')->value('v'),
            'collected' => (float) Payment::sum('amount'),
            'pending' => (float) StudentFee::whereIn('status', ['pending', 'partial', 'overdue'])
                ->selectRaw('COALESCE(SUM(GREATEST(0, total_amount - discount_amount + fine_amount - paid_amount)), 0) as v')
                ->value('v'),
            'paid_count' => StudentFee::where('status', 'paid')->count(),
            'pending_count' => StudentFee::whereIn('status', ['pending', 'partial', 'overdue'])->count(),
        ];

        $query = StudentFee::with(['student.currentClass', 'student.currentDivision', 'feeStructure', 'scholarship', 'payments']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('class_id')) {
            $query->whereHas('student', fn ($q) => $q->where('current_class_id', $request->class_id));
        }
        if ($request->filled('search')) {
            $s = $request->search;
            $query->whereHas('student', fn ($q) => $q->where('full_name', 'like', "%$s%")
                ->orWhere('student_uid', 'like', "%$s%")
                ->orWhere('admission_number', 'like', "%$s%"));
        }

        $studentFees = $query->latest('id')->paginate(20)->withQueryString();
        $recentPayments = Payment::with(['student.currentClass', 'studentFee.feeStructure', 'collector'])
            ->latest('id')->take(15)->get();

        return view('modules.fees.index', compact(
            'summary', 'structures', 'scholarships', 'classes',
            'academicYears', 'allStudents', 'studentFees', 'recentPayments'
        ));
    }

    public function storeStructure(Request $request)
    {
        $data = $request->validate([
            'academic_year_id' => ['required', 'exists:academic_years,id'],
            'school_class_id' => ['nullable', 'exists:school_classes,id'],
            'fee_type' => ['required', 'in:admission,tuition,examination,library,transport,other'],
            'title' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0'],
            'due_date' => ['nullable', 'date'],
        ]);

        $structure = FeeStructure::create($data);

        $assignedCount = 0;
        if ($request->boolean('assign_to_class') && $data['school_class_id']) {
            $students = Student::where('current_class_id', $data['school_class_id'])->where('status', 'active')->get();
            foreach ($students as $student) {
                StudentFee::firstOrCreate(
                    ['student_id' => $student->id, 'fee_structure_id' => $structure->id],
                    [
                        'academic_year_id' => $data['academic_year_id'],
                        'total_amount' => $data['amount'],
                        'due_date' => $data['due_date'] ?? null,
                        'status' => 'pending',
                    ]
                );
                $assignedCount++;
            }
        }

        return back()->with('success', "Fee structure created" . ($assignedCount ? " and assigned to {$assignedCount} student(s)." : '.'));
    }

    public function assignToStudent(Request $request)
    {
        $data = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'fee_structure_id' => ['required', 'exists:fee_structures,id'],
            'discount_amount' => ['nullable', 'numeric', 'min:0'],
        ]);

        $structure = FeeStructure::findOrFail($data['fee_structure_id']);
        StudentFee::updateOrCreate(
            ['student_id' => $data['student_id'], 'fee_structure_id' => $structure->id],
            [
                'academic_year_id' => $structure->academic_year_id,
                'total_amount' => $structure->amount,
                'discount_amount' => $data['discount_amount'] ?? 0,
                'due_date' => $structure->due_date,
                'status' => 'pending',
            ]
        );

        return back()->with('success', 'Fee assigned to student successfully.');
    }

    public function applyDiscount(Request $request, StudentFee $studentFee)
    {
        $data = $request->validate([
            'discount_amount' => ['required', 'numeric', 'min:0'],
            'fine_amount' => ['nullable', 'numeric', 'min:0'],
        ]);

        $studentFee->discount_amount = $data['discount_amount'];
        if (isset($data['fine_amount'])) {
            $studentFee->fine_amount = $data['fine_amount'];
        }
        $netDue = max(0, $studentFee->total_amount - $studentFee->discount_amount + $studentFee->fine_amount);
        $studentFee->status = $studentFee->paid_amount >= $netDue ? 'paid' : ($studentFee->paid_amount > 0 ? 'partial' : 'pending');
        $studentFee->save();

        return back()->with('success', 'Discount / fine updated for student.');
    }

    public function collectPayment(Request $request, StudentFee $studentFee)
    {
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:1'],
            'payment_method' => ['required', 'in:cash,upi,bank_transfer,cheque,online'],
            'fine_amount' => ['nullable', 'numeric', 'min:0'],
            'transaction_ref' => ['nullable', 'string', 'max:100'],
            'remarks' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($data, $studentFee) {
            if (!empty($data['fine_amount'])) {
                $studentFee->fine_amount += $data['fine_amount'];
            }
            $studentFee->paid_amount += $data['amount'];
            $netDue = $studentFee->total_amount - $studentFee->discount_amount + $studentFee->fine_amount;
            $studentFee->status = $studentFee->paid_amount >= $netDue ? 'paid' : 'partial';
            $studentFee->save();

            $seq = (Payment::max('id') ?? 0) + 1;
            Payment::create([
                'student_fee_id' => $studentFee->id,
                'student_id' => $studentFee->student_id,
                'receipt_number' => 'RCP-' . date('Ymd') . '-' . str_pad($seq, 4, '0', STR_PAD_LEFT),
                'amount' => $data['amount'],
                'payment_method' => $data['payment_method'],
                'transaction_ref' => $data['transaction_ref'] ?? null,
                'payment_date' => now()->toDateString(),
                'collected_by' => auth()->id(),
                'remarks' => $data['remarks'] ?? null,
            ]);

            AuditService::log('fee_payment_collected', StudentFee::class, $studentFee->id, null, ['amount' => $data['amount']]);
        });

        return back()->with('success', 'Payment of ₹' . number_format($data['amount'], 2) . ' recorded and receipt generated.');
    }

    public function receiptPdf(Payment $payment)
    {
        $payment->load(['student.currentClass', 'student.currentDivision', 'studentFee.feeStructure', 'collector']);
        $pdf = Pdf::loadView('pdf.fee-receipt', compact('payment'));
        return $pdf->download('Receipt-' . $payment->receipt_number . '.pdf');
    }
}
