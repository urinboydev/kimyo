<?php

namespace App\Repositories\Eloquent;

use App\Models\Lesson;
use App\Repositories\Interfaces\LessonRepositoryInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class LessonRepository implements LessonRepositoryInterface
{
    private Lesson $model;

    public function __construct(Lesson $model)
    {
        $this->model = $model;
    }

    public function getAll(): Collection
    {
        return $this->model->with('translations.language')->orderBy('order')->get();
    }

    public function findById(int $id): ?Lesson
    {
        return $this->model->with('translations.language')->find($id);
    }

    public function create(array $data): Lesson
    {
        return DB::transaction(function () use ($data) {
            $lesson = $this->model->create([
                'type' => $data['type'],
                'order' => $data['order'] ?? 0,
                'is_active' => $data['is_active'] ?? true,
            ]);

            foreach ($data['translations'] as $langId => $trans) {
                $lesson->translations()->create([
                    'language_id' => $langId,
                    'title' => $trans['title'],
                    'content' => $trans['content'] ?? null,
                ]);
            }

            return $lesson->load('translations');
        });
    }

    public function update(int $id, array $data): ?Lesson
    {
        $lesson = $this->model->find($id);
        if (!$lesson) return null;

        return DB::transaction(function () use ($lesson, $data) {
            $lesson->update([
                'type' => $data['type'] ?? $lesson->type,
                'order' => $data['order'] ?? $lesson->order,
                'is_active' => $data['is_active'] ?? $lesson->is_active,
            ]);

            if (isset($data['translations'])) {
                foreach ($data['translations'] as $langId => $trans) {
                    $lesson->translations()->updateOrCreate(
                        ['language_id' => $langId],
                        ['title' => $trans['title'], 'content' => $trans['content'] ?? null]
                    );
                }
            }

            return $lesson->refresh()->load('translations');
        });
    }

    public function delete(int $id): bool
    {
        $lesson = $this->model->find($id);
        return $lesson ? $lesson->delete() : false;
    }
}
