@props(['name'])

<svg class="bottom-nav-glyph relative z-[1] h-[22px] w-[22px] shrink-0" viewBox="0 0 24 24" fill="none" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">
    @switch($name)
        @case('dashboard')
        @case('home')
            <path class="icon-outline" d="M3 10.25L12 3L21 10.25V20C21 20.5523 20.5523 21 20 21H15V14.5C15 13.9477 14.5523 13.5 14 13.5H10C9.44772 13.5 9 13.9477 9 14.5V21H4C3.44772 21 3 20.5523 3 20V10.25Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
            <path class="icon-filled" d="M11.37 3.22C11.74 2.93 12.26 2.93 12.63 3.22L20.63 9.48C20.86 9.67 21 9.95 21 10.25V19.5C21 20.33 20.33 21 19.5 21H15.25C14.84 21 14.5 20.66 14.5 20.25V15C14.5 14.17 13.83 13.5 13 13.5H11C10.17 13.5 9.5 14.17 9.5 15V20.25C9.5 20.66 9.16 21 8.75 21H4.5C3.67 21 3 20.33 3 19.5V10.25C3 9.95 3.14 9.67 3.37 9.48L11.37 3.22Z" fill="currentColor" />
            @break

        @case('task_alt')
            <g class="icon-outline">
                <rect x="4.5" y="4.5" width="15" height="16.5" rx="2.5" stroke="currentColor" stroke-width="1.8" />
                <path d="M9 4.5V3.5C9 2.94772 9.44772 2.5 10 2.5H14C14.5523 2.5 15 2.94772 15 3.5V4.5" stroke="currentColor" stroke-width="1.8" />
                <path d="M8.5 11.5L10.5 13.5L15.5 8.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M8.5 16.5H15.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
            </g>
            <g class="icon-filled">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M10 2.5C9.44772 2.5 9 2.94772 9 3.5V4.5H7C5.34315 4.5 4 5.84315 4 7.5V18.5C4 20.1569 5.34315 21.5 7 21.5H17C18.6569 21.5 20 20.1569 20 18.5V7.5C20 5.84315 18.6569 4.5 17 4.5H15V3.5C15 2.94772 14.5523 2.5 14 2.5H10ZM16.2071 9.20711C16.5976 8.81658 16.5976 8.18342 16.2071 7.79289C15.8166 7.40237 15.1834 7.40237 14.7929 7.79289L10.5 12.0858L9.20711 10.7929C8.81658 10.4024 8.18342 10.4024 7.79289 10.7929C7.40237 11.1834 7.40237 11.8166 7.79289 12.2071L9.79289 14.2071C10.1834 14.5976 10.8166 14.5976 11.2071 14.2071L16.2071 9.20711ZM8.5 16C7.94772 16 7.5 16.4477 7.5 17C7.5 17.5523 7.94772 18 8.5 18H15.5C16.0523 18 16.5 17.5523 16.5 17C16.5 16.4477 16.0523 16 15.5 16H8.5Z" fill="currentColor" />
            </g>
            @break

        @case('view_kanban')
            <g class="icon-outline">
                <rect x="3.5" y="4.5" width="4.2" height="15" rx="1.3" stroke="currentColor" stroke-width="1.8" />
                <rect x="9.9" y="4.5" width="4.2" height="10" rx="1.3" stroke="currentColor" stroke-width="1.8" />
                <rect x="16.3" y="4.5" width="4.2" height="12.5" rx="1.3" stroke="currentColor" stroke-width="1.8" />
            </g>
            <g class="icon-filled">
                <rect x="3.2" y="4.2" width="4.6" height="15.6" rx="1.4" fill="currentColor" />
                <rect x="9.7" y="4.2" width="4.6" height="10.4" rx="1.4" fill="currentColor" />
                <rect x="16.2" y="4.2" width="4.6" height="13" rx="1.4" fill="currentColor" />
            </g>
            @break

        @case('groups')
            <g class="icon-outline">
                <circle cx="12" cy="8" r="2.6" stroke="currentColor" stroke-width="1.8" />
                <path d="M7.6 18.5C7.6 15.8 9.5 14 12 14C14.5 14 16.4 15.8 16.4 18.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                <circle cx="5.8" cy="9.6" r="2" stroke="currentColor" stroke-width="1.6" />
                <path d="M2.5 18C2.5 15.9 4 14.5 5.8 14.5C6.5 14.5 7.2 14.7 7.7 15" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" />
                <circle cx="18.2" cy="9.6" r="2" stroke="currentColor" stroke-width="1.6" />
                <path d="M21.5 18C21.5 15.9 20 14.5 18.2 14.5C17.5 14.5 16.8 14.7 16.3 15" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" />
            </g>
            <g class="icon-filled">
                <circle cx="5.8" cy="9.5" r="2.2" fill="currentColor" fill-opacity=".8" />
                <path d="M2.2 18.2C2.2 15.9 3.8 14.4 5.8 14.4C6.6 14.4 7.3 14.6 7.9 15C7 16 6.5 17.3 6.5 18.7H2.7C2.42 18.7 2.2 18.48 2.2 18.2Z" fill="currentColor" fill-opacity=".8" />
                <circle cx="18.2" cy="9.5" r="2.2" fill="currentColor" fill-opacity=".8" />
                <path d="M21.8 18.2C21.8 15.9 20.2 14.4 18.2 14.4C17.4 14.4 16.7 14.6 16.1 15C17 16 17.5 17.3 17.5 18.7H21.3C21.58 18.7 21.8 18.48 21.8 18.2Z" fill="currentColor" fill-opacity=".8" />
                <circle cx="12" cy="7.8" r="2.8" fill="currentColor" />
                <path d="M7.3 18.7C7.3 15.7 9.4 13.8 12 13.8C14.6 13.8 16.7 15.7 16.7 18.7C16.7 19.09 16.39 19.4 16 19.4H8C7.61 19.4 7.3 19.09 7.3 18.7Z" fill="currentColor" />
            </g>
            @break
    @endswitch
</svg>
