<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IdSystemTest extends TestCase
{
    use RefreshDatabase;

    private function createCourse(string $name): Course
    {
        return Course::create([
            'name' => $name,
            'description' => 'Workshop course.',
            'duration' => 10,
            'fee' => 100,
            'difficulty' => 'Easy',
            'is_active' => true,
        ]);
    }

    private function createStudent(string $email): Student
    {
        return Student::create([
            'name' => 'Student',
            'email' => $email,
            'phone' => '9800000000',
        ]);
    }

    public function test_course_and_student_ids_are_numeric_and_start_independently_at_one(): void
    {
        $courseOne = $this->createCourse('Course One');
        $courseTwo = $this->createCourse('Course Two');
        $studentOne = $this->createStudent('one@example.com');
        $studentTwo = $this->createStudent('two@example.com');

        $this->assertMatchesRegularExpression('/^\d+$/', (string) $courseOne->id);
        $this->assertMatchesRegularExpression('/^\d+$/', (string) $studentOne->id);

        $this->assertSame('1', (string) $courseOne->id);
        $this->assertSame('2', (string) $courseTwo->id);

        $this->assertSame('1', (string) $studentOne->id);
        $this->assertSame('2', (string) $studentTwo->id);
    }

    public function test_courses_are_displayed_in_ascending_id_order(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $one = $this->createCourse('Course One');
        $two = $this->createCourse('Course Two');
        $three = $this->createCourse('Course Three');

        $this->actingAs($user)
            ->get(route('courses.index'))
            ->assertOk()
            ->assertViewHas('courses', function ($courses) use ($one, $two, $three) {
                return $courses->pluck('id')->map(fn ($id) => (int) $id)->all()
                    === [(int) $one->id, (int) $two->id, (int) $three->id];
            })
            ->assertSeeInOrder(['Course One', 'Course Two', 'Course Three']);

        $response = $this->actingAs($user)
            ->getJson(route('courses.search', ['search' => 'Course']))
            ->assertOk();

        $this->assertSame(
            [$one->id, $two->id, $three->id],
            collect($response->json())->pluck('id')->map(fn ($id) => (int) $id)->all()
        );
    }

    public function test_course_ids_restart_at_one_after_all_courses_are_deleted(): void
    {
        $this->createCourse('Course One');
        $this->createCourse('Course Two');
        $this->createCourse('Course Three');

        Course::query()->get()->each->delete();

        $this->assertSame(0, Course::query()->count());
        $this->assertSame('1', (string) $this->createCourse('Fresh Course')->id);
        $this->assertSame('2', (string) $this->createCourse('Second Fresh Course')->id);
    }

    public function test_student_ids_restart_at_one_after_all_students_are_deleted(): void
    {
        $this->createStudent('one@example.com');
        $this->createStudent('two@example.com');
        $this->createStudent('three@example.com');

        Student::query()->get()->each->delete();

        $this->assertSame(0, Student::query()->count());
        $this->assertSame('1', (string) $this->createStudent('fresh@example.com')->id);
        $this->assertSame('2', (string) $this->createStudent('second@example.com')->id);
    }

    public function test_course_id_sequence_does_not_reset_when_courses_remain(): void
    {
        $this->createCourse('Course One');
        $middle = $this->createCourse('Course Two');
        $this->createCourse('Course Three');

        $middle->delete();

        $this->assertGreaterThan(0, Course::query()->count());
        $this->assertSame('4', (string) $this->createCourse('Course Four')->id);
    }

    public function test_student_id_sequence_does_not_reset_when_students_remain(): void
    {
        $this->createStudent('one@example.com');
        $middle = $this->createStudent('two@example.com');
        $this->createStudent('three@example.com');

        $middle->delete();

        $this->assertGreaterThan(0, Student::query()->count());
        $this->assertSame('4', (string) $this->createStudent('four@example.com')->id);
    }

    public function test_course_and_student_id_sequences_reset_independently(): void
    {
        $this->createCourse('Course One');
        $this->createCourse('Course Two');
        $this->createStudent('one@example.com');
        $this->createStudent('two@example.com');

        Course::query()->get()->each->delete();

        $this->assertSame('1', (string) $this->createCourse('Fresh Course')->id);
        $this->assertSame('3', (string) $this->createStudent('three@example.com')->id);
    }
}
