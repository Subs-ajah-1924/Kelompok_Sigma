<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-surface-container flex items-center justify-center text-primary-container shadow-xs">
                <span class="material-symbols-outlined text-[24px]">view_kanban</span>
            </div>
            <h1 class="font-headline-lg text-headline-lg text-on-surface font-bold tracking-tight">Kanban Board</h1>
        </div>
    </x-slot>

    <div id="kanban-board" class="grid min-w-0 grid-cols-1 gap-4 md:grid-cols-3 md:gap-6">
        @foreach (['todo' => 'To Do', 'in_progress' => 'In Progress', 'done' => 'Done'] as $status => $label)
            <section class="rounded-2xl bg-surface-container-low p-4 border border-surface-container-high flex flex-col gap-3" aria-labelledby="kanban-{{ $status }}">
                <div class="flex items-center justify-between px-1">
                    <h3 id="kanban-{{ $status }}" class="font-title-md text-title-md text-on-surface font-semibold">{{ $label }}</h3>
                    <span class="kanban-count px-2 py-0.5 rounded-full bg-surface-container-high text-on-surface-variant font-label-sm text-label-sm font-semibold">{{ $columns[$status]->count() }}</span>
                </div>
                <div class="kanban-column flex flex-col gap-3 min-h-[200px] rounded-xl transition-colors" data-status="{{ $status }}" aria-label="Tugas {{ $label }}">
                    @forelse ($columns[$status] as $task)
                        <article class="kanban-card cursor-grab active:cursor-grabbing rounded-xl bg-surface-container-lowest p-4 border border-surface-container-high shadow-xs flex flex-col gap-2 hover:border-primary-container hover:shadow-md transition-all" data-task-id="{{ $task->id }}">
                            <a href="{{ route('tasks.show', $task) }}" class="font-title-md text-title-md text-on-surface font-medium hover:text-primary">{{ $task->title }}</a>
                            <div class="flex items-center justify-between">
                                <span class="inline-flex max-w-[70%] items-center gap-1.5 truncate rounded-full px-2 py-0.5 font-label-sm text-label-sm font-medium" style="background-color: {{ $task->course?->color ?? '#E2E7FD' }}30; color: {{ $task->course?->color ?? '#4F46E5' }}"><span class="h-1.5 w-1.5 shrink-0 rounded-full" style="background-color: {{ $task->course?->color ?? '#4F46E5' }}"></span><span class="truncate">{{ $task->course->name ?? 'Tanpa MK' }}</span></span>
                                <span class="font-label-sm text-label-sm text-on-surface-variant">{{ $task->deadline->format('d M') }}</span>
                            </div>
                        </article>
                    @empty
                        <x-ui.empty-state 
                            type="no-tasks" 
                            title="Tidak ada tugas" 
                            description="Belum ada tugas di kolom {{ $label }}." 
                            class="py-8" />
                    @endforelse
                </div>
            </section>
        @endforeach
    </div>
</x-app-layout>
