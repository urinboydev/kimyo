<?php

namespace App\Repositories\Interfaces;

use App\Models\Lesson;
use Illuminate\Support\Collection;

interface LessonRepositoryInterface
{
    public function getAll(): Collection;
    public function findById(int $id): ?Lesson;
    public function create(array $data): Lesson;
    public function update(int $id, array $data): ?Lesson;
    public function delete(int $id): bool;
}
