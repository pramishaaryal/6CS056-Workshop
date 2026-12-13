<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Course\StoreCourseRequest;
use App\Http\Requests\Course\UpdateCourseRequest;
use App\Http\Resources\CourseResource;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    /**
     * Display courses.
     * Admin can view all courses.
     * Normal users can view only their own courses.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $user = $request->user();

        $courses = $user->role === 'admin'
            ? Course::orderBy('id', 'asc')->get()
            : $user->courses()->orderBy('id', 'asc')->get();

        return CourseResource::collection($courses);
    }

    /**
     * Store a newly created course.
     * Course ownership is assigned automatically.
     */
    public function store(StoreCourseRequest $request): CourseResource
    {
        $course = $request->user()
            ->courses()
            ->create($request->validated());

        return new CourseResource($course);
    }

    /**
     * Display the specified course.
     */
    public function show(Course $course): CourseResource
    {
        Gate::authorize('manage-course', $course);

        return new CourseResource($course);
    }

    /**
     * Update the specified course.
     */
    public function update(
        UpdateCourseRequest $request,
        Course $course
    ): CourseResource {

        Gate::authorize('manage-course', $course);

        $course->update($request->validated());

        return new CourseResource($course);
    }

    /**
     * Delete the specified course.
     */
    public function destroy(Course $course): Response
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return response()->noContent();
    }
}
