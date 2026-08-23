<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Http\Resources\StudentResource;
use App\Services\StudentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class StudentController extends Controller
{
    public function __construct(
        private StudentService $studentService
    ) {}

    public function index(Request $request): AnonymousResourceCollection
{
    $students = $this->studentService->getAllStudents(
        perPage: (int) $request->query('per_page', 15),
        search: $request->query('search'),
        course: $request->query('course'),
        status: $request->query('status'),
    );

    return StudentResource::collection($students);
}

    public function store(StoreStudentRequest $request): JsonResponse
    {
        $student = $this->studentService->createStudent(
            $request->validated()
        );

        return (new StudentResource($student))
            ->response()
            ->setStatusCode(201);
    }

    public function show(string $id): StudentResource
    {
        $student = $this->studentService->getStudent($id);

        if (!$student) {
            abort(404, 'Student not found.');
        }

        return new StudentResource($student);
    }

    public function update(
        UpdateStudentRequest $request,
        string $id
    ): StudentResource {
        $student = $this->studentService->getStudent($id);

        if (!$student) {
            abort(404, 'Student not found.');
        }

        $student = $this->studentService->updateStudent(
            $student,
            $request->validated()
        );

        return new StudentResource($student);
    }

    public function destroy(string $id): JsonResponse
    {
        $student = $this->studentService->getStudent($id);

        if (!$student) {
            abort(404, 'Student not found.');
        }

        $this->studentService->deleteStudent($student);

        return response()->json([
            'message' => 'Student deleted successfully.',
        ]);
    }
}