<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\Task;
use App\Models\TaskAttachment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TaskAttachmentController extends Controller
{
    public function store(Request $request, Group $group, Task $task)
    {
        abort_unless($group->members()->whereKey($request->user()->id)->exists(), 403);
        abort_unless($group->tasks()->whereKey($task)->exists(), 404);

        $request->validate([
            'attachments.*' => ['required', 'file', 'mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,zip,jpg,jpeg,png', 'max:2048'],
        ]);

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

        return back()->with('success', 'Lampiran berhasil diunggah.');
    }

    public function destroy(Request $request, Group $group, Task $task, TaskAttachment $attachment)
    {
        abort_unless($group->members()->whereKey($request->user()->id)->exists(), 403);
        abort_unless($group->tasks()->whereKey($task)->exists(), 404);
        abort_unless($attachment->task_id === $task->id, 404);

        Storage::disk('public')->delete($attachment->file_path);
        $attachment->delete();

        return back()->with('success', 'Lampiran berhasil dihapus.');
    }

    public function download(Request $request, Group $group, Task $task, TaskAttachment $attachment): StreamedResponse
    {
        abort_unless($group->members()->whereKey($request->user()->id)->exists(), 403);
        abort_unless($group->tasks()->whereKey($task)->exists(), 404);
        abort_unless($attachment->task_id === $task->id, 404);

        return Storage::disk('public')->download($attachment->file_path, $attachment->file_name);
    }
}
