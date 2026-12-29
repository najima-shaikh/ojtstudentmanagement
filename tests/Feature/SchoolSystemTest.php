<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SchoolSystemTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_login_page_loads(): void
    {
        $this->get('/login')->assertStatus(200)->assertSee('EduPulse High School');
    }

    public function test_admin_can_login_and_view_dashboard_with_real_stats(): void
    {
        $admin = User::where('email', 'admin@school.edu')->first();
        $this->actingAs($admin)
            ->get('/dashboard')
            ->assertStatus(200)
            ->assertSee('Workspace')
            ->assertSee('Total Students');
    }

    public function test_student_is_redirected_to_student_portal_and_blocked_from_admin(): void
    {
        $student = User::where('email', 'student@school.edu')->first();
        $this->actingAs($student)->get('/dashboard')->assertRedirect(route('portal.student.dashboard'));
        $this->actingAs($student)->get('/student-portal/dashboard')->assertStatus(200)->assertSee('Aarav Sharma');
        $this->actingAs($student)->get('/students')->assertStatus(403);
        $this->actingAs($student)->get('/admin/users')->assertStatus(403);
    }

    public function test_parent_is_redirected_to_parent_portal_and_blocked_from_admin(): void
    {
        $parent = User::where('email', 'parent@school.edu')->first();
        $this->actingAs($parent)->get('/dashboard')->assertRedirect(route('portal.parent.dashboard'));
        $this->actingAs($parent)->get('/parent-portal/dashboard')->assertStatus(200)->assertSee('Ramesh Sharma');
        $this->actingAs($parent)->get('/students')->assertStatus(403);
    }

    public function test_admin_can_access_all_core_modules(): void
    {
        $admin = User::where('email', 'admin@school.edu')->first();
        $routes = [
            '/students', '/teachers', '/parents', '/academics/classes', '/academics/subjects',
            '/attendance', '/examinations', '/marks', '/results', '/fees', '/timetable',
            '/homework', '/curriculum', '/activities', '/sports', '/houses', '/library',
            '/admissions', '/certificates', '/events', '/leaves', '/ptm', '/behaviour',
            '/health', '/achievements', '/feedback', '/transport', '/hostel', '/reports',
            '/admin/users', '/admin/settings', '/admin/audit-logs',
        ];
        foreach ($routes as $url) {
            $this->actingAs($admin)->get($url)->assertStatus(200);
        }
    }

    public function test_public_online_admission_submission(): void
    {
        $year = \App\Models\AcademicYear::first();
        $class = \App\Models\SchoolClass::first();
        $response = $this->post('/online-admission', [
            'academic_year_id' => $year->id,
            'applying_class_id' => $class->id,
            'student_name' => 'Vivaan Joshi',
            'dob' => '2015-03-10',
            'gender' => 'male',
            'parent_name' => 'Sanjay Joshi',
            'parent_phone' => '9988776655',
        ]);
        $response->assertRedirect();
        $this->assertDatabaseHas('admissions', ['student_name' => 'Vivaan Joshi']);
    }

    public function test_user_can_create_account_then_login_and_reset_password(): void
    {
        $class = \App\Models\SchoolClass::first();

        // 1. Register (Create Account) -> redirects to login
        $reg = $this->post('/register', [
            'name' => 'Riya Kulkarni',
            'email' => 'riya@test.edu',
            'phone' => '9876543211',
            'role' => 'student',
            'school_class_id' => $class->id,
            'password' => 'Secret@123',
            'password_confirmation' => 'Secret@123',
        ]);
        $reg->assertRedirect(route('login'));
        $this->assertDatabaseHas('users', ['email' => 'riya@test.edu']);
        $this->assertDatabaseHas('students', ['email' => 'riya@test.edu']);

        // 2. Login with newly created account
        $login = $this->post('/login', [
            'email' => 'riya@test.edu',
            'password' => 'Secret@123',
        ]);
        $login->assertRedirect(route('dashboard'));
        $this->post('/logout');

        // 3. Forgot password generates token in password_resets
        $forgot = $this->post('/forgot-password', ['email' => 'riya@test.edu']);
        $forgot->assertSessionHas('status');
        $this->assertDatabaseHas('password_resets', ['email' => 'riya@test.edu']);
    }
}
