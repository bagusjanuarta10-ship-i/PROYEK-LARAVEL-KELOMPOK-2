<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AnandaController extends Controller
{
    public function index(Request $request)
    {
        $activeMenu = (string) $request->query('menu', 'ringkasan');
        if (! in_array($activeMenu, ['ringkasan', 'daftar-tugas', 'tambah-tugas', 'tenggat'], true)) {
            $activeMenu = 'ringkasan';
        }

        $query = trim((string) $request->query('q', ''));
        $tasks = Task::query()
            ->when($query !== '', function ($tasks) use ($query) {
                $tasks->where(function ($matches) use ($query) {
                    $matches->where('judul', 'like', "%{$query}%")
                        ->orWhere('mata_kuliah', 'like', "%{$query}%");
                });
            })
            ->latest()
            ->get();
        $recentTasks = Task::latest()->limit(5)->get();
        $totalCount = Task::count();
        $pendingCount = Task::where('status', Task::STATUSES[0])->count();
        $inProgressCount = Task::where('status', Task::STATUSES[1])->count();
        $completedCount = Task::where('status', Task::STATUSES[2])->count();
        $upcomingTasks = Task::whereDate('tenggat', '>=', now()->toDateString())
            ->orderBy('tenggat')
            ->get();

        return view('ananda', compact(
            'activeMenu',
            'tasks',
            'recentTasks',
            'query',
            'totalCount',
            'pendingCount',
            'inProgressCount',
            'completedCount',
            'upcomingTasks',
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:120'],
            'mata_kuliah' => ['required', 'string', 'max:100'],
            'tenggat' => ['required', 'date_format:Y-m-d'],
            'status' => ['required', Rule::in(Task::STATUSES)],
        ]);

        Task::create($validated);

        return redirect()->route('ananda.index', ['menu' => 'daftar-tugas'])
            ->with('success', 'Tugas berhasil ditambahkan.');
    }

    public function edit(Task $task)
    {
        return view('ananda-edit', [
            'task' => $task,
            'activeMenu' => 'daftar-tugas',
        ]);
    }

    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:120'],
            'mata_kuliah' => ['required', 'string', 'max:100'],
            'tenggat' => ['required', 'date_format:Y-m-d'],
            'status' => ['required', Rule::in(Task::STATUSES)],
        ]);

        $task->update($validated);

        return redirect()->route('ananda.index', ['menu' => 'daftar-tugas'])
            ->with('success', 'Tugas berhasil diperbarui.');
    }

    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()->route('ananda.index', ['menu' => 'daftar-tugas'])
            ->with('success', 'Tugas berhasil dihapus.');
    }
}
