<section aria-labelledby="work-heading" class="pt-4">
    <hr class="gradient-band mb-20" aria-hidden="true">

    <x-section-heading :eyebrow="__('guest.work.eyebrow')" id="work-heading">
        {{ __('guest.work.heading') }}
    </x-section-heading>

    <div class="mt-10 grid gap-x-14 gap-y-10 md:grid-cols-2">
        @foreach(['applications', 'security', 'business', 'personal'] as $topic)
            <article class="reveal border-t border-border pt-5">
                <span class="font-mono text-primary" aria-hidden="true">{{ sprintf('%02d', $loop->iteration) }}</span>
                <h3 class="mt-2 mb-3 text-foreground font-semibold text-xl">{{ __('guest.work.' . $topic . '.heading') }}</h3>
                <p class="text-muted-foreground leading-relaxed">{{ __('guest.work.' . $topic . '.text') }}</p>
            </article>
        @endforeach
    </div>

    <p class="mt-8 leading-relaxed">{{ __('guest.agentic_vibes.role') }}</p>
    <a href="{{ config('social.agentic_vibes') }}" class="mt-2 block w-fit font-mono text-sm text-primary hover:underline">
        {{ __('guest.agentic_vibes.github') }} <span aria-hidden="true">↗</span>
    </a>
</section>
