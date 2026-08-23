<?php

namespace App\Repositories\Contracts;

use App\Models\Student;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface StudentRepositoryInterface
{
    public function getAll(
    int $perPage = 15,
    ?string $search = null,
    ?string $course = null,
    ?string $status = null
): LengthAwarePaginator;

    public function findById(string $id): ?Student;

    public function create(array $data): Student;

    public function update(Student $student, array $data): Student;

    public function delete(Student $student): bool;
}