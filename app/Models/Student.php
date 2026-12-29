<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id', 'student_uid', 'admission_number', 'full_name', 'dob', 'gender',
        'blood_group', 'phone', 'email', 'address', 'emergency_contact',
        'admission_date', 'previous_school', 'photo', 'status',
        'current_class_id', 'current_division_id', 'current_academic_year_id', 'roll_number',
    ];

    protected $casts = [
        'dob' => 'date',
        'admission_date' => 'date',
    ];

    public function user() { return $this->belongsTo(User::class); }
    public function currentClass() { return $this->belongsTo(SchoolClass::class, 'current_class_id'); }
    public function currentDivision() { return $this->belongsTo(Division::class, 'current_division_id'); }
    public function currentAcademicYear() { return $this->belongsTo(AcademicYear::class, 'current_academic_year_id'); }
    public function parents() { return $this->belongsToMany(ParentProfile::class, 'student_parent', 'student_id', 'parent_id')->withPivot('is_primary'); }
    public function enrollments() { return $this->hasMany(StudentEnrollment::class); }
    public function documents() { return $this->hasMany(StudentDocument::class); }
    public function attendances() { return $this->hasMany(Attendance::class); }
    public function marks() { return $this->hasMany(Mark::class); }
    public function reportCards() { return $this->hasMany(ReportCard::class); }
    public function fees() { return $this->hasMany(StudentFee::class); }
    public function payments() { return $this->hasMany(Payment::class); }
    public function homeworkSubmissions() { return $this->hasMany(HomeworkSubmission::class); }
    public function houseMemberships() { return $this->hasMany(HouseMember::class); }
    public function activityParticipations() { return $this->hasMany(ActivityParticipant::class); }
    public function sportsParticipations() { return $this->hasMany(SportsParticipant::class); }
    public function bookIssues() { return $this->hasMany(BookIssue::class); }
    public function certificates() { return $this->hasMany(Certificate::class); }
    public function behaviourRecords() { return $this->hasMany(BehaviourRecord::class); }
    public function healthRecord() { return $this->hasOne(HealthRecord::class); }
    public function achievements() { return $this->hasMany(Achievement::class); }
    public function leaveRequests() { return $this->hasMany(LeaveRequest::class); }
    public function transportAllocations() { return $this->hasMany(TransportAllocation::class); }
    public function hostelAllocations() { return $this->hasMany(HostelAllocation::class); }
}
