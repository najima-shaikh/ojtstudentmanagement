<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\BookIssue;
use App\Models\Payment;
use App\Models\ReportCard;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\StudentFee;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        $classes = SchoolClass::withCount('students')->orderBy('numeric_level')->get();
        $totalCollected = Payment::sum('amount');
        $totalPending = StudentFee::whereIn('status', ['pending', 'partial', 'overdue'])
            ->selectRaw('COALESCE(SUM(total_amount - discount_amount + fine_amount - paid_amount), 0) as pending')
            ->value('pending');
        $toppers = ReportCard::with(['student', 'schoolClass', 'examination'])->orderByDesc('percentage')->take(10)->get();
        $overdueBooks = BookIssue::with(['book', 'student'])->where('status', 'issued')->whereDate('due_date', '<', now())->get();

        return view('modules.reports.index', compact('classes', 'totalCollected', 'totalPending', 'toppers', 'overdueBooks'));
    }

    public function exportPdf(Request $request)
    {
        $type = $request->input('type', 'students');
        $classes = SchoolClass::withCount('students')->orderBy('numeric_level')->get();
        $students = Student::with(['currentClass', 'currentDivision'])->orderBy('current_class_id')->get();
        $payments = Payment::with(['student', 'studentFee.feeStructure'])->latest('payment_date')->take(50)->get();
        $toppers = ReportCard::with(['student', 'schoolClass', 'examination'])->orderByDesc('percentage')->take(20)->get();

        $pdf = Pdf::loadView('pdf.summary-report', compact('type', 'classes', 'students', 'payments', 'toppers'));
        return $pdf->download('School-Report-' . $type . '-' . date('Ymd') . '.pdf');
    }
}
