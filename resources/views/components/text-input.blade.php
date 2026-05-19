@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'form-input-glass disabled:opacity-50']) }}>
