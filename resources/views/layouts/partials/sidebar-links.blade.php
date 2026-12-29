@php
    $navLink = function($route, $icon, $label, $activePattern = null) {
        $isActive = request()->routeIs($activePattern ?? $route . '*');
        $cls = $isActive
            ? 'bg-[#991B1B] text-white font-bold shadow-sm border-l-4 border-[#D99B26]'
            : 'text-stone-300 hover:bg-white/10 hover:text-white font-medium';
        return '<a href="' . route($route) . '" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-150 ' . $cls . '">
            <i data-lucide="' . $icon . '" class="w-4 h-4 shrink-0"></i>
            <span x-show="sidebarOpen" class="truncate text-[13px]">' . e($label) . '</span>
        </a>';
    };
@endphp

@if($role === 'student')
    {!! $navLink('portal.student.dashboard', 'layout-dashboard', 'Student Dashboard', 'portal.student.dashboard') !!}
    {!! $navLink('portal.student.attendance', 'calendar-check', 'My Attendance', 'portal.student.attendance') !!}
    {!! $navLink('portal.student.results', 'award', 'Results & Report Cards', 'portal.student.results') !!}
    {!! $navLink('portal.student.homework', 'book-open-check', 'Homework & Assignments', 'portal.student.homework') !!}
    {!! $navLink('portal.student.materials', 'folder-down', 'Study Materials', 'portal.student.materials') !!}
    {!! $navLink('portal.student.timetable', 'clock', 'Timetable', 'portal.student.timetable') !!}
    {!! $navLink('portal.student.fees', 'indian-rupee', 'Fee Status & Receipts', 'portal.student.fees') !!}
    <div x-show="sidebarOpen" class="pt-4 pb-1 px-3 text-[10px] font-bold uppercase tracking-[0.14em] text-slate-500">Campus</div>
    {!! $navLink('leaves.index', 'calendar-off', 'Apply for Leave', 'leaves*') !!}
    {!! $navLink('events.index', 'calendar-days', 'School Calendar', 'events*') !!}
    {!! $navLink('certificates.index', 'file-badge', 'My Certificates', 'certificates*') !!}
    {!! $navLink('feedback.index', 'message-square', 'Feedback & Complaints', 'feedback*') !!}
@else
    {!! $navLink('dashboard', 'layout-dashboard', 'Dashboard', 'dashboard') !!}

    @if($isAdmin || $role === 'teacher')
        <div x-show="sidebarOpen" class="pt-4 pb-1 px-3 text-[10px] font-bold uppercase tracking-[0.14em] text-slate-500">People &amp; Academics</div>
        {!! $navLink('students.index', 'graduation-cap', 'Students', 'students*') !!}
        @if($isAdmin)
            {!! $navLink('teachers.index', 'user-check', 'Teachers (30)', 'teachers*') !!}
            {!! $navLink('academics.classes.index', 'layers', 'Classes & Divisions', 'academics.classes*') !!}
            {!! $navLink('academics.subjects.index', 'book', 'Subjects', 'academics.subjects*') !!}
            {!! $navLink('academics.years.index', 'calendar-range', 'Academic Years', 'academics.years*') !!}
        @endif
        {!! $navLink('attendance.index', 'calendar-check', 'Attendance', 'attendance*') !!}
        {!! $navLink('examinations.index', 'file-text', 'Examinations', 'examinations*') !!}
        {!! $navLink('marks.index', 'edit-3', 'Marks & Results', 'marks*') !!}
        {!! $navLink('results.index', 'award', 'Report Cards', 'results*') !!}
        {!! $navLink('timetable.index', 'clock', 'Timetable', 'timetable*') !!}
        {!! $navLink('homework.index', 'book-open-check', 'Homework', 'homework*') !!}
        {!! $navLink('curriculum.index', 'list-checks', 'Curriculum & Syllabus', 'curriculum*') !!}
    @endif

    @if($isAdmin || $role === 'accountant')
        <div x-show="sidebarOpen" class="pt-4 pb-1 px-3 text-[10px] font-bold uppercase tracking-[0.14em] text-slate-500">Finance</div>
        {!! $navLink('fees.index', 'indian-rupee', 'Fees & Payments', 'fees*') !!}
    @endif

    @if($isAdmin || $role === 'teacher')
        <div x-show="sidebarOpen" class="pt-4 pb-1 px-3 text-[10px] font-bold uppercase tracking-[0.14em] text-slate-500">Student Life</div>
        {!! $navLink('activities.index', 'sparkles', 'Activities', 'activities*') !!}
        {!! $navLink('sports.index', 'trophy', 'Sports Management', 'sports*') !!}
        {!! $navLink('houses.index', 'shield', 'House System', 'houses*') !!}
        {!! $navLink('behaviour.index', 'clipboard-list', 'Behaviour & Discipline', 'behaviour*') !!}
        {!! $navLink('achievements.index', 'medal', 'Awards & Achievements', 'achievements*') !!}
    @endif

    @if($isAdmin || $role === 'librarian')
        <div x-show="sidebarOpen" class="pt-4 pb-1 px-3 text-[10px] font-bold uppercase tracking-[0.14em] text-slate-500">Library</div>
        {!! $navLink('library.index', 'library', 'Library Management', 'library*') !!}
    @endif

    @if($isAdmin || $role === 'transport_manager')
        <div x-show="sidebarOpen" class="pt-4 pb-1 px-3 text-[10px] font-bold uppercase tracking-[0.14em] text-slate-500">Logistics</div>
        {!! $navLink('transport.index', 'bus', 'Transport', 'transport*') !!}
        @if($isAdmin)
            {!! $navLink('hostel.index', 'building-2', 'Hostel', 'hostel*') !!}
        @endif
    @endif

    <div x-show="sidebarOpen" class="pt-4 pb-1 px-3 text-[10px] font-bold uppercase tracking-[0.14em] text-slate-500">Operations</div>
    @if($isAdmin)
        {!! $navLink('admissions.index', 'user-plus', 'Admissions', 'admissions*') !!}
        {!! $navLink('certificates.index', 'file-badge', 'Certificates & ID', 'certificates*') !!}
        {!! $navLink('health.index', 'heart-pulse', 'Health Records', 'health*') !!}
    @endif
    {!! $navLink('events.index', 'calendar-days', 'Events & Calendar', 'events*') !!}
    {!! $navLink('leaves.index', 'calendar-off', 'Leave Management', 'leaves*') !!}
    {!! $navLink('announcements.index', 'megaphone', 'Announcements', 'announcements*') !!}
    {!! $navLink('feedback.index', 'message-square', 'Feedback & Complaints', 'feedback*') !!}

    @if($isAdmin || $role === 'accountant')
        {!! $navLink('reports.index', 'bar-chart-3', 'Reports & Analytics', 'reports*') !!}
    @endif

    @if($isAdmin)
        <div x-show="sidebarOpen" class="pt-4 pb-1 px-3 text-[10px] font-bold uppercase tracking-[0.14em] text-slate-500">Administration</div>
        {!! $navLink('admin.users.index', 'shield-check', 'Users & Roles', 'admin.users*') !!}
        {!! $navLink('admin.settings.index', 'settings', 'System Settings', 'admin.settings*') !!}
        {!! $navLink('admin.audit-logs.index', 'history', 'Security & Audit Logs', 'admin.audit-logs*') !!}
    @endif
@endif
