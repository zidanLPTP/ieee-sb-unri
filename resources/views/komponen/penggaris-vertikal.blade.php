<aside
    aria-hidden="true"
    class="pointer-events-none fixed inset-y-0 left-0 z-30 hidden w-12 border-r border-[var(--color-hairline-light)] bg-[var(--color-paper)]/85 backdrop-blur-[2px] lg:block"
>
    <div class="relative flex h-full w-full flex-col justify-between py-20">
        @for ($i = 0; $i < 48; $i++)
            @php
                $isMajor = $i % 5 === 0;
                $koordinat = str_pad((string) ($i * 2), 2, '0', STR_PAD_LEFT);
            @endphp
            <div class="relative flex h-4 w-full items-center justify-end">
                @if ($isMajor)
                    <span class="mr-3.5 font-mono text-[9px] tracking-widest text-[var(--color-ink-muted)]/60 select-none">
                        {{ $koordinat }}
                    </span>
                    <span class="h-px w-3 bg-[var(--color-deep-navy)]/30"></span>
                @else
                    <span class="h-px w-1.5 bg-[var(--color-deep-navy)]/15"></span>
                @endif
            </div>
        @endfor
    </div>
</aside>

{{-- Garis tepi tipis 1px pada layar kecil agar ruang baca tetap lega --}}
<div
    aria-hidden="true"
    class="pointer-events-none fixed inset-y-0 left-0 z-30 w-px bg-[var(--color-hairline-light)] lg:hidden"
></div>
