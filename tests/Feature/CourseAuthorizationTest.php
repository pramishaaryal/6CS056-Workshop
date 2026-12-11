<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private function makeCourse(User $owner, string $name = 'Test Course'): Course
    {
        return Course::create([
            'name' => $name,
            'description' => 'A test course.',
            'duration' => 10,
            'fee' => 100,
            'difficulty' => 'Easy',
            'is_active' => true,
            'user_id' => $owner->id,
        ]);
    }

    private function validCourseData(array $overrides = []): array
    {
        return array_merge([
            'name' => 'New Course',
            'description' => 'Course description.',
            'duration' => 12,
            'fee' => 250,
            'difficulty' => 'Medium',
            'is_active' => 1,
        ], $overrides);
    }

    public function test_guest_cannot_access_courses(): void
    {
        $course = $this->makeCourse(User::factory()->create());

        $this->get(route('courses.index'))->assertRedirect('/login');
        $this->get(route('courses.create'))->assertRedirect('/login');
        $this->get(route('courses.show', $course))->assertRedirect('/login');
        $this->get(route('courses.edit', $course))->assertRedirect('/login');
    }

    public function test_regular_user_only_sees_their_own_courses_in_the_index(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $ownCourse = $this->makeCourse($owner, 'Owner Course');
        $otherCourse = $this->makeCourse($otherUser, 'Other Course');

        $this->actingAs($owner)
            ->get(route('courses.index'))
            ->assertOk()
            ->assertSee($ownCourse->name)
            ->assertDontSee($otherCourse->name);
    }

    public function test_regular_user_can_manage_their_own_course(): void
    {
        $owner = User::factory()->create();
        $course = $this->makeCourse($owner, 'My Course');

        $this->actingAs($owner)
            ->get(route('courses.show', $course))
            ->assertOk();

        $this->actingAs($owner)
            ->get(route('courses.edit', $course))
            ->assertOk();

        $this->actingAs($owner)
            ->put(route('courses.update', $course), $this->validCourseData([
                'name' => 'Updated Course',
            ]))
            ->assertRedirect(route('courses.index'));

        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'name' => 'Updated Course',
        ]);

        $this->actingAs($owner)
            ->delete(route('courses.destroy', $course))
            ->assertRedirect(route('courses.index'));

        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }

    public function test_regular_user_cannot_access_another_users_course(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $course = $this->makeCourse($owner, 'Private Course');

        $this->actingAs($otherUser)
            ->get(route('courses.show', $course))
            ->assertForbidden();

        $this->actingAs($otherUser)
            ->get(route('courses.edit', $course))
            ->assertForbidden();

        $this->actingAs($otherUser)
            ->put(route('courses.update', $course), $this->validCourseData())
            ->assertForbidden();

        $this->actingAs($otherUser)
            ->delete(route('courses.destroy', $course))
            ->assertForbidden();

        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'name' => 'Private Course',
        ]);
    }

    public function test_admin_can_view_all_courses_in_the_index(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $owner = User::factory()->create();

        $courseOne = $this->makeCourse($admin, 'Admin Course');
        $courseTwo = $this->makeCourse($owner, 'Staff Course');

        $this->actingAs($admin)
            ->get(route('courses.index'))
            ->assertOk()
            ->assertSee($courseOne->name)
            ->assertSee($courseTwo->name);
    }

    public function test_admin_can_manage_any_course(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $owner = User::factory()->create();
        $course = $this->makeCourse($owner, 'Staff Course');

        $this->actingAs($admin)
            ->get(route('courses.show', $course))
            ->assertOk();

        $this->actingAs($admin)
            ->get(route('courses.edit', $course))
            ->assertOk();

        $this->actingAs($admin)
            ->put(route('courses.update', $course), $this->validCourseData([
                'name' => 'Admin Updated Course',
            ]))
            ->assertRedirect(route('courses.index'));

        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'name' => 'Admin Updated Course',
        ]);

        $this->actingAs($admin)
            ->delete(route('courses.destroy', $course))
            ->assertRedirect(route('courses.index'));

        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }

    public function test_course_create_form_is_available_to_authenticated_users(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('courses.create'))
            ->assertOk()
            ->assertSee('Create Course');
    }

    public function test_creating_a_course_assigns_the_authenticated_user_as_owner(): void
    {
        $owner = User::factory()->create();

        $this->actingAs($owner)
            ->post(route('courses.store'), $this->validCourseData([
                'name' => 'Owned Course',
            ]))
            ->assertRedirect(route('courses.index'));

        $course = Course::where('name', 'Owned Course')->firstOrFail();

        $this->assertSame($owner->id, $course->user_id);
    }

    public function test_user_id_cannot_be_injected_from_the_browser(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $this->actingAs($owner)
            ->post(route('courses.store'), $this->validCourseData([
                'name' => 'Safe Course',
                'user_id' => $otherUser->id,
            ]))
            ->assertRedirect(route('courses.index'));

        $course = Course::where('name', 'Safe Course')->firstOrFail();

        $this->assertSame($owner->id, $course->user_id);
        $this->assertNotSame($otherUser->id, $course->user_id);
    }
}
