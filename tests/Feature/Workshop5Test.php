<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Workshop5Test extends TestCase
{
    use RefreshDatabase;

    private function makeCourse(User $owner, string $name): Course
    {
        return Course::create([
            'name' => $name,
            'description' => 'Workshop course.',
            'duration' => 10,
            'fee' => 100,
            'difficulty' => 'Easy',
            'is_active' => true,
            'user_id' => $owner->id,
        ]);
    }

    private function makeStudent(int $number): Student
    {
        return Student::create([
            'name' => 'Student '.$number,
            'email' => 'student'.$number.'@example.com',
            'phone' => '98000000'.str_pad((string) $number, 2, '0', STR_PAD_LEFT),
            'address' => 'Kathmandu',
            'date_of_birth' => '2000-01-01',
        ]);
    }

    public function test_guest_cannot_access_course_search_or_student_data(): void
    {
        $this->get(route('courses.search'))->assertRedirect('/login');
        $this->get(route('students.data'))->assertRedirect('/login');
    }

    public function test_regular_user_only_searches_their_own_courses(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $this->makeCourse($owner, 'Laravel Basics');
        $this->makeCourse($otherUser, 'Laravel Secret');

        $this->actingAs($owner)
            ->getJson(route('courses.search', ['search' => 'Laravel']))
            ->assertOk()
            ->assertJsonFragment(['name' => 'Laravel Basics'])
            ->assertJsonMissing(['name' => 'Laravel Secret']);
    }

    public function test_admin_can_search_all_courses(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $owner = User::factory()->create();

        $this->makeCourse($admin, 'Laravel Admin Course');
        $this->makeCourse($owner, 'Laravel Owner Course');

        $this->actingAs($admin)
            ->getJson(route('courses.search', ['search' => 'Laravel']))
            ->assertOk()
            ->assertJsonFragment(['name' => 'Laravel Admin Course'])
            ->assertJsonFragment(['name' => 'Laravel Owner Course']);
    }

    public function test_course_search_returns_no_results_for_unknown_name(): void
    {
        $user = User::factory()->create();
        $this->makeCourse($user, 'Laravel Basics');

        $this->actingAs($user)
            ->getJson(route('courses.search', ['search' => 'Python']))
            ->assertOk()
            ->assertJsonCount(0);
    }

    public function test_student_index_does_not_render_students_directly(): void
    {
        $user = User::factory()->create();
        $this->makeStudent(1);

        $this->actingAs($user)
            ->get(route('students.index'))
            ->assertOk()
            ->assertSee('student-table-body', false)
            ->assertSee('student-search', false)
            ->assertSee('student-previous', false)
            ->assertSee('student-next', false)
            ->assertDontSee('student1@example.com');
    }

    public function test_student_data_is_paginated_and_searchable(): void
    {
        $user = User::factory()->create();

        for ($number = 1; $number <= 12; $number++) {
            $this->makeStudent($number);
        }

        $this->actingAs($user)
            ->getJson(route('students.data', ['page' => 1]))
            ->assertOk()
            ->assertJsonCount(10, 'students')
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 2);

        $this->actingAs($user)
            ->getJson(route('students.data', ['page' => 2]))
            ->assertOk()
            ->assertJsonCount(2, 'students')
            ->assertJsonPath('current_page', 2)
            ->assertJsonPath('last_page', 2);

        $this->actingAs($user)
            ->getJson(route('students.data', ['search' => 'student12']))
            ->assertOk()
            ->assertJsonCount(1, 'students')
            ->assertJsonPath('students.0.email', 'student12@example.com')
            ->assertJsonPath('current_page', 1);

        $this->actingAs($user)
            ->getJson(route('students.data', ['search' => '9800000003']))
            ->assertOk()
            ->assertJsonCount(1, 'students')
            ->assertJsonPath('students.0.email', 'student3@example.com');

        $this->actingAs($user)
            ->getJson(route('students.data', ['search' => 'missing']))
            ->assertOk()
            ->assertJsonCount(0, 'students')
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 1);
    }

    public function test_student_data_clamps_pages_beyond_the_last_page(): void
    {
        $user = User::factory()->create();
        $this->makeStudent(1);

        $this->actingAs($user)
            ->getJson(route('students.data', ['page' => 999]))
            ->assertOk()
            ->assertJsonCount(1, 'students')
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 1);
    }
}
