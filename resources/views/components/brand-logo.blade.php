@props(['compact' => false])

<span {{ $attributes->merge(['class' => 'brand-logo '.($compact ? 'brand-logo-compact' : '')]) }}>
    <span class="brand-logo-mark" aria-hidden="true">
        <svg class="brand-logo-svg" viewBox="0 0 96 96" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path class="book-page book-page-left" d="M18 68 37 18l25 5-18 50c-9-4-18-5-26-5Z"/>
            <path class="book-page book-page-right" d="M43 73 62 14c17 4 29 12 36 26-10-7-21-10-34-9L51 67c15 7 27 17 36 31-13-13-28-21-44-25Z"/>
            <path class="book-line" d="M12 76c25-4 50 3 75 22"/>
            <path class="book-line" d="M18 83c22-3 43 2 63 15"/>
            <path class="book-line" d="M26 90c16-2 32 1 47 8"/>
        </svg>
    </span>
    @unless($compact)
        <span class="brand-logo-copy">
            <span>Smart School</span>
            <small>Learning Support</small>
        </span>
    @endunless
</span>
