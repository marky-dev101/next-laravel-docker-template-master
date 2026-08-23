<?php

namespace App\Services;

use App\Models\Student;
use App\Repositories\Contracts\StudentRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class StudentService
{
    public function __construct(
        private StudentRepositoryInterface $studentRepository
    ) {}

    public function getAllStudents(
        int $perPage = 15,
        ?string $search = null,
        ?string $course = null,
        ?string $status = null
    ): LengthAwarePaginator {
        return $this->studentRepository->getAll(
            $perPage,
            $search,
            $course,
            $status
        );
    }

    public function getStudent(string $id): ?Student
    {
        return $this->studentRepository->findById($id);
    }

    public function createStudent(array $data): Student
    {
        return $this->studentRepository->create($data);
    }

    public function updateStudent(Student $student, array $data): Student
    {
        return $this->studentRepository->update($student, $data);
    }

    public function deleteStudent(Student $student): bool
    {
        return $this->studentRepository->delete($student);
    }
}