<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    private const PER_PAGE = 10;

    // Display the student page. Student data is loaded separately.
    public function index()
    {
        return view('student.list');
    }

    // Return paginated and filtered student data as JSON.
    public function data(Request $request): JsonResponse
    {
        $search = $request->query('search', '');
        $search = is_string($search) ? trim($search) : '';
        $page = max(1, (int) $request->query('page', 1));

        $query = Student::query();

        if ($search !== '') {
            $query->where(function ($query) use ($search) {
                $query->where('name', 'like', '%'.$search.'%')
                    ->orWhere('email', 'like', '%'.$search.'%')
                    ->orWhere('phone', 'like', '%'.$search.'%');
            });
        }

        $total = (clone $query)->count();

        $lastPage = max(1, (int) ceil($total / self::PER_PAGE));
        $page = min($page, $lastPage);

        $students = $query
            ->orderBy('id')
            ->skip(($page - 1) * self::PER_PAGE)
            ->take(self::PER_PAGE)
            ->get();

        return response()->json([
            'students' => $students,
            'current_page' => $page,
            'last_page' => $lastPage,
        ]);
    }
}
