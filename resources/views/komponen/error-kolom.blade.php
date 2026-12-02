@props([
    'kolom',
])

@error($kolom)
    <p class="mt-1.5 font-mono text-[11px] text-[var(--color-status-error)]" role="alert">
        {{ $message }}
    </p>
@enderror
