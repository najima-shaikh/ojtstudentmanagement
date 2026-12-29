<?php

use App\Http\Controllers\Academic\AcademicYearController;
use App\Http\Controllers\Academic\ClassController;
use App\Http\Controllers\Academic\SubjectController;
use App\Http\Controllers\AchievementController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AdmissionController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\BehaviourController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\CurriculumController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ExaminationController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\FeeController;
use App\Http\Controllers\HealthRecordController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\HomeworkController;
use App\Http\Controllers\HostelController;
use App\Http\Controllers\HouseController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\MarkController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ParentController;
use App\Http\Controllers\Portal\ParentPortalController;
use App\Http\Controllers\Portal\StudentPortalController;
use App\Http\Controllers\PtmController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ResultController;
use App\Http\Controllers\SportController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\TimetableController;
use App\Http\Controllers\TransportController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/sitemap.xml', [HomeController::class, 'sitemap'])->name('sitemap');

// Public Auth — Separate Portal Login Pages (Reference-Style)
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post')->middleware('throttle:10,1');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::get('/studentlogin', [AuthController::class, 'showStudentLogin'])->name('login.student');
Route::get('/stafflogin', [AuthController::class, 'showStaffLogin'])->name('login.staff');
Route::get('/teacherlogin', fn () => redirect()->route('login.staff'));
Route::get('/accountantlogin', fn () => redirect()->route('login.staff'));
Route::get('/librarianlogin', fn () => redirect()->route('login.staff'));
Route::get('/adminlogin', [AuthController::class, 'showAdminLogin'])->name('login.admin');

Route::post('/login', [AuthController::class, 'login'])->name('login.post')->middleware('throttle:15,1');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

Route::get('/online-admission', [AdmissionController::class, 'publicForm'])->name('public.admission');
Route::post('/online-admission', [AdmissionController::class, 'store'])->name('public.admission.store');
Route::get('/verify-certificate/{hash}', [CertificateController::class, 'verify'])->name('certificates.verify');

Route::post('/locale', function (Request $request) {
    $locale = in_array($request->locale, ['en', 'hi', 'mr']) ? $request->locale : 'en';
    session(['locale' => $locale]);
    if (auth()->check()) {
        auth()->user()->update(['locale' => $locale]);
    }
    return back();
})->name('locale.switch');

Route::middleware(['auth', 'active.user'])->group(function () {
    // Mandatory first-login password change for Admin-created Staff accounts
    Route::get('/first-login/change-password', [AuthController::class, 'showFirstLoginPassword'])->name('first-login.password');
    Route::put('/first-login/change-password', [AuthController::class, 'updateFirstLoginPassword'])->name('first-login.password.update');
});

