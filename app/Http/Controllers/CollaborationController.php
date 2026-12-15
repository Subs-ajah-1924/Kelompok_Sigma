<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\Task;
use App\Models\User;
use App\TaskStatus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CollaborationController extends Controller
{
    public function index(Request $request): View
    {
        $groups = $request->user()->groups()->with(['members', 'tasks.user'])->latest()->get();
        $allTasks = $groups->flatMap->tasks;
        $courses = $request->user()->courses()->orderBy('name')->get();

        return view('collaboration.index', [
            'groups' => $groups,
            'courses' => $courses,
            'allTasks' => $allTasks,
            'todoTasks' => $allTasks->where('status', TaskStatus::Todo),
            'progressTasks' => $allTasks->where('status', TaskStatus::InProgress),
            'doneTasks' => $allTasks->where('status', TaskStatus::Done),
            'totalTasks' => $allTasks->count(),
        ]);
    }

    public function show(Request $request, Group $group): View
    {
        $this->ensureMember($request, $group);
        $group->load(['members', 'tasks.user']);

        return view('collaboration.show', compact('group'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
            'course_name' => ['nullable', 'string', 'max:100'],
            'project_name' => ['nullable', 'string', 'max:150'],
            'deadline' => ['nullable', 'date'],
        ]);
        $data['owner_id'] = $request->user()->id;
        $data['invite_code'] = strtoupper(Str::random(8));
        $group = Group::create($data);
        $group->members()->attach($request->user()->id, ['role' => 'owner']);

        return back()->with('success', 'Kelompok berhasil dibuat. Kode undangan: '.$group->invite_code);
    }

    public function join(Request $request): RedirectResponse
    {
        $data = $request->validate(['invite_code' => ['required', 'string', 'max:12']]);
        $group = Group::where('invite_code', strtoupper($data['invite_code']))->first();
        if (! $group) {
            return back()->withErrors(['invite_code' => 'Kode undangan tidak ditemukan.'])->withInput();
        }
        $group->members()->syncWithoutDetaching([$request->user()->id => ['role' => 'member']]);

        return back()->with('success', 'Berhasil bergabung ke kelompok '.$group->name.'.');
    }

    public function update(Request $request, Group $group): RedirectResponse
    {
        $this->ensureOwner($request, $group);
        $group->update($request->validate(['name' => ['required', 'string', 'max:100'], 'description' => ['nullable', 'string', 'max:1000'], 'course_name' => ['nullable', 'string', 'max:100'], 'project_name' => ['nullable', 'string', 'max:150'], 'deadline' => ['nullable', 'date']]));

        return back()->with('success', 'Informasi kelompok diperbarui.');
    }

    public function destroy(Request $request, Group $group): RedirectResponse
    {
        $this->ensureOwner($request, $group);
        $group->delete();

        return back()->with('success', 'Kelompok berhasil dihapus.');
    }

    public function removeMember(Request $request, Group $group, User $user): RedirectResponse
    {
        $this->ensureOwner($request, $group);
        abort_if($user->is($group->owner), 422, 'Ketua tidak dapat dikeluarkan.');
        $group->members()->detach($user);

        return back()->with('success', 'Anggota dikeluarkan.');
    }

    public function storeTask(Request $request, Group $group): RedirectResponse
    {
        $this->ensureMember($request, $group);
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'deadline' => ['required', 'date'],
            'assignee_id' => ['nullable', 'integer', 'exists:users,id'],
            'attachments.*' => ['nullable', 'file', 'mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,zip,jpg,jpeg,png', 'max:2048'],
        ]);

        $assignee = $group->members()->whereKey($data['assignee_id'] ?? $request->user()->id)->exists()
            ? ($data['assignee_id'] ?? $request->user()->id)
            : $request->user()->id;

        $task = Task::create([
            'user_id' => $assignee,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'deadline' => $data['deadline'],
            'difficulty' => 'sedang',
            'status' => TaskStatus::Todo,
        ]);
        $group->tasks()->attach($task);

        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('task-attachments', 'public');
                $task->attachments()->create([
                    'file_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                    'mime_type' => $file->getMimeType(),
                    'file_size' => $file->getSize(),
                ]);
            }
        }

        return back()->with('success', 'Tugas kelompok dibuat dengan lampiran.');
    }

    public function updateTask(Request $request, Group $group, Task $task): RedirectResponse
    {
        $this->ensureMember($request, $group);
        abort_unless($group->tasks()->whereKey($task)->exists(), 404);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'deadline' => ['nullable', 'date'],
            'status' => ['required', 'in:todo,in_progress,done'],
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
        ]);

        if (isset($data['user_id']) && ! $group->members()->whereKey($data['user_id'])->exists()) {
            return back()->withErrors(['user_id' => 'Penanggung jawab harus merupakan anggota kelompok.']);
        }

        // Only assignee or group owner can change status
        if ($task->status->value !== $data['status']) {
            if ($task->user_id !== $request->user()->id && $group->owner_id !== $request->user()->id) {
                return back()->withErrors(['status' => 'Hanya penanggung jawab atau ketua kelompok yang dapat mengubah status tugas ini.']);
            }
        }

        $task->update($data);

        return back()->with('success', 'Tugas kelompok diperbarui.');
    }

    public function destroyTask(Request $request, Group $group, Task $task): RedirectResponse
    {
        $this->ensureOwner($request, $group);
        abort_unless($group->tasks()->whereKey($task)->exists(), 404);
        $task->delete();

        return back()->with('success', 'Tugas kelompok dihapus.');
    }

    private function ensureMember(Request $request, Group $group): void
    {
        abort_unless($group->members()->whereKey($request->user()->id)->exists(), 403);
    }

    public function ensureOwner(Request $request, Group $group): void
    {
        abort_unless($group->owner_id === $request->user()->id, 403);
    }

    public function showTask(Request $request, Group $group, Task $task): View
    {
        $this->ensureMember($request, $group);
        abort_unless($group->tasks()->whereKey($task)->exists(), 404);
        $task->load(['user', 'messages.user']);

        return view('collaboration.tasks.show', compact('group', 'task'));
    }

    public function storeMessage(Request $request, Group $group): RedirectResponse
    {
        $this->ensureMember($request, $group);
        $data = $request->validate(['message' => ['required', 'string', 'max:2000']]);
        $group->messages()->create([
            'user_id' => $request->user()->id,
            'message' => $data['message'],
        ]);

        return back()->with('success', 'Pesan dikirim.');
    }

    public function storeComment(Request $request, Group $group, Task $task): RedirectResponse
    {
        $this->ensureMember($request, $group);
        abort_unless($group->tasks()->whereKey($task)->exists(), 404);
        $data = $request->validate(['message' => ['required', 'string', 'max:2000']]);
        $task->messages()->create([
            'group_id' => $group->id,
            'user_id' => $request->user()->id,
            'message' => $data['message'],
        ]);

        return back()->with('success', 'Komentar ditambahkan.');
    }
}
