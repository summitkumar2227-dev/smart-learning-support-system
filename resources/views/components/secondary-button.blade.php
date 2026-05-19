<button {{ $attributes->merge(['type' => 'button', 'class' => 'btn-ghost px-5 py-2.5 text-xs uppercase tracking-[0.12em] disabled:opacity-40']) }}>
    {{ $slot }}
</button>
