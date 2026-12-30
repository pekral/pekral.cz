@props(['eyebrow' => null, 'back' => null, 'backLabel' => null])

<header {{ $attributes->merge(['class' => 'animate-fade-in-up mb-14']) }}>
    @if($back)
        <a href="{{ $back }}" class="inline-flex items-center gap-2 text-sm text-muted-foreground hover:text-primary transition-colors font-mono mb-8" wire:navigate>
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="m12 19-7-7 7-7"></path>
                <path d="M19 12H5"></path>
            </svg>
            {{ $backLabel }}
        </a>
    @endif

    <div class="grid grid-cols-[minmax(0,1fr)_auto] items-center gap-x-5 md:grid-cols-[minmax(0,1fr)_26%] md:gap-x-10">
        @if($eyebrow)
            <p class="eyebrow">{{ $eyebrow }}</p>
        @endif

        <div class="w-24 md:col-start-2 md:row-start-1 md:row-span-3 md:w-full">
            {{ $artwork }}
        </div>

        <h1 class="display intro-heading [overflow-wrap:anywhere] col-span-full mt-5 md:col-span-1">{{ $slot }}</h1>

        @isset($lead)
            <div class="col-span-full md:col-span-1 mt-6 text-base md:text-lg text-muted-foreground leading-relaxed [overflow-wrap:anywhere] max-w-2xl space-y-4">
                {{ $lead }}
            </div>
        @endisset
    </div>
</header>
