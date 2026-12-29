<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Announcement;
use App\Models\Attendance;
use App\Models\BookIssue;
use App\Models\Division;
use App\Models\Examination;
use App\Models\FeedbackComplaint;
use App\Models\Homework;
use App\Models\LeaveRequest;
use App\Models\ParentProfile;
use App\Models\Payment;
use App\Models\SchoolClass;
use App\Models\SchoolEvent;
use App\Models\SportsEvent;
use App\Models\Student;
use App\Models\StudentFee;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\TransportRoute;
use App\Models\TransportVehicle;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user()->load('roles');
        $role = $user->primaryRoleSlug();

        if ($role === 'student') {
            return redirect()->route('portal.student.dashboard');
        }
        if ($role === 'parent') {
            return redirect()->route('portal.parent.dashboard');
        }

        $today = now()->toDateString();
        $cacheKey = 'dashboard_data_' . $today;

        if (request()->boolean('refresh')) {
            Cache::forget($cacheKey);
        }

        $shared = Cache::remember($cacheKey, 300, function () use ($today) {
            // Single round-trip aggregate query (cuts 16 remote Supabase queries down to 1!)
            $agg = DB::selectOne("
                SELECT
                    (SELECT COUNT(*) FROM students WHERE deleted_at IS NULL) AS total_students,
                    (SELECT COUNT(*) FROM students WHERE status = 'active' AND deleted_at IS NULL) AS active_students,
                    (SELECT COUNT(*) FROM students WHERE status != 'active' AND deleted_at IS NULL) AS inactive_students,
                    (SELECT COUNT(*) FROM teachers WHERE is_active = true AND deleted_at IS NULL) AS total_teachers,
                    (SELECT COUNT(*) FROM parents WHERE deleted_at IS NULL) AS total_parents,
                    (SELECT COUNT(*) FROM school_classes WHERE is_active = true) AS total_classes,
                    (SELECT COUNT(*) FROM divisions) AS total_divisions,
                    (SELECT COUNT(*) FROM subjects WHERE is_active = true) AS total_subjects,
                    (SELECT COUNT(*) FROM attendances WHERE date = ? AND status = 'present') AS today_present,
                    (SELECT COUNT(*) FROM attendances WHERE date = ? AND status = 'absent') AS today_absent,
                    (SELECT COALESCE(SUM(amount), 0) FROM payments) AS fees_collected,
                    (SELECT COALESCE(SUM(total_amount - discount_amount + fine_amount - paid_amount), 0) FROM student_fees WHERE status IN ('pending', 'partial', 'overdue')) AS pending_fees,
                    (SELECT COUNT(*) FROM examinations WHERE start_date >= ?) AS upcoming_exams,
                    (SELECT COUNT(*) FROM school_events WHERE start_date >= ?) AS upcoming_events,
                    (SELECT COUNT(*) FROM leave_requests WHERE status = 'pending') AS pending_leaves,
                    (SELECT COUNT(*) FROM feedback_complaints WHERE status IN ('open', 'in_review')) AS open_complaints,
                    (SELECT COUNT(*) FROM book_issues WHERE status = 'issued') AS books_issued,
                    (SELECT COUNT(*) FROM book_issues WHERE status = 'overdue') AS books_overdue,
                    (SELECT COUNT(*) FROM transport_vehicles WHERE is_active = true) AS vehicles,
                    (SELECT COUNT(*) FROM transport_routes) AS routes,
                    (SELECT COUNT(*) FROM activities WHERE activity_type = 'curricular') AS act_curricular,
                    (SELECT COUNT(*) FROM activities WHERE activity_type = 'co_curricular') AS act_co_curricular,
                    (SELECT COUNT(*) FROM sports_events) AS act_sports
            ", [$today, $today, $today, $today]);

            $stats = [
                'total_students' => (int) $agg->total_students,
                'active_students' => (int) $agg->active_students,
                'inactive_students' => (int) $agg->inactive_students,
                'total_teachers' => (int) $agg->total_teachers,
                'total_parents' => (int) $agg->total_parents,
                'total_classes' => (int) $agg->total_classes,
                'total_divisions' => (int) $agg->total_divisions,
                'total_subjects' => (int) $agg->total_subjects,
                'today_present' => (int) $agg->today_present,
                'today_absent' => (int) $agg->today_absent,
                'fees_collected' => (float) $agg->fees_collected,
                'pending_fees' => (float) $agg->pending_fees,
                'upcoming_exams' => (int) $agg->upcoming_exams,
                'upcoming_events' => (int) $agg->upcoming_events,
                'pending_leaves' => (int) $agg->pending_leaves,
                'open_complaints' => (int) $agg->open_complaints,
            ];

            $classDistribution = SchoolClass::withCount(['students' => fn ($q) => $q->where('status', 'active')])
                ->orderBy('numeric_level')
                ->get();

            $genderDistribution = Student::select('gender', DB::raw('count(*) as total'))
                ->groupBy('gender')
                ->pluck('total', 'gender');

            $monthExpr = DB::connection()->getDriverName() === 'pgsql'
                ? 'EXTRACT(MONTH FROM payment_date)::int'
                : 'MONTH(payment_date)';

            $monthlyFees = Payment::selectRaw("$monthExpr as month, SUM(amount) as total")
                ->whereYear('payment_date', now()->year)
                ->groupByRaw($monthExpr)
                ->orderByRaw($monthExpr)
                ->pluck('total', 'month');

            return [
                'stats' => $stats,
                'classDistribution' => $classDistribution,
                'genderDistribution' => $genderDistribution,
                'monthlyFees' => $monthlyFees,
                'recentAdmissions' => Student::with(['currentClass', 'currentDivision'])->latest('id')->take(5)->get(),
                'upcomingEvents' => SchoolEvent::whereDate('start_date', '>=', $today)->orderBy('start_date')->take(5)->get(),
                'upcomingExams' => Examination::whereDate('start_date', '>=', $today)->orderBy('start_date')->take(4)->get(),
                'announcements' => Announcement::latest('id')->take(5)->get(),
                'libraryStats' => [
                    'issued' => (int) $agg->books_issued,
                    'overdue' => (int) $agg->books_overdue,
                ],
                'transportStats' => [
                    'vehicles' => (int) $agg->vehicles,
                    'routes' => (int) $agg->routes,
                ],
                'activityCounts' => [
                    'curricular' => (int) $agg->act_curricular,
                    'co_curricular' => (int) $agg->act_co_curricular,
                    'sports' => (int) $agg->act_sports,
                ],
            ];
        });

        extract($shared);

        $teacherStats = null;
        if ($role === 'teacher' && $user->teacher) {
            $teacher = $user->teacher;
            $teacherStats = [
                'assignments' => $teacher->assignments()->with(['schoolClass', 'division', 'subject'])->get(),
                'homework_count' => Homework::where('teacher_id', $teacher->id)->count(),
                'pending_leaves' => $teacher->leaves()->where('status', 'pending')->count(),
            ];
        }

        return view('dashboards.index', compact(
            'role',
            'stats',
            'classDistribution',
            'genderDistribution',
            'monthlyFees',
            'recentAdmissions',
            'upcomingEvents',
            'upcomingExams',
            'announcements',
            'teacherStats',
            'libraryStats',
            'transportStats',
            'activityCounts'
        ));
    }
}
