<section aria-labelledby="work-heading" class="pt-4">
    <hr class="gradient-band mb-20" aria-hidden="true">

    <x-section-heading :eyebrow="__('guest.work.eyebrow')" id="work-heading">
        {{ __('guest.work.heading') }}
    </x-section-heading>

    <div class="mt-10 grid gap-5 md:grid-cols-2">
        @foreach(['applications', 'security', 'business', 'personal'] as $topic)
            <article class="project-card project-card-lift reveal flex flex-col gap-4">
                <span class="project-card-icon font-mono" aria-hidden="true">{{ sprintf('%02d', $loop->iteration) }}</span>
                <h3 class="font-mono text-foreground font-semibold text-lg">{{ __('guest.work.' . $topic . '.heading') }}</h3>
                <p class="text-muted-foreground leading-relaxed">{{ __('guest.work.' . $topic . '.text') }}</p>
            </article>
        @endforeach
    </div>

    <p class="mt-8 leading-relaxed">{{ __('guest.agentic_vibes.role') }}</p>
    <a href="{{ config('social.agentic_vibes') }}" class="mt-2 block w-fit font-mono text-sm text-primary hover:underline">
        {{ __('guest.agentic_vibes.github') }} <span aria-hidden="true">↗</span>
    </a>
</section>
