<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentAccessTest extends TestCase
{
    use RefreshDatabase;

    private function makeStudent(string $email = 'student@example.com'): Student
    {
        return Student::create([
            'name' => 'Existing Student',
            'email' => $email,
            'phone' => '9800000000',
            'address' => 'Kathmandu',
            'date_of_birth' => '2000-01-01',
        ]);
    }

    private function validStudentData(array $overrides = []): array
    {
        return array_merge([
            'name' => 'New Student',
            'email' => 'new.student@example.com',
            'phone' => '9811111111',
            'address' => 'Lalitpur',
            'date_of_birth' => '2001-02-03',
        ], $overrides);
    }

    public function test_guest_cannot_access_student_routes(): void
    {
        $student = $this->makeStudent();

        $this->get(route('students.index'))->assertRedirect('/login');
        $this->get(route('students.create'))->assertRedirect('/login');
        $this->get(route('students.show', $student->id))->assertRedirect('/login');
        $this->get(route('students.edit', $student->id))->assertRedirect('/login');
    }

    public function test_regular_user_can_manage_students(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('students.index'))
            ->assertOk();

        $this->actingAs($user)
            ->get(route('students.create'))
            ->assertOk();

        $this->actingAs($user)
            ->post(route('students.store'), $this->validStudentData())
            ->assertRedirect(route('students.index'));

        $student = Student::where('email', 'new.student@example.com')->firstOrFail();

        $this->actingAs($user)
            ->get(route('students.show', $student->id))
            ->assertOk()
            ->assertSee($student->name);

        $this->actingAs($user)
            ->get(route('students.edit', $student->id))
            ->assertOk();

        $this->actingAs($user)
            ->put(route('students.update', $student->id), $this->validStudentData([
                'name' => 'Updated Student',
                'email' => 'updated.student@example.com',
            ]))
            ->assertRedirect(route('students.show', $student->id));

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'name' => 'Updated Student',
            'email' => 'updated.student@example.com',
        ]);

        $this->actingAs($user)
            ->delete(route('students.destroy', $student->id))
            ->assertRedirect(route('students.index'));

        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }

    public function test_students_are_shared_between_all_authenticated_users(): void
    {
        $userOne = User::factory()->create();
        $userTwo = User::factory()->create();
        $student = $this->makeStudent('shared@example.com');

        $this->actingAs($userTwo)
            ->get(route('students.index'))
            ->assertOk();

        $this->actingAs($userTwo)
            ->getJson(route('students.data'))
            ->assertOk()
            ->assertJsonFragment(['email' => 'shared@example.com']);

        $this->actingAs($userTwo)
            ->get(route('students.show', $student->id))
            ->assertOk();

        $this->actingAs($userTwo)
            ->get(route('students.edit', $student->id))
            ->assertOk();

        $this->actingAs($userTwo)
            ->put(route('students.update', $student->id), $this->validStudentData([
                'name' => 'Shared Student Updated',
                'email' => 'shared@example.com',
            ]))
            ->assertRedirect(route('students.show', $student->id));

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'name' => 'Shared Student Updated',
        ]);
    }

    public function test_admin_can_manage_students(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = $this->makeStudent('admin-student@example.com');

        $this->actingAs($admin)
            ->get(route('students.index'))
            ->assertOk();

        $this->actingAs($admin)
            ->getJson(route('students.data'))
            ->assertOk()
            ->assertJsonFragment(['email' => 'admin-student@example.com']);

        $this->actingAs($admin)
            ->get(route('students.show', $student->id))
            ->assertOk();

        $this->actingAs($admin)
            ->get(route('students.edit', $student->id))
            ->assertOk();

        $this->actingAs($admin)
            ->post(route('students.store'), $this->validStudentData([
                'name' => 'Admin Created Student',
                'email' => 'admin-created@example.com',
            ]))
            ->assertRedirect(route('students.index'));

        $this->assertDatabaseHas('students', [
            'email' => 'admin-created@example.com',
        ]);

        $this->actingAs($admin)
            ->delete(route('students.destroy', $student->id))
            ->assertRedirect(route('students.index'));

        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }
}
