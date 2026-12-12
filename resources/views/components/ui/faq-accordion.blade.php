@props([
    'items' => [],
])

<div data-reveal {{ $attributes->merge(['class' => 'divide-y divide-slate-200 rounded-2xl border border-slate-200 bg-white']) }}>
    @foreach ($items as $index => $item)
        <details class="group p-5" @if ($index === 0) open @endif>
            <summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-left text-base font-semibold text-secondary hover:text-navy-dark focus:outline-none">
                <span>{{ $item['question'] }}</span>
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-surface text-secondary transition-transform duration-200 group-open:rotate-180" aria-hidden="true">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                </span>
            </summary>
            <div class="mt-3 pr-8 text-base leading-relaxed text-ink">
                {{ $item['answer'] }}
            </div>
        </details>
    @endforeach
</div>
