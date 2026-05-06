<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\InterestingTask;
use App\Models\TaskQuestion;
use App\Models\TaskSubmission;
use App\Models\TaskAnswer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class InterestingTaskController extends Controller
{
    // ── Admin: CRUD tasks (GET ro'yxat — listTasks, GET bitta — showTask) ──

    public function store(Request $request): JsonResponse
    {
        $v = Validator::make($request->all(), [
            'title'      => 'required|string|max:255',
            'description'=> 'nullable|string',
            'is_active'  => 'boolean',
            'sort_order' => 'integer|min:0',
        ]);
        if ($v->fails()) return $this->fail($v->errors(), 422);

        $task = InterestingTask::create($v->validated());

        return response()->json(['status' => 'success', 'data' => ['task' => $task]], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $task = InterestingTask::findOrFail($id);
        $v = Validator::make($request->all(), [
            'title'      => 'sometimes|required|string|max:255',
            'description'=> 'nullable|string',
            'is_active'  => 'boolean',
            'sort_order' => 'integer|min:0',
        ]);
        if ($v->fails()) return $this->fail($v->errors(), 422);

        $task->update($v->validated());

        return response()->json(['status' => 'success', 'data' => ['task' => $task]]);
    }

    public function destroy(int $id): JsonResponse
    {
        InterestingTask::findOrFail($id)->delete();

        return response()->json(['status' => 'success', 'data' => null]);
    }

    // ── Admin: Questions ───────────────────────────────────────────

    public function storeQuestion(Request $request, int $taskId): JsonResponse
    {
        $task = InterestingTask::findOrFail($taskId);

        $v = Validator::make($request->all(), [
            'question_type'              => 'required|in:text,image,match,word_search',
            'body'                       => 'required|string',
            'sort_order'                 => 'integer|min:0',
            'image'                      => 'nullable|image|max:5120',
            'match_left'                 => 'nullable|array|min:2',
            'match_left.*'               => 'required|string|max:2000',
            'match_right'                => 'nullable|array|min:2',
            'match_right.*'              => 'required|string|max:2000',
            // word_search
            'word_search_grid'           => 'nullable|array|min:2',
            'word_search_grid.*'         => 'array|min:1',
            'word_search_grid.*.*'       => 'string|max:10',
            'word_search_clues'          => 'nullable|array|min:1',
            'word_search_clues.*.formula'     => 'required|string|max:200',
            'word_search_clues.*.common_name' => 'required|string|max:200',
            'word_search_clues.*.answer'      => 'required|string|max:200',
        ]);

        $type = $request->input('question_type');

        if ($type === 'match') {
            $v->after(function ($validator) use ($request) {
                $left  = $request->input('match_left', []);
                $right = $request->input('match_right', []);
                if (count($left) < 2 || count($right) < 2) {
                    $validator->errors()->add('match_data', 'Chap va o\'ng ustunda kamida 2 ta qator bo\'lishi kerak.');
                }
                if (count($left) !== count($right)) {
                    $validator->errors()->add('match_data', 'Chap va o\'ng qatorlar soni teng bo\'lishi kerak.');
                }
            });
        }

        if ($type === TaskQuestion::TYPE_WORD_SEARCH) {
            $v->after(function ($validator) use ($request) {
                $grid   = $request->input('word_search_grid', []);
                $clues  = $request->input('word_search_clues', []);
                if (count($grid) < 2) {
                    $validator->errors()->add('word_search_grid', 'Panjara kamida 2 qatordan iborat bo\'lishi kerak.');
                }
                if (count($clues) < 1) {
                    $validator->errors()->add('word_search_clues', 'Kamida 1 ta maslahat (izoh) kiritilishi kerak.');
                }
            });
        }

        if ($v->fails()) {
            return $this->fail($v->errors(), 422);
        }

        if ($type === TaskQuestion::TYPE_IMAGE && !$request->hasFile('image')) {
            return $this->fail(['image' => ['Rasm fayli majburiy']], 422);
        }

        $matchData = null;
        if ($type === TaskQuestion::TYPE_MATCH) {
            $matchData = [
                'left'  => array_values($request->input('match_left', [])),
                'right' => array_values($request->input('match_right', [])),
            ];
        }
        if ($type === TaskQuestion::TYPE_WORD_SEARCH) {
            $clues = array_values($request->input('word_search_clues', []));
            $matchData = [
                'grid'  => $request->input('word_search_grid', []),
                'clues' => array_map(function ($c, $i) {
                    return [
                        'id'          => $i + 1,
                        'formula'     => $c['formula'],
                        'common_name' => $c['common_name'],
                        'answer'      => mb_strtoupper($c['answer']),
                    ];
                }, $clues, array_keys($clues)),
            ];
        }

        $q = $task->questions()->create([
            'body'           => $request->input('body'),
            'sort_order'     => $request->integer('sort_order', 0),
            'question_type'  => $type,
            'match_data'     => $matchData,
            'image_path'     => null,
        ]);

        if ($type === TaskQuestion::TYPE_IMAGE && $request->hasFile('image')) {
            $path = $request->file('image')->store("task-questions/{$q->id}", 'public');
            $q->update(['image_path' => $path]);
        }

        return response()->json(['status' => 'success', 'data' => ['question' => $q->fresh()]], 201);
    }

    public function updateQuestion(Request $request, int $taskId, int $questionId): JsonResponse
    {
        $q = TaskQuestion::where('task_id', $taskId)->findOrFail($questionId);

        $v = Validator::make($request->all(), [
            'question_type'                   => 'sometimes|in:text,image,match,word_search',
            'body'                            => 'sometimes|required|string',
            'sort_order'                      => 'sometimes|integer|min:0',
            'image'                           => 'nullable|image|max:5120',
            'match_left'                      => 'nullable|array|min:2',
            'match_left.*'                    => 'required|string|max:2000',
            'match_right'                     => 'nullable|array|min:2',
            'match_right.*'                   => 'required|string|max:2000',
            // word_search
            'word_search_grid'                => 'nullable|array|min:2',
            'word_search_grid.*'              => 'array|min:1',
            'word_search_grid.*.*'            => 'string|max:10',
            'word_search_clues'               => 'nullable|array|min:1',
            'word_search_clues.*.formula'     => 'required|string|max:200',
            'word_search_clues.*.common_name' => 'required|string|max:200',
            'word_search_clues.*.answer'      => 'required|string|max:200',
        ]);

        $type = $request->has('question_type') ? $request->input('question_type') : $q->question_type;

        $v->after(function ($validator) use ($request, $q, $type) {
            if ($type === TaskQuestion::TYPE_MATCH) {
                $hasLeft  = $request->has('match_left');
                $hasRight = $request->has('match_right');
                if ($hasLeft xor $hasRight) {
                    $validator->errors()->add('match_data', 'match_left va match_right birga yuborilishi kerak.');
                    return;
                }
                if ($hasLeft && $hasRight) {
                    $left  = $request->input('match_left', []);
                    $right = $request->input('match_right', []);
                    if (count($left) < 2 || count($right) < 2) {
                        $validator->errors()->add('match_data', 'Chap va o\'ng ustunda kamida 2 ta qator bo\'lishi kerak.');
                    }
                    if (count($left) !== count($right)) {
                        $validator->errors()->add('match_data', 'Chap va o\'ng qatorlar soni teng bo\'lishi kerak.');
                    }
                    return;
                }
                $switchingToMatch = $request->input('question_type') === TaskQuestion::TYPE_MATCH
                    && $q->question_type !== TaskQuestion::TYPE_MATCH;
                if ($switchingToMatch) {
                    $validator->errors()->add('match_data', 'Juftlash ustunlarini yuboring (match_left, match_right).');
                }
            }

            if ($type === TaskQuestion::TYPE_WORD_SEARCH) {
                $hasGrid  = $request->has('word_search_grid');
                $hasClues = $request->has('word_search_clues');
                $switchingToWs = $request->input('question_type') === TaskQuestion::TYPE_WORD_SEARCH
                    && $q->question_type !== TaskQuestion::TYPE_WORD_SEARCH;

                if ($hasGrid) {
                    $grid = $request->input('word_search_grid', []);
                    if (count($grid) < 2) {
                        $validator->errors()->add('word_search_grid', 'Panjara kamida 2 qatordan iborat bo\'lishi kerak.');
                    }
                }
                if ($hasClues) {
                    $clues = $request->input('word_search_clues', []);
                    if (count($clues) < 1) {
                        $validator->errors()->add('word_search_clues', 'Kamida 1 ta maslahat (izoh) kiritilishi kerak.');
                    }
                }
                if ($switchingToWs && !$hasGrid) {
                    $validator->errors()->add('word_search_grid', 'So\'z qidirish panjara (grid) majburiy.');
                }
                if ($switchingToWs && !$hasClues) {
                    $validator->errors()->add('word_search_clues', 'So\'z qidirish izohlarini yuboring.');
                }
            }
        });

        if ($v->fails()) {
            return $this->fail($v->errors(), 422);
        }

        $updates = [];

        if ($request->has('body')) {
            $updates['body'] = $request->input('body');
        }
        if ($request->has('sort_order')) {
            $updates['sort_order'] = $request->integer('sort_order');
        }

        if ($request->has('question_type')) {
            $newType = $request->input('question_type');
            $updates['question_type'] = $newType;

            if ($newType !== TaskQuestion::TYPE_IMAGE && $q->image_path) {
                Storage::disk('public')->delete($q->image_path);
                $updates['image_path'] = null;
            }
            // match_data faqat match yoki word_search bo'lmagan turga o'tganda tozalanadi
            if ($newType !== TaskQuestion::TYPE_MATCH && $newType !== TaskQuestion::TYPE_WORD_SEARCH) {
                $updates['match_data'] = null;
            }
        }

        if ($type === TaskQuestion::TYPE_MATCH && $request->has('match_left') && $request->has('match_right')) {
            $updates['match_data'] = [
                'left'  => array_values($request->input('match_left', [])),
                'right' => array_values($request->input('match_right', [])),
            ];
        }

        if ($type === TaskQuestion::TYPE_WORD_SEARCH && $request->has('word_search_grid') && $request->has('word_search_clues')) {
            $clues = array_values($request->input('word_search_clues', []));
            $updates['match_data'] = [
                'grid'  => $request->input('word_search_grid', []),
                'clues' => array_map(function ($c, $i) {
                    return [
                        'id'          => $i + 1,
                        'formula'     => $c['formula'],
                        'common_name' => $c['common_name'],
                        'answer'      => mb_strtoupper($c['answer']),
                    ];
                }, $clues, array_keys($clues)),
            ];
        }

        if (!empty($updates)) {
            $q->update($updates);
            $q->refresh();
        }

        if ($q->question_type === TaskQuestion::TYPE_IMAGE && $request->hasFile('image')) {
            if ($q->image_path) {
                Storage::disk('public')->delete($q->image_path);
            }
            $path = $request->file('image')->store("task-questions/{$q->id}", 'public');
            $q->update(['image_path' => $path]);
        }

        return response()->json(['status' => 'success', 'data' => ['question' => $q->fresh()]]);
    }

    public function destroyQuestion(int $taskId, int $questionId): JsonResponse
    {
        $q = TaskQuestion::where('task_id', $taskId)->findOrFail($questionId);
        if ($q->image_path) {
            Storage::disk('public')->delete($q->image_path);
        }
        $q->delete();

        return response()->json(['status' => 'success', 'data' => null]);
    }

    // ── Admin: Submissions ─────────────────────────────────────────

    public function submissions(Request $request): JsonResponse
    {
        $query = TaskSubmission::with(['task:id,title', 'user:id,name,email'])
            ->orderByDesc('created_at');

        if ($request->has('task_id')) {
            $query->where('task_id', $request->integer('task_id'));
        }
        if ($request->has('status')) {
            $query->where('status', $request->input('status'));
        }

        return response()->json(['status' => 'success', 'data' => ['submissions' => $query->get()]]);
    }

    public function submissionDetail(int $submissionId): JsonResponse
    {
        $sub = TaskSubmission::with([
            'task:id,title',
            'user:id,name,email',
            'answers.question:id,body,sort_order,question_type,image_path,match_data',
        ])->findOrFail($submissionId);

        return response()->json(['status' => 'success', 'data' => ['submission' => $sub]]);
    }

    public function checkSubmission(Request $request, int $submissionId): JsonResponse
    {
        $sub = TaskSubmission::with('answers')->findOrFail($submissionId);

        $v = Validator::make($request->all(), [
            'teacher_comment' => 'nullable|string',
            'result_visible'  => 'boolean',
            'answers'         => 'array',
            'answers.*.id'    => 'required|integer|exists:task_answers,id',
            'answers.*.is_correct'      => 'nullable|boolean',
            'answers.*.score'           => 'nullable|integer|min:0|max:100',
            'answers.*.teacher_comment' => 'nullable|string',
        ]);
        if ($v->fails()) return $this->fail($v->errors(), 422);

        $data = $v->validated();

        foreach ($data['answers'] ?? [] as $answerData) {
            TaskAnswer::where('id', $answerData['id'])
                ->where('submission_id', $sub->id)
                ->update([
                    'is_correct'      => $answerData['is_correct'] ?? null,
                    'score'           => $answerData['score'] ?? 0,
                    'teacher_comment' => $answerData['teacher_comment'] ?? null,
                ]);
        }

        $totalScore = $sub->answers()->sum('score');

        $sub->update([
            'status'          => 'checked',
            'teacher_comment' => $data['teacher_comment'] ?? $sub->teacher_comment,
            'result_visible'  => $data['result_visible'] ?? $sub->result_visible,
            'total_score'     => $totalScore,
            'checked_at'      => now(),
        ]);

        return response()->json(['status' => 'success', 'data' => ['submission' => $sub->fresh(['answers.question'])]]);
    }

    /** PATCH: { result_visible?: bool } — berilsa aniq o'rnatadi; yo'q bo'lsa toggle (faqat tekshirilgan) */
    public function updateSubmissionVisibility(Request $request, int $submissionId): JsonResponse
    {
        $sub = TaskSubmission::findOrFail($submissionId);

        if ($sub->status !== 'checked') {
            return $this->fail(['submission' => ['Tekshirilguncha natija ko\'rinmasligi sozlanmaydi.']], 422);
        }

        if ($request->has('result_visible')) {
            $v = Validator::make($request->all(), ['result_visible' => 'required|boolean']);
            if ($v->fails()) {
                return $this->fail($v->errors(), 422);
            }
            $sub->update(['result_visible' => $v->validated()['result_visible']]);
        } else {
            $sub->update(['result_visible' => ! $sub->result_visible]);
        }

        $sub->refresh();

        return response()->json(['status' => 'success', 'data' => ['result_visible' => (bool) $sub->result_visible]]);
    }

    /** Tanlangan tekshirilgan topshiriqlar uchun bir xil ko'rinuvchanlik */
    public function bulkUpdateSubmissionVisibility(Request $request): JsonResponse
    {
        $v = Validator::make($request->all(), [
            'submission_ids'   => 'required|array|min:1',
            'submission_ids.*' => 'integer|exists:task_submissions,id',
            'result_visible'   => 'required|boolean',
        ]);
        if ($v->fails()) {
            return $this->fail($v->errors(), 422);
        }

        $ids = $v->validated()['submission_ids'];
        $visible = $v->validated()['result_visible'];

        $updated = TaskSubmission::whereIn('id', $ids)
            ->where('status', 'checked')
            ->update(['result_visible' => $visible]);

        return response()->json(['status' => 'success', 'data' => ['updated' => $updated]]);
    }

    /**
     * public/storage CORS sarlavhasiz chiqishi mumkin (ayniqsa `php artisan serve`).
     * Flutter web Image.network fetch/XHR bilan yuklaydi — shu marshrut orqali fayl beriladi.
     */
    public function publicStorageFile(string $path): \Symfony\Component\HttpFoundation\StreamedResponse|\Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        $relative = str_replace('\\', '/', $path);
        if (str_contains($relative, '..')) {
            abort(404);
        }
        $relative = ltrim($relative, '/');
        if ($relative === '') {
            abort(404);
        }

        $diskRoot = realpath(Storage::disk('public')->path(''));
        if ($diskRoot === false) {
            abort(500);
        }
        $candidate = Storage::disk('public')->path($relative);
        $real = realpath($candidate);
        if ($real === false || ! str_starts_with($real, $diskRoot)) {
            abort(404);
        }

        if (! is_file($real)) {
            abort(404);
        }

        return Storage::disk('public')->response($relative);
    }

    // ── Ro'yxat va bitta mavzu (mobil + admin bir URL) ─────────────

    public function listTasks(Request $request): JsonResponse
    {
        $query = InterestingTask::withCount('questions', 'submissions')
            ->orderBy('sort_order')
            ->orderBy('id');

        $user = $request->user();
        $isAdmin = $user && ($user->role ?? null) === 'admin';

        if (!$isAdmin) {
            $query->where('is_active', true);
        }

        $tasks = $query->get();

        if ($user && !$isAdmin) {
            $taskIds = $tasks->pluck('id');
            if ($taskIds->isNotEmpty()) {
                $subs = TaskSubmission::where('user_id', $user->id)
                    ->whereIn('task_id', $taskIds)
                    ->orderByDesc('created_at')
                    ->get()
                    ->unique('task_id')
                    ->keyBy('task_id');

                foreach ($tasks as $task) {
                    $sub = $subs->get($task->id);
                    $task->setAttribute('my_submission', $sub ? [
                        'id'             => $sub->id,
                        'status'         => $sub->status,
                        'result_visible' => (bool) $sub->result_visible,
                        'total_score'    => (int) $sub->total_score,
                    ] : null);
                }
            }
        }

        return response()->json(['status' => 'success', 'data' => ['tasks' => $tasks]]);
    }

    public function showTask(Request $request, int $id): JsonResponse
    {
        $query = InterestingTask::with('questions');

        $user = $request->user();
        $isAdmin = $user && ($user->role ?? null) === 'admin';

        if (!$isAdmin) {
            $query->where('is_active', true);
        }

        $task = $query->findOrFail($id);

        return response()->json(['status' => 'success', 'data' => ['task' => $task]]);
    }

    public function submit(Request $request, int $id): JsonResponse
    {
        $task = InterestingTask::where('is_active', true)->with('questions')->findOrFail($id);
        $user = $request->user();

        $v = Validator::make($request->all(), [
            'answers'        => 'required|array',
            'answers.*.question_id' => [
                'required',
                'integer',
                Rule::exists('task_questions', 'id')->where('task_id', $task->id),
            ],
            'answers.*.answer_text' => 'required|string',
        ]);
        $v->after(function ($validator) use ($request, $task) {
            $expected = $task->questions->count();
            $answers = $request->input('answers', []);
            if ($expected !== count($answers)) {
                $validator->errors()->add(
                    'answers',
                    "Javoblar soni savollar soniga teng bo'lishi kerak ($expected ta)."
                );
            }
            $ids = array_column($answers, 'question_id');
            if (count($ids) !== count(array_unique($ids))) {
                $validator->errors()->add('answers', 'Takroriy question_id yuborilgan.');
            }
        });
        if ($v->fails()) {
            return $this->fail($v->errors(), 422);
        }

        $data = $v->validated();

        $submission = TaskSubmission::create([
            'task_id'       => $task->id,
            'user_id'       => $user->id,
            'student_name'  => $user->name,
            'student_email' => $user->email,
            'status'        => 'pending',
            'result_visible'=> false,
        ]);

        foreach ($data['answers'] as $ans) {
            TaskAnswer::create([
                'submission_id' => $submission->id,
                'question_id'   => $ans['question_id'],
                'answer_text'   => $ans['answer_text'],
            ]);
        }

        return response()->json([
            'status' => 'success',
            'data'   => ['submission_id' => $submission->id],
        ], 201);
    }

    public function mySubmissions(Request $request): JsonResponse
    {
        $user = $request->user();
        $submissions = TaskSubmission::where('user_id', $user->id)
            ->with('task:id,title')
            ->orderByDesc('created_at')
            ->get();

        return response()->json(['status' => 'success', 'data' => ['submissions' => $submissions]]);
    }

    public function mySubmissionDetail(Request $request, int $submissionId): JsonResponse
    {
        $user = $request->user();
        $sub = TaskSubmission::where('user_id', $user->id)
            ->with(['task:id,title', 'answers.question:id,body,sort_order,question_type,image_path,match_data'])
            ->findOrFail($submissionId);

        if (!$sub->result_visible) {
            return response()->json([
                'status' => 'success',
                'data'   => [
                    'submission' => [
                        'id'             => $sub->id,
                        'task'           => $sub->task,
                        'student_name'   => $sub->student_name,
                        'status'         => $sub->status,
                        'result_visible' => false,
                        'created_at'     => $sub->created_at,
                    ],
                ],
            ]);
        }

        return response()->json(['status' => 'success', 'data' => ['submission' => $sub]]);
    }

    private function fail($errors, int $status = 400): JsonResponse
    {
        return response()->json(['status' => 'fail', 'data' => $errors], $status);
    }
}
