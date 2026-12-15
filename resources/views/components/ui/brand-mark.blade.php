<svg {{ $attributes->merge(['viewBox' => '240 240 720 720', 'fill' => 'none', 'role' => 'img', 'aria-label' => 'TasKuy', 'class' => 'overflow-hidden bg-transparent']) }} xmlns="http://www.w3.org/2000/svg">
    <defs>
        <linearGradient id="brand-mark-shine" x1="282" y1="257" x2="689" y2="624" gradientUnits="userSpaceOnUse">
            <stop stop-color="rgb(var(--color-primary))" stop-opacity=".78" />
            <stop offset="1" stop-color="rgb(var(--color-primary))" stop-opacity=".28" />
        </linearGradient>
        <clipPath id="brand-mark-tile-clip">
            <rect x="240" y="240" width="720" height="720" rx="180" />
        </clipPath>
        <filter id="brand-mark-card-shadow" x="326" y="355" width="550" height="190" color-interpolation-filters="sRGB" filterUnits="userSpaceOnUse">
            <feGaussianBlur in="SourceAlpha" stdDeviation="1" />
            <feOffset dy="16" />
            <feComponentTransfer><feFuncA type="linear" slope=".45" /></feComponentTransfer>
            <feMerge><feMergeNode /><feMergeNode in="SourceGraphic" /></feMerge>
        </filter>
        <filter id="brand-mark-pill-shadow" x="518" y="540" width="168" height="328" color-interpolation-filters="sRGB" filterUnits="userSpaceOnUse">
            <feGaussianBlur in="SourceAlpha" stdDeviation=".5" />
            <feOffset dy="15" />
            <feComponentTransfer><feFuncA type="linear" slope=".36" /></feComponentTransfer>
            <feMerge><feMergeNode /><feMergeNode in="SourceGraphic" /></feMerge>
        </filter>
    </defs>

    <g clip-path="url(#brand-mark-tile-clip)">
        <rect x="240" y="240" width="720" height="720" fill="rgb(var(--color-primary))" />
        <path d="M240 240h449c5 101-5 194-62 281-82 124-224 134-387 104V240Z" fill="url(#brand-mark-shine)" />

        <g filter="url(#brand-mark-card-shadow)">
            <rect x="341" y="364" width="518" height="152" rx="76" fill="#fff" />
            <circle cx="426" cy="440" r="45" fill="#2FD0A0" />
            <path d="m403 441 16 16 31-33" stroke="#fff" stroke-width="15" stroke-linecap="round" stroke-linejoin="round" />
            <rect x="504" y="417" width="270" height="28" rx="14" fill="#C2CEFF" />
            <rect x="504" y="462" width="169" height="28" rx="14" fill="#E0E6FF" />
        </g>

        <g filter="url(#brand-mark-pill-shadow)">
            <rect x="532" y="544" width="136" height="85" rx="42.5" fill="#FA6680" />
            <rect x="532" y="651" width="136" height="84" rx="42" fill="#FFBE22" />
            <rect x="532" y="757" width="136" height="85" rx="42.5" fill="#2FD0A0" />
        </g>
    </g>
</svg>
