@props(['type' => 'card', 'count' => 3])

@if($type === 'card')
    <div class="animate-pulse space-y-4">
        @for($i = 0; $i < $count; $i++)
            <div class="rounded-xl border border-outline-variant dark:border-slate-800 bg-surface-container-lowest dark:bg-slate-900 p-4">
                <div class="flex items-start justify-between">
                    <div class="flex-1 space-y-3">
                        <div class="h-4 bg-slate-200 dark:bg-slate-700 rounded w-3/4"></div>
                        <div class="h-3 bg-slate-200 dark:bg-slate-700 rounded w-1/2"></div>
                    </div>
                    <div class="h-8 w-8 bg-slate-200 dark:bg-slate-700 rounded-full"></div>
                </div>
                <div class="mt-4 flex gap-2">
                    <div class="h-6 bg-slate-200 dark:bg-slate-700 rounded-full w-16"></div>
                    <div class="h-6 bg-slate-200 dark:bg-slate-700 rounded-full w-20"></div>
                </div>
            </div>
        @endfor
    </div>
@elseif($type === 'list')
    <div class="animate-pulse space-y-3">
        @for($i = 0; $i < $count; $i++)
            <div class="flex items-center gap-4 p-3 rounded-xl bg-surface-container-lowest dark:bg-slate-900">
                <div class="h-10 w-10 bg-slate-200 dark:bg-slate-700 rounded-full"></div>
                <div class="flex-1 space-y-2">
                    <div class="h-4 bg-slate-200 dark:bg-slate-700 rounded w-2/3"></div>
                    <div class="h-3 bg-slate-200 dark:bg-slate-700 rounded w-1/3"></div>
                </div>
            </div>
        @endfor
    </div>
@elseif($type === 'table')
    <div class="animate-pulse">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-outline-variant dark:border-slate-800">
                        @for($i = 0; $i < 4; $i++)
                            <th class="px-4 py-3 text-left">
                                <div class="h-4 bg-slate-200 dark:bg-slate-700 rounded w-20"></div>
                            </th>
                        @endfor
                    </tr>
                </thead>
                <tbody>
                    @for($i = 0; $i < $count; $i++)
                        <tr class="border-b border-outline-variant dark:border-slate-800">
                            @for($j = 0; $j < 4; $j++)
                                <td class="px-4 py-4">
                                    <div class="h-4 bg-slate-200 dark:bg-slate-700 rounded w-full"></div>
                                </td>
                            @endfor
                        </tr>
                    @endfor
                </tbody>
            </table>
        </div>
    </div>
@elseif($type === 'grid')
    <div class="animate-pulse grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @for($i = 0; $i < $count; $i++)
            <div class="rounded-xl border border-outline-variant dark:border-slate-800 bg-surface-container-lowest dark:bg-slate-900 p-4">
                <div class="aspect-video bg-slate-200 dark:bg-slate-700 rounded-lg mb-3"></div>
                <div class="space-y-2">
                    <div class="h-4 bg-slate-200 dark:bg-slate-700 rounded w-3/4"></div>
                    <div class="h-3 bg-slate-200 dark:bg-slate-700 rounded w-1/2"></div>
                </div>
            </div>
        @endfor
    </div>
@endif