Route::middleware(['auth', 'active.user', 'force.password.change'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile & Notifications (All authenticated users)
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password', [AuthController::class, 'updatePassword'])->name('profile.password');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');

    // Shared Modules (Events, Leaves, PTM, Announcements, Feedback, Certificates)
    Route::get('/events', [EventController::class, 'index'])->name('events.index');
    Route::get('/leaves', [LeaveController::class, 'index'])->name('leaves.index');
    Route::post('/leaves', [LeaveController::class, 'store'])->name('leaves.store');
    Route::get('/ptm', [PtmController::class, 'index'])->name('ptm.index');
    Route::post('/ptm', [PtmController::class, 'store'])->name('ptm.store');
    Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements.index');
    Route::get('/feedback', [FeedbackController::class, 'index'])->name('feedback.index');
    Route::post('/feedback', [FeedbackController::class, 'store'])->name('feedback.store');
    Route::get('/certificates', [CertificateController::class, 'index'])->name('certificates.index');
    Route::post('/certificates', [CertificateController::class, 'store'])->name('certificates.store');
    Route::get('/certificates/{certificate}/pdf', [CertificateController::class, 'downloadPdf'])->name('certificates.pdf');

    // Student Portal
    Route::middleware('role:student')->prefix('student-portal')->name('portal.student.')->group(function () {
        Route::get('/dashboard', [StudentPortalController::class, 'dashboard'])->name('dashboard');
        Route::get('/attendance', [StudentPortalController::class, 'attendance'])->name('attendance');
        Route::get('/results', [StudentPortalController::class, 'results'])->name('results');
        Route::get('/homework', [StudentPortalController::class, 'homework'])->name('homework');
        Route::post('/homework/{homework}/submit', [StudentPortalController::class, 'submitHomework'])->name('homework.submit');
        Route::get('/materials', [StudentPortalController::class, 'materials'])->name('materials');
        Route::get('/timetable', [StudentPortalController::class, 'timetable'])->name('timetable');
        Route::get('/fees', [StudentPortalController::class, 'fees'])->name('fees');
    });

    // Parent Portal
    Route::middleware('role:parent')->prefix('parent-portal')->name('portal.parent.')->group(function () {
        Route::get('/dashboard', [ParentPortalController::class, 'dashboard'])->name('dashboard');
        Route::get('/children', [ParentPortalController::class, 'children'])->name('children');
        Route::get('/children/{student}', [ParentPortalController::class, 'showChild'])->name('children.show');
    });

    // Report Card, Fee Receipt & Timetable PDFs (Authorized Staff, Student)
    Route::get('/results/{reportCard}/pdf', [ResultController::class, 'downloadPdf'])->name('results.pdf');
    Route::get('/fees/payments/{payment}/receipt', [FeeController::class, 'receiptPdf'])->name('fees.receipt');
    Route::get('/timetable/pdf', [TimetableController::class, 'exportPdf'])->name('timetable.pdf');

    // Staff & Admin Academic Operations
    Route::middleware('role:super_admin,school_admin,principal,teacher')->group(function () {
        Route::get('/students', [StudentController::class, 'index'])->name('students.index');
        Route::get('/students/create', [StudentController::class, 'create'])->name('students.create');
        Route::post('/students', [StudentController::class, 'store'])->name('students.store');
        Route::get('/students/export-excel', [StudentController::class, 'exportExcel'])->name('students.export');
        Route::post('/students/import-excel', [StudentController::class, 'importExcel'])->name('students.import');
        Route::post('/students/promote', [StudentController::class, 'promote'])->name('students.promote');
        Route::get('/students/{student}', [StudentController::class, 'show'])->name('students.show');
        Route::get('/students/{student}/edit', [StudentController::class, 'edit'])->name('students.edit');
        Route::put('/students/{student}', [StudentController::class, 'update'])->name('students.update');
        Route::delete('/students/{student}', [StudentController::class, 'destroy'])->name('students.destroy');
        Route::post('/students/{student}/documents', [StudentController::class, 'uploadDocument'])->name('students.documents');
        Route::get('/students/{student}/id-card', [StudentController::class, 'idCardPdf'])->name('students.id-card');

        Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
        Route::post('/attendance', [AttendanceController::class, 'store'])->name('attendance.store');
        Route::post('/attendance/qr', [AttendanceController::class, 'qrMark'])->name('attendance.qr');
        Route::post('/attendance/corrections/{correction}', [AttendanceController::class, 'reviewCorrection'])->name('attendance.correction');

        Route::get('/examinations', [ExaminationController::class, 'index'])->name('examinations.index');
        Route::post('/examinations', [ExaminationController::class, 'store'])->name('examinations.store');
        Route::post('/examinations/{examination}/subjects', [ExaminationController::class, 'addSubject'])->name('examinations.subjects');
        Route::delete('/examinations/subjects/{examSubject}', [ExaminationController::class, 'destroySubject'])->name('examinations.subjects.destroy');
        Route::post('/examinations/{examination}/publish', [ExaminationController::class, 'togglePublish'])->name('examinations.publish');
        Route::delete('/examinations/{examination}', [ExaminationController::class, 'destroy'])->name('examinations.destroy');

        Route::get('/marks', [MarkController::class, 'index'])->name('marks.index');
        Route::post('/marks', [MarkController::class, 'store'])->name('marks.store');

        Route::get('/results', [ResultController::class, 'index'])->name('results.index');
        Route::post('/results/generate', [ResultController::class, 'generate'])->name('results.generate');

        Route::get('/timetable', [TimetableController::class, 'index'])->name('timetable.index');
        Route::post('/timetable', [TimetableController::class, 'store'])->name('timetable.store');
        Route::delete('/timetable/{timetable}', [TimetableController::class, 'destroy'])->name('timetable.destroy');

        Route::get('/homework', [HomeworkController::class, 'index'])->name('homework.index');
        Route::get('/homework/create', [HomeworkController::class, 'index'])->name('homework.create');
        Route::post('/homework', [HomeworkController::class, 'store'])->name('homework.store');
        Route::get('/homework/{homework}', [HomeworkController::class, 'show'])->name('homework.show');
        Route::post('/homework/submissions/{submission}/grade', [HomeworkController::class, 'gradeSubmission'])->name('homework.grade');
        Route::delete('/homework/{homework}', [HomeworkController::class, 'destroy'])->name('homework.destroy');

        Route::get('/curriculum', [CurriculumController::class, 'index'])->name('curriculum.index');
        Route::post('/curriculum/chapters', [CurriculumController::class, 'storeChapter'])->name('curriculum.chapters.store');
        Route::post('/curriculum/chapters/{chapter}/progress', [CurriculumController::class, 'updateProgress'])->name('curriculum.chapters.progress');
        Route::post('/curriculum/materials', [CurriculumController::class, 'storeMaterial'])->name('curriculum.materials.store');

        Route::get('/activities', [ActivityController::class, 'index'])->name('activities.index');
        Route::post('/activities', [ActivityController::class, 'store'])->name('activities.store');
        Route::post('/activities/{activity}/participants', [ActivityController::class, 'addParticipant'])->name('activities.participants');
        Route::delete('/activities/{activity}', [ActivityController::class, 'destroy'])->name('activities.destroy');

        Route::get('/sports', [SportController::class, 'index'])->name('sports.index');
        Route::post('/sports', [SportController::class, 'store'])->name('sports.store');
        Route::post('/sports/{sportsEvent}/participants', [SportController::class, 'addParticipant'])->name('sports.participants');
        Route::delete('/sports/{sportsEvent}', [SportController::class, 'destroy'])->name('sports.destroy');

        Route::get('/houses', [HouseController::class, 'index'])->name('houses.index');
        Route::post('/houses/assign', [HouseController::class, 'assignMember'])->name('houses.assign');
        Route::post('/houses/{house}/points', [HouseController::class, 'awardPoints'])->name('houses.points');

        Route::get('/behaviour', [BehaviourController::class, 'index'])->name('behaviour.index');
        Route::post('/behaviour', [BehaviourController::class, 'store'])->name('behaviour.store');

        Route::get('/achievements', [AchievementController::class, 'index'])->name('achievements.index');
        Route::post('/achievements', [AchievementController::class, 'store'])->name('achievements.store');

        Route::post('/leaves/{leave}/review', [LeaveController::class, 'review'])->name('leaves.review');
        Route::post('/ptm/{ptm}/status', [PtmController::class, 'updateStatus'])->name('ptm.status');
        Route::post('/announcements', [AnnouncementController::class, 'store'])->name('announcements.store');
        Route::delete('/announcements/{announcement}', [AnnouncementController::class, 'destroy'])->name('announcements.destroy');
    });

    // Finance (Admin, Principal, Accountant)
    Route::middleware('role:super_admin,school_admin,principal,accountant')->group(function () {
        Route::get('/fees', [FeeController::class, 'index'])->name('fees.index');
        Route::post('/fees/structures', [FeeController::class, 'storeStructure'])->name('fees.structures.store');
        Route::post('/fees/assign-student', [FeeController::class, 'assignToStudent'])->name('fees.assign-student');
        Route::post('/fees/{studentFee}/collect', [FeeController::class, 'collectPayment'])->name('fees.collect');
        Route::post('/fees/{studentFee}/discount', [FeeController::class, 'applyDiscount'])->name('fees.discount');
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/pdf', [ReportController::class, 'exportPdf'])->name('reports.pdf');
    });

    // Library (Admin, Principal, Librarian)
    Route::middleware('role:super_admin,school_admin,principal,librarian')->group(function () {
        Route::get('/library', [LibraryController::class, 'index'])->name('library.index');
        Route::post('/library/books', [LibraryController::class, 'storeBook'])->name('library.books.store');
        Route::post('/library/issue', [LibraryController::class, 'issueBook'])->name('library.issue');
        Route::post('/library/return/{bookIssue}', [LibraryController::class, 'returnBook'])->name('library.return');
        Route::delete('/library/books/{book}', [LibraryController::class, 'destroyBook'])->name('library.books.destroy');
    });

    // Transport (Admin, Principal, Transport Manager)
    Route::middleware('role:super_admin,school_admin,principal,transport_manager')->group(function () {
        Route::get('/transport', [TransportController::class, 'index'])->name('transport.index');
        Route::post('/transport/vehicles', [TransportController::class, 'storeVehicle'])->name('transport.vehicles.store');
        Route::post('/transport/routes', [TransportController::class, 'storeRoute'])->name('transport.routes.store');
        Route::post('/transport/allocate', [TransportController::class, 'allocate'])->name('transport.allocate');
    });

    // Admin & Principal Only
    Route::middleware('role:super_admin,school_admin,principal')->group(function () {
        Route::get('/teachers', [TeacherController::class, 'index'])->name('teachers.index');
        Route::post('/teachers', [TeacherController::class, 'store'])->name('teachers.store');
        Route::get('/teachers/{teacher}', [TeacherController::class, 'show'])->name('teachers.show');
        Route::post('/teachers/{teacher}/assign', [TeacherController::class, 'assign'])->name('teachers.assign');
        Route::post('/teachers/attendance', [TeacherController::class, 'markAttendance'])->name('teachers.attendance');
        Route::delete('/teachers/{teacher}', [TeacherController::class, 'destroy'])->name('teachers.destroy');

        Route::get('/parents', [ParentController::class, 'index'])->name('parents.index');
        Route::post('/parents', [ParentController::class, 'store'])->name('parents.store');
        Route::post('/parents/{parent}/link', [ParentController::class, 'linkStudent'])->name('parents.link');

        Route::prefix('academics')->name('academics.')->group(function () {
            Route::get('/classes', [ClassController::class, 'index'])->name('classes.index');
            Route::post('/classes', [ClassController::class, 'store'])->name('classes.store');
            Route::post('/divisions', [ClassController::class, 'storeDivision'])->name('divisions.store');
            Route::delete('/divisions/{division}', [ClassController::class, 'destroyDivision'])->name('divisions.destroy');
            Route::post('/classes/{schoolClass}/subjects', [ClassController::class, 'syncSubjects'])->name('classes.subjects');

            Route::get('/subjects', [SubjectController::class, 'index'])->name('subjects.index');
            Route::post('/subjects', [SubjectController::class, 'store'])->name('subjects.store');
            Route::put('/subjects/{subject}', [SubjectController::class, 'update'])->name('subjects.update');
            Route::delete('/subjects/{subject}', [SubjectController::class, 'destroy'])->name('subjects.destroy');

            Route::get('/years', [AcademicYearController::class, 'index'])->name('years.index');
            Route::post('/years', [AcademicYearController::class, 'store'])->name('years.store');
            Route::post('/years/{academicYear}/current', [AcademicYearController::class, 'setCurrent'])->name('years.current');
        });

        Route::get('/admissions', [AdmissionController::class, 'index'])->name('admissions.index');
        Route::post('/admissions/{admission}/review', [AdmissionController::class, 'review'])->name('admissions.review');

        Route::post('/certificates/{certificate}/issue', [CertificateController::class, 'issue'])->name('certificates.issue');
        Route::post('/events', [EventController::class, 'store'])->name('events.store');
        Route::delete('/events/{event}', [EventController::class, 'destroy'])->name('events.destroy');
        Route::get('/health', [HealthRecordController::class, 'index'])->name('health.index');
        Route::post('/health', [HealthRecordController::class, 'store'])->name('health.store');
        Route::get('/hostel', [HostelController::class, 'index'])->name('hostel.index');
        Route::post('/hostel/rooms', [HostelController::class, 'storeRoom'])->name('hostel.rooms.store');
        Route::post('/hostel/allocate', [HostelController::class, 'allocate'])->name('hostel.allocate');
        Route::post('/feedback/{feedback}/respond', [FeedbackController::class, 'respond'])->name('feedback.respond');

        Route::prefix('admin')->name('admin.')->group(function () {
            Route::get('/users', [UserController::class, 'index'])->name('users.index');
            Route::post('/users', [UserController::class, 'store'])->name('users.store');
            Route::post('/users/{user}/toggle', [UserController::class, 'toggleStatus'])->name('users.toggle');
            Route::post('/users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');
            Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
            Route::get('/audit-logs', [UserController::class, 'auditLogs'])->name('audit-logs.index');

            Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
            Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');
            Route::post('/settings/grading', [SettingController::class, 'storeGradingRule'])->name('settings.grading.store');
            Route::delete('/settings/grading/{rule}', [SettingController::class, 'destroyGradingRule'])->name('settings.grading.destroy');
        });
    });
});
