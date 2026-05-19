<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex min-h-11 items-center justify-center rounded-full border border-red-300/30 bg-red-950/35 px-5 py-2.5 text-xs font-black uppercase tracking-[0.12em] text-red-100 shadow-lg shadow-black/20 transition hover:-translate-y-0.5 hover:bg-red-900/45 focus:outline-none focus:ring-2 focus:ring-red-200/30']) }}>
    {{ $slot }}
</button>
