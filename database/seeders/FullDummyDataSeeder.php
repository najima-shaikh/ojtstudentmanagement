<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\Achievement;
use App\Models\Activity;
use App\Models\ActivityParticipant;
use App\Models\Admission;
use App\Models\Announcement;
use App\Models\BehaviourRecord;
use App\Models\Book;
use App\Models\BookIssue;
use App\Models\Certificate;
use App\Models\CurriculumChapter;
use App\Models\FeedbackComplaint;
use App\Models\HealthRecord;
use App\Models\Homework;
use App\Models\HomeworkSubmission;
use App\Models\HostelAllocation;
use App\Models\HostelRoom;
use App\Models\House;
use App\Models\HousePoint;
use App\Models\LeaveRequest;
use App\Models\ParentProfile;
use App\Models\ParentTeacherMeeting;
use App\Models\Permission;
use App\Models\Scholarship;
use App\Models\SchoolClass;
use App\Models\SchoolEvent;
use App\Models\SmsNotification;
use App\Models\SportsEvent;
use App\Models\SportsParticipant;
use App\Models\Student;
use App\Models\StudyMaterial;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\TeacherAttendance;
use App\Models\TransportAllocation;
use App\Models\TransportRoute;
use App\Models\TransportVehicle;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class FullDummyDataSeeder extends Seeder
{
    public function run(): void
    {
        $year = AcademicYear::current();
        $classes = SchoolClass::orderBy('numeric_level')->get();
        $subjects = Subject::all();
        $teachers = Teacher::all();
        $students = Student::all();
        $houses = House::all();
        $admin = User::where('email', 'admin@school.edu')->first() ?? User::first();
        $studentUser = User::where('email', 'student@school.edu')->first();
        $parentUser = User::where('email', 'parent@school.edu')->first();
        $teacherUser = User::where('email', 'teacher@school.edu')->first();

        if ($students->isEmpty() || $teachers->isEmpty() || $classes->isEmpty()) {
            $this->call(DatabaseSeeder::class);
            $year = AcademicYear::current();
            $classes = SchoolClass::orderBy('numeric_level')->get();
            $subjects = Subject::all();
            $teachers = Teacher::all();
            $students = Student::all();
            $houses = House::all();
        }

        // 1. Extra Parents linked to Students
        $parentNames = [
            ['Rajesh Deshmukh', 'Father', '9822112201', 'Business'],
            ['Sunita Patil', 'Mother', '9822112202', 'Teacher'],
            ['Mahesh Kulkarni', 'Father', '9822112203', 'Doctor'],
            ['Anita Verma', 'Mother', '9822112204', 'Architect'],
            ['Sandeep Joshi', 'Father', '9822112205', 'Bank Manager'],
            ['Kavita Nair', 'Mother', '9822112206', 'Accountant'],
        ];
        foreach ($parentNames as $idx => [$pName, $rel, $phone, $occ]) {
            $p = ParentProfile::firstOrCreate(['phone' => $phone], [
                'full_name' => $pName, 'relation' => $rel, 'occupation' => $occ, 'address' => 'Pune, Maharashtra',
            ]);
            if (isset($students[$idx + 1])) {
                $students[$idx + 1]->parents()->syncWithoutDetaching([$p->id => ['is_primary' => true]]);
            }
        }

        // 2. Scholarships
        $scholarships = [
            ['Merit Excellence Scholarship', 'percentage', 20, 'For top 5% academic performers'],
            ['Sports Achiever Waiver', 'percentage', 15, 'For district & state-level athletes'],
            ['Sibling Fee Concession', 'fixed', 2000, 'Flat concession for second child'],
        ];
        foreach ($scholarships as [$n, $t, $v, $d]) {
            Scholarship::firstOrCreate(['name' => $n], ['discount_type' => $t, 'discount_value' => $v, 'description' => $d, 'is_active' => true]);
        }

        // 3. Permissions
        $perms = [
            ['Manage Students', 'students.manage', 'students'],
            ['Manage Attendance', 'attendance.manage', 'attendance'],
            ['Manage Examinations', 'exams.manage', 'examinations'],
            ['Manage Fees', 'fees.manage', 'fees'],
            ['Manage Library', 'library.manage', 'library'],
            ['Manage Transport', 'transport.manage', 'transport'],
            ['Manage Settings', 'settings.manage', 'admin'],
        ];
        foreach ($perms as [$name, $slug, $mod]) {
            Permission::firstOrCreate(['slug' => $slug], ['name' => $name, 'module' => $mod]);
        }

        // 4. Teacher Attendances (last 5 days)
        foreach ($teachers as $ti => $t) {
            for ($d = 0; $d < 5; $d++) {
                TeacherAttendance::firstOrCreate(
                    ['teacher_id' => $t->id, 'date' => now()->subDays($d)->toDateString()],
                    [
                        'status' => ($ti === 2 && $d === 2) ? 'on_leave' : (($ti === 4 && $d === 1) ? 'late' : 'present'),
                        'check_in' => '08:45:00',
                        'check_out' => '15:30:00',
                    ]
                );
            }
        }

        // 5. Admissions (Online Applications)
        $admissions = [
            ['APP-2026-0101', 'Aarohi Kadam', 'female', 5, 'Prakash Kadam', '9890011201', 'pending'],
            ['APP-2026-0102', 'Nikhil Shinde', 'male', 6, 'Suresh Shinde', '9890011202', 'pending'],
            ['APP-2026-0103', 'Maya Deshmukh', 'female', 7, 'Vikas Deshmukh', '9890011203', 'approved'],
            ['APP-2026-0104', 'Kunal Pawar', 'male', 8, 'Deepak Pawar', '9890011204', 'enrolled'],
            ['APP-2026-0105', 'Sonia Kale', 'female', 9, 'Manoj Kale', '9890011205', 'rejected'],
        ];
        foreach ($admissions as [$appNo, $name, $gender, $lvl, $pName, $pPhone, $status]) {
            $cls = $classes->firstWhere('numeric_level', $lvl) ?? $classes->first();
            Admission::firstOrCreate(['application_number' => $appNo], [
                'academic_year_id' => $year->id,
                'applying_class_id' => $cls->id,
                'student_name' => $name,
                'dob' => (2026 - ($lvl + 5)) . '-04-12',
                'gender' => $gender,
                'blood_group' => 'O+',
                'previous_school' => 'Sunrise Public School',
                'parent_name' => $pName,
                'parent_phone' => $pPhone,
                'address' => 'Shivajinagar, Pune',
                'status' => $status,
                'admission_fee_paid' => $status === 'enrolled' ? 5000 : 0,
            ]);
        }

        // 6. Certificates
        $certTypes = ['bonafide', 'study', 'character', 'fee', 'transfer'];
        foreach ($certTypes as $i => $ct) {
            if (!isset($students[$i])) continue;
            Certificate::firstOrCreate(['certificate_number' => 'CERT-2026-00' . ($i + 1)], [
                'student_id' => $students[$i]->id,
                'certificate_type' => $ct,
                'purpose' => ['Scholarship', 'Bank Account', 'Higher Studies', 'Tax Proof', 'Relocation'][$i],
                'status' => $i < 4 ? 'issued' : 'pending',
                'issued_date' => $i < 4 ? now()->subDays($i * 2)->toDateString() : null,
                'issued_by' => $i < 4 ? $admin->id : null,
                'verification_hash' => Str::random(32),
            ]);
        }

        // 7. Health Records (10 students)
        $bloods = ['O+', 'A+', 'B+', 'AB+', 'O-', 'A-'];
        foreach ($students->take(10) as $i => $st) {
            HealthRecord::firstOrCreate(['student_id' => $st->id], [
                'blood_group' => $bloods[$i % count($bloods)],
                'height_cm' => 142 + ($i * 3),
                'weight_kg' => 38 + ($i * 2.5),
                'allergies' => $i % 3 === 0 ? 'Dust allergy (mild)' : 'None',
                'medical_conditions' => 'Fit & Healthy',
                'emergency_contact' => $st->phone ?? '9822001122',
                'doctor_notes' => 'Annual health checkup completed.',
                'last_checkup_date' => now()->subDays(25 + $i)->toDateString(),
            ]);
        }

        // 8. Behaviour Records (8 records)
        $behData = [
            ['positive', 'Helped New Student Settle In', 'Showed empathy and leadership in class.'],
            ['positive', 'Best Science Project Presentation', 'Explained solar energy model clearly.'],
            ['counselling', 'Study Plan Guidance', 'Discussed time management for exams.'],
            ['positive', '100% Homework Completion', 'Consistent submission all month.'],
            ['disciplinary', 'Late Arrival Warning', 'Arrived 20 minutes late twice this week.'],
            ['positive', 'Active Debate Captain', 'Led Blue House to semifinals.'],
            ['counselling', 'Math Confidence Boost', 'Extra practice sheet assigned.'],
            ['positive', 'Eco Club Volunteer', 'Organized campus tree plantation drive.'],
        ];
        foreach ($behData as $i => [$type, $title, $desc]) {
            if (!isset($students[$i])) continue;
            BehaviourRecord::firstOrCreate(['student_id' => $students[$i]->id, 'title' => $title], [
                'recorded_by' => $teacherUser?->id ?? $admin->id,
                'record_type' => $type,
                'incident_date' => now()->subDays($i + 2)->toDateString(),
                'description' => $desc,
                'action_taken' => $type === 'positive' ? 'Appreciation badge awarded.' : 'Parent informed.',
                'parent_notified' => true,
            ]);
        }

        // 9. Achievements (8 awards)
        $achData = [
            ['1st Prize — Inter-School Math Olympiad', 'academic', 'District'],
            ['Best Speaker — Annual Debate', 'cultural', 'School'],
            ['Gold Medal — 100m Sprint', 'sports', 'Zonal'],
            ['Best Attendance Award', 'attendance', 'School'],
            ['Science Innovation Trophy', 'academic', 'State'],
            ['Winner — Classical Solo Singing', 'cultural', 'District'],
            ['Player of the Tournament — Cricket', 'sports', 'School'],
            ['Student of the Month', 'academic', 'School'],
        ];
        foreach ($achData as $i => [$title, $cat, $lvl]) {
            if (!isset($students[$i])) continue;
            Achievement::firstOrCreate(['student_id' => $students[$i]->id, 'title' => $title], [
                'category' => $cat,
                'award_level' => $lvl,
                'award_date' => now()->subDays(($i + 1) * 6)->toDateString(),
                'description' => 'Awarded for outstanding dedication and performance.',
            ]);
        }

        // 10. House Points Logs
        $pointReasons = [
            [25, 'Inter-House Debate 1st Place', 'cultural'],
            [30, 'Annual Cricket Cup Victory', 'sports'],
            [20, 'Science Exhibition Best Model', 'academic'],
            [15, 'Campus Cleanliness Drive', 'discipline'],
            [25, 'Relay Race Gold Medal', 'sports'],
            [20, 'Quiz Competition Runners-Up', 'academic'],
            [15, 'Cultural Dance Performance', 'cultural'],
            [10, 'Best Assembly Conduct', 'discipline'],
        ];
        foreach ($pointReasons as $i => [$pts, $reason, $cat]) {
            $house = $houses[$i % max(1, $houses->count())] ?? null;
            if (!$house) continue;
            HousePoint::firstOrCreate(['house_id' => $house->id, 'reason' => $reason], [
                'points' => $pts, 'category' => $cat, 'awarded_by' => $admin->id, 'awarded_date' => now()->subDays($i * 3)->toDateString(),
            ]);
        }

        // 11. Activities & Participants
        $actsData = [
            ['Inter-House Debate Competition', 'co_curricular', 'Debate', 'Seminar Hall', 12],
            ['Robotics & Coding Workshop', 'curricular', 'STEM', 'Computer Lab', 9],
            ['Annual Science Exhibition', 'curricular', 'Science Project', 'Main Auditorium', 18],
            ['Inter-Class Quiz Championship', 'curricular', 'Quiz', 'Hall A', 6],
            ['Drawing & Painting Festival', 'co_curricular', 'Art', 'Art Studio', 14],
            ['Hindi & Marathi Elocution', 'co_curricular', 'Speech', 'Seminar Hall', 22],
        ];
        foreach ($actsData as $i => [$title, $type, $cat, $venue, $offset]) {
            $act = Activity::firstOrCreate(['title' => $title], [
                'activity_type' => $type, 'category' => $cat, 'activity_date' => now()->addDays($offset)->toDateString(),
                'venue' => $venue, 'teacher_id' => $teachers[$i % $teachers->count()]->id, 'status' => 'upcoming',
            ]);
            foreach ($students->slice($i, 3) as $pi => $st) {
                ActivityParticipant::firstOrCreate(['activity_id' => $act->id, 'student_id' => $st->id], [
                    'position' => ['1st', '2nd', 'Participant'][$pi % 3],
                    'marks_or_score' => (string) (90 - $pi * 7),
                ]);
            }
        }

        // 12. Sports Events & Participants
        $sportsData = [
            ['Annual Inter-House Cricket Cup', 'Cricket', 'Main Ground', 20],
            ['Inter-School Football Tournament', 'Football', 'Sports Field', 26],
            ['Kabaddi Championship 2026', 'Kabaddi', 'Indoor Arena', 17],
            ['Kho-Kho Girls Trophy', 'Kho-Kho', 'Court B', 19],
            ['Chess & Carrom Open', 'Chess', 'Activity Room', 11],
        ];
        foreach ($sportsData as $i => [$title, $cat, $venue, $offset]) {
            $sp = SportsEvent::firstOrCreate(['title' => $title], [
                'sport_category' => $cat, 'event_date' => now()->addDays($offset)->toDateString(),
                'venue' => $venue, 'house_based' => true, 'coach_teacher_id' => $teachers[$i % $teachers->count()]->id,
            ]);
            foreach ($students->slice($i, 4) as $pi => $st) {
                SportsParticipant::firstOrCreate(['sports_event_id' => $sp->id, 'student_id' => $st->id], [
                    'house_id' => $houses[$pi % max(1, $houses->count())]?->id,
                    'position' => ['Winner', 'Runner-Up', 'Semi-Finalist', 'Participant'][$pi % 4],
                    'attendance_status' => 'present',
                ]);
            }
        }

        // 13. Library Books & Issues
        $moreBooks = [
            ['978-0061120084', 'To Kill a Mockingbird', 'Harper Lee', 'Fiction', 8, 'F-01'],
            ['978-0141439518', 'Pride and Prejudice', 'Jane Austen', 'Literature', 6, 'L-03'],
            ['978-8129115300', 'The Story of My Experiments with Truth', 'M.K. Gandhi', 'Biography', 12, 'B-02'],
            ['978-0132350884', 'Clean Code Fundamentals', 'Robert C. Martin', 'Computer Science', 5, 'C-08'],
            ['978-0321125217', 'Discovery of India', 'Jawaharlal Nehru', 'History', 7, 'H-05'],
            ['978-0198075493', 'Indian Geography Atlas', 'Oxford Press', 'Geography', 10, 'G-02'],
            ['978-8184958348', 'Vedic Mathematics Made Easy', 'Dhaval Bathia', 'Mathematics', 9, 'M-06'],
        ];
        foreach ($moreBooks as [$isbn, $title, $author, $cat, $copies, $shelf]) {
            Book::firstOrCreate(['isbn' => $isbn], [
                'title' => $title, 'author' => $author, 'category' => $cat,
                'total_copies' => $copies, 'available_copies' => $copies, 'shelf_location' => $shelf,
            ]);
        }
        $allBooks = Book::all();
        foreach ($allBooks->take(6) as $i => $bk) {
            if (!isset($students[$i])) continue;
            BookIssue::firstOrCreate(['book_id' => $bk->id, 'student_id' => $students[$i]->id], [
                'issued_by' => $admin->id,
                'issue_date' => now()->subDays(10 + $i)->toDateString(),
                'due_date' => $i === 2 ? now()->subDays(3)->toDateString() : now()->addDays(7 + $i)->toDateString(),
                'return_date' => $i === 4 ? now()->subDays(1)->toDateString() : null,
                'fine_amount' => $i === 2 ? 15 : 0,
                'status' => $i === 4 ? 'returned' : ($i === 2 ? 'overdue' : 'issued'),
            ]);
        }

        // 14. Homework Submissions
        $homeworks = Homework::all();
        foreach ($homeworks as $hi => $hw) {
            foreach ($students->take(4) as $si => $st) {
                HomeworkSubmission::firstOrCreate(['homework_id' => $hw->id, 'student_id' => $st->id], [
                    'submission_text' => 'Completed all assigned exercises neatly.',
                    'submitted_at' => now()->subDays($hi + 1),
                    'status' => $si < 2 ? 'graded' : 'submitted',
                    'marks_obtained' => $si < 2 ? ($hw->max_marks - $si) : null,
                    'teacher_feedback' => $si < 2 ? 'Well done, neat presentation!' : null,
                    'graded_by' => $si < 2 ? $admin->id : null,
                ]);
            }
        }

        // 15. Curriculum Chapters & Study Materials
        foreach ($subjects->take(5) as $si => $sub) {
            CurriculumChapter::firstOrCreate(
                ['school_class_id' => $classes->firstWhere('numeric_level', 8)?->id ?? $classes->first()->id, 'subject_id' => $sub->id, 'chapter_number' => 1],
                [
                    'academic_year_id' => $year->id, 'teacher_id' => $teachers[$si % $teachers->count()]->id,
                    'title' => $sub->name . ' — Foundations & Core Concepts',
                    'status' => $si < 3 ? 'completed' : 'in_progress',
                    'completion_percentage' => $si < 3 ? 100 : 60,
                    'completed_at' => $si < 3 ? now()->subDays(12)->toDateString() : null,
                ]
            );
            StudyMaterial::firstOrCreate(['title' => $sub->name . ' Revision Notes (Class 8th)'], [
                'school_class_id' => $classes->firstWhere('numeric_level', 8)?->id ?? $classes->first()->id,
                'subject_id' => $sub->id,
                'teacher_id' => $teachers[$si % $teachers->count()]->id,
                'material_type' => ['notes', 'pdf', 'worksheet'][$si % 3],
                'file_path' => 'study_materials/sample-notes.pdf',
                'description' => 'Comprehensive chapter-wise revision guide for examinations.',
            ]);
        }

        // 16. Leave Requests
        $leaveSeeds = [
            ['student', $students[1]?->id, null, 'sick', 'Mild fever, doctor advised rest.', 'pending'],
            ['student', $students[3]?->id, null, 'family', 'Attending cousin wedding.', 'approved'],
            ['teacher', null, $teachers[2]?->id, 'casual', 'Personal bank work.', 'pending'],
            ['teacher', null, $teachers[4]?->id, 'sick', 'Dental checkup appointment.', 'approved'],
            ['student', $students[5]?->id, null, 'family', 'Outstation travel.', 'rejected'],
        ];
        foreach ($leaveSeeds as $i => [$type, $stId, $tId, $cat, $reason, $status]) {
            LeaveRequest::firstOrCreate(['applicant_type' => $type, 'reason' => $reason], [
                'student_id' => $stId, 'teacher_id' => $tId,
                'start_date' => now()->addDays($i + 1)->toDateString(),
                'end_date' => now()->addDays($i + 2)->toDateString(),
                'leave_category' => $cat, 'status' => $status,
                'reviewed_by' => $status !== 'pending' ? $admin->id : null,
            ]);
        }

        // 17. Parent-Teacher Meetings
        $allParents = ParentProfile::all();
        foreach ($allParents->take(4) as $i => $par) {
            $st = $students[$i] ?? $students->first();
            ParentTeacherMeeting::firstOrCreate(['parent_id' => $par->id, 'student_id' => $st->id, 'teacher_id' => $teachers[$i % $teachers->count()]->id], [
                'meeting_date' => now()->addDays(4 + $i)->toDateString(),
                'meeting_time' => sprintf('%02d:30', 10 + $i),
                'purpose' => ['Exam Progress Review', 'Attendance Discussion', 'Olympiad Preparation', 'Homework Feedback'][$i % 4],
                'status' => ['scheduled', 'requested', 'completed', 'scheduled'][$i % 4],
            ]);
        }

        // 18. Feedback & Complaints
        $fbData = [
            ['feedback', 'Academics', 'Great Smart Classroom Teaching', 'Teachers explain Mathematics and Science very clearly.', 'resolved', 'Thank you for your encouraging feedback!'],
            ['complaint', 'Transport', 'Bus Route 1 Slight Delay', 'Morning bus arrived 10 minutes late near FC Road.', 'in_review', 'Driver instructed to maintain exact schedule.'],
            ['feedback', 'Library', 'Request for More Story Books', 'Please add Marathi and English fiction books.', 'open', null],
            ['complaint', 'Canteen', 'Water Cooler Check', 'Ground floor water cooler filter needs servicing.', 'resolved', 'Maintenance team replaced the filter today.'],
            ['feedback', 'Sports', 'Excellent Sports Day Prep', 'Inter-house cricket practice is very well organized.', 'open', null],
        ];
        foreach ($fbData as [$type, $cat, $subj, $msg, $status, $resp]) {
            FeedbackComplaint::firstOrCreate(['subject' => $subj], [
                'user_id' => $parentUser?->id ?? $admin->id, 'type' => $type, 'category' => $cat,
                'message' => $msg, 'status' => $status, 'admin_response' => $resp, 'is_anonymous' => false,
            ]);
        }

        // 19. Transport Vehicles, Routes & Student Allocations
        $buses = [
            ['MH-12-EP-1001', 'Bus', 45, 'Ramesh Pawar', '9822110099'],
            ['MH-12-EP-1002', 'Bus', 40, 'Suresh Shinde', '9822110088'],
            ['MH-12-EP-1003', 'Van', 20, 'Ganesh Jadhav', '9822110077'],
        ];
        $routes = [];
        foreach ($buses as $bi => [$num, $type, $cap, $dName, $dPhone]) {
            $v = TransportVehicle::firstOrCreate(['vehicle_number' => $num], [
                'vehicle_type' => $type, 'capacity' => $cap, 'driver_name' => $dName, 'driver_phone' => $dPhone,
                'maintenance_due_date' => now()->addMonths(2 + $bi)->toDateString(), 'is_active' => true,
            ]);
            $routes[] = TransportRoute::firstOrCreate(['route_name' => 'Route ' . ($bi + 1) . ' — ' . ['Shivajinagar', 'Kothrud', 'Baner'][$bi] . ' to Campus'], [
                'transport_vehicle_id' => $v->id,
                'stops_json' => [['Shivajinagar', 'FC Road', 'Campus'], ['Kothrud', 'Karve Road', 'Campus'], ['Baner', 'Aundh', 'Campus']][$bi],
                'monthly_fee' => 1200 + ($bi * 300),
            ]);
        }
        foreach ($students->take(8) as $si => $st) {
            $r = $routes[$si % count($routes)];
            TransportAllocation::firstOrCreate(['student_id' => $st->id], [
                'transport_route_id' => $r->id,
                'stop_name' => $r->stops_json[0] ?? 'Main Gate',
                'pickup_time' => '07:45:00',
                'is_active' => true,
            ]);
        }

        // 20. Hostel Rooms & Allocations
        $roomsData = [
            ['Boys Hostel A', '101', 'Shared', 4, 3500],
            ['Boys Hostel A', '102', 'Shared', 4, 3500],
            ['Girls Hostel B', '201', 'Shared', 4, 3500],
            ['Girls Hostel B', '202', 'Double', 2, 5000],
        ];
        $rooms = [];
        foreach ($roomsData as [$hn, $rn, $rt, $cap, $fee]) {
            $rooms[] = HostelRoom::firstOrCreate(['hostel_name' => $hn, 'room_number' => $rn], [
                'room_type' => $rt, 'capacity' => $cap, 'occupied_beds' => 0, 'monthly_fee' => $fee,
            ]);
        }
        foreach ($students->take(5) as $si => $st) {
            $rm = $rooms[$si % count($rooms)];
            $created = HostelAllocation::firstOrCreate(['student_id' => $st->id], [
                'hostel_room_id' => $rm->id, 'bed_number' => 'B-' . ($si + 1), 'allocated_date' => now()->subMonths(2)->toDateString(), 'status' => 'active',
            ]);
            if ($created->wasRecentlyCreated) {
                $rm->increment('occupied_beds');
            }
        }

        // 21. Extra Events & Announcements
        $extraEvents = [
            ['Republic Day Celebration', 'cultural', 31, true],
            ['Parent-Teacher Interaction Day', 'ptm', 10, false],
            ['Inter-School Quiz Finals', 'academic', 14, false],
            ['Annual Cultural Night', 'cultural', 40, false],
        ];
        foreach ($extraEvents as [$t, $type, $off, $hol]) {
            SchoolEvent::firstOrCreate(['title' => $t], [
                'event_type' => $type, 'start_date' => now()->addDays($off)->toDateString(),
                'venue' => 'Campus Auditorium', 'is_holiday' => $hol, 'created_by' => $admin->id,
            ]);
        }

        $extraAnns = [
            ['Parent-Teacher Meeting This Saturday', 'Parents of Classes 5th to 10th are invited between 10:00 AM and 1:00 PM.', 'parent'],
            ['Submit Science Fair Models', 'Last date to submit team details for the Annual Science Exhibition is Friday.', 'student'],
            ['Faculty Curriculum Review Meeting', 'All subject teachers are requested to attend in the Conference Room at 3:30 PM.', 'teacher'],
        ];
        foreach ($extraAnns as [$title, $content, $target]) {
            Announcement::firstOrCreate(['title' => $title], [
                'content' => $content, 'target_role' => $target, 'published_at' => now(), 'created_by' => $admin->id,
            ]);
        }

        // 22. In-App Notifications
        $notifTargets = array_filter([$admin, $studentUser, $parentUser, $teacherUser]);
        foreach ($notifTargets as $u) {
            SmsNotification::firstOrCreate(['user_id' => $u->id, 'title' => 'Half-Yearly Exam Timetable Published'], [
                'message' => 'Paper schedule with room numbers and invigilators is now live.', 'type' => 'info', 'is_read' => false,
            ]);
            SmsNotification::firstOrCreate(['user_id' => $u->id, 'title' => 'Annual Science Exhibition Registration Open'], [
                'message' => 'Register your team before the deadline.', 'type' => 'success', 'is_read' => false,
            ]);
        }
    }
}
