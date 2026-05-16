<?php

namespace App\Http\Controllers;

use App\Http\Requests\AppRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TaskController extends Controller
{
    private const SESSION_KEY = 'tasks_mock';

    /**
     * Data awal mockup (hardcoded array).
     *
     * @return array<int, array{id: int, title: string, description: string, status: string}>
     */
    private function defaultTasks(): array
    {
        return [
            [
                'id' => 1,
                'title' => 'Ide Skripsi',
                'description' => 'Bikin AI buat Smart Farming',
                'status' => 'pending'
            ],
            [
                'id' => 2,
                'title' => 'Persiapan Makrab AMCC',
                'description' => 'Beli arang dan sosis',
                'status' => 'done'
            ],
        ];
    }

    /**
     * @return array<int, array{id: int, title: string, description: string, status: string}>
     */
    private function allTasks(Request $request): array
    {
        if (! $request->session()->has(self::SESSION_KEY)) {
            $request->session()->put(self::SESSION_KEY, $this->defaultTasks());
        }

        return $request->session()->get(self::SESSION_KEY, $this->defaultTasks());
    }

    private function saveTasks(Request $request, array $tasks): void
    {
        $request->session()->put(self::SESSION_KEY, $tasks);
    }

    public function index(Request $request): View
    {
        return view('inihalamannya.index', [
            'tasks' => $this->allTasks($request),
        ]);
    }

    public function store(AppRequest $request): RedirectResponse
    {
        $tasks = $this->allTasks($request);
        $nextId = collect($tasks)->max('id') + 1;

        $data = $request->validated();

        $tasks[] = [
            'id' => $nextId,
            'title' => $data['title'],
            'description' => $data['description'] ?? '',
            'status' => $data['status'] ?? 'pending',
        ];

        $this->saveTasks($request, $tasks);

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Tugas baru berhasil ditambahkan.');
    }

    public function show(Request $request, string $task): JsonResponse
    {
        $id = (int) $task;
        $found = collect($this->allTasks($request))->firstWhere('id', $id);

        if ($found === null) {
            return response()->json(['message' => 'Tugas tidak ditemukan.'], 404);
        }

        return response()->json($found);
    }
}
