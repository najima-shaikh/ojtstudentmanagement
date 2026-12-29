<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\Student;
use App\Services\QrCodeService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CertificateController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $query = Certificate::with('student.currentClass');
        if ($user->hasRole('student') && $user->student) {
            $query->where('student_id', $user->student->id);
        }
        $certificates = $query->latest('id')->paginate(15);
        $students = Student::where('status', 'active')->orderBy('full_name')->get();
        return view('modules.certificates.index', compact('certificates', 'students'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'certificate_type' => ['required', 'in:bonafide,leaving,transfer,character,study,fee,id_card'],
            'purpose' => ['nullable', 'string', 'max:255'],
        ]);

        $seq = (Certificate::max('id') ?? 0) + 1;
        $isAdmin = auth()->user()->hasAnyRole(['super_admin', 'school_admin', 'principal']);

        Certificate::create([
            'certificate_number' => 'CERT-' . date('Y') . '-' . str_pad($seq, 4, '0', STR_PAD_LEFT),
            'student_id' => $data['student_id'],
            'certificate_type' => $data['certificate_type'],
            'purpose' => $data['purpose'] ?? null,
            'status' => $isAdmin ? 'issued' : 'pending',
            'issued_date' => $isAdmin ? now()->toDateString() : null,
            'issued_by' => $isAdmin ? auth()->id() : null,
            'verification_hash' => Str::random(32),
        ]);

        return back()->with('success', 'Certificate request created.');
    }

    public function issue(Certificate $certificate)
    {
        $certificate->update([
            'status' => 'issued',
            'issued_date' => now()->toDateString(),
            'issued_by' => auth()->id(),
        ]);
        return back()->with('success', 'Certificate issued.');
    }

    public function downloadPdf(Certificate $certificate)
    {
        $certificate->load(['student.currentClass', 'student.currentDivision', 'student.currentAcademicYear']);
        $verifyUrl = route('certificates.verify', $certificate->verification_hash);
        $qrSvg = base64_encode(QrCodeService::svg($verifyUrl));
        $pdf = Pdf::loadView('pdf.certificate', compact('certificate', 'qrSvg'));
        return $pdf->download($certificate->certificate_number . '.pdf');
    }

    public function verify(string $hash)
    {
        $certificate = Certificate::with('student.currentClass')->where('verification_hash', $hash)->first();
        return view('modules.certificates.verify', compact('certificate'));
    }
}
