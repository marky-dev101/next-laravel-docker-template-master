<?php

namespace App\Repositories;

use App\Models\Student;
use App\Repositories\Contracts\StudentRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class StudentRepository implements StudentRepositoryInterface
{
    public function getAll(
    int $perPage = 15,
    ?string $search = null,
    ?string $course = null,
    ?string $status = null
): LengthAwarePaginator {
    $query = Student::query();

    if ($search !== null && $search !== '') {
        $query->where(function ($query) use ($search) {
            $query->where('first_name', 'like', "%{$search}%")
                ->orWhere('last_name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%");
        });
    }

    if ($course !== null && $course !== '') {
        $query->where('course', $course);
    }

    if ($status !== null && $status !== '') {
        $query->where('status', $status);
    }

    return $query
        ->latest()
        ->paginate($perPage);
}

    public function findById(string $id): ?Student
    {
        return Student::find($id);
    }

    public function create(array $data): Student
    {
        return Student::create($data);
    }

    public function update(Student $student, array $data): Student
    {
        $student->update($data);

        return $student->refresh();
    }

    public function delete(Student $student): bool
    {
        return $student->delete();
    }
}