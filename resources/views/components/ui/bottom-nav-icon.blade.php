@props(['name'])

<svg class="bottom-nav-glyph relative z-[1] h-[22px] w-[22px] shrink-0" viewBox="0 0 24 24" fill="none" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">
    @switch($name)
        @case('dashboard')
        @case('home')
            <path d="M3 10.25L12 3L21 10.25V20C21 20.5523 20.5523 21 20 21H15V14.5C15 13.9477 14.5523 13.5 14 13.5H10C9.44772 13.5 9 13.9477 9 14.5V21H4C3.44772 21 3 20.5523 3 20V10.25Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
            @break

        @case('task_alt')
            <rect x="4.5" y="4.5" width="15" height="16.5" rx="2.5" stroke="currentColor" stroke-width="1.8" />
            <path d="M9 4.5V3.5C9 2.94772 9.44772 2.5 10 2.5H14C14.5523 2.5 15 2.94772 15 3.5V4.5M8.5 11.5L10.5 13.5L15.5 8.5M8.5 16.5H15.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
            @break

        @case('view_kanban')
            <rect x="3.5" y="4.5" width="4.2" height="15" rx="1.3" stroke="currentColor" stroke-width="1.8" />
            <rect x="9.9" y="4.5" width="4.2" height="10" rx="1.3" stroke="currentColor" stroke-width="1.8" />
            <rect x="16.3" y="4.5" width="4.2" height="12.5" rx="1.3" stroke="currentColor" stroke-width="1.8" />
            @break

        @case('groups')
            <circle cx="12" cy="8" r="2.6" stroke="currentColor" stroke-width="1.8" />
            <path d="M7.6 18.5C7.6 15.8 9.5 14 12 14C14.5 14 16.4 15.8 16.4 18.5M2.5 18C2.5 15.9 4 14.5 5.8 14.5C6.5 14.5 7.2 14.7 7.7 15M21.5 18C21.5 15.9 20 14.5 18.2 14.5C17.5 14.5 16.8 14.7 16.3 15" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
            <circle cx="5.8" cy="9.6" r="2" stroke="currentColor" stroke-width="1.6" />
            <circle cx="18.2" cy="9.6" r="2" stroke="currentColor" stroke-width="1.6" />
            @break
    @endswitch
</svg>
