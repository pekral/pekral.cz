<section aria-labelledby="work-heading" class="pt-4">
    <hr class="gradient-band mb-20" aria-hidden="true">

    <x-section-heading :eyebrow="__('guest.work.eyebrow')" id="work-heading">
        {{ __('guest.work.heading') }}
    </x-section-heading>

    <div class="mt-10 grid gap-x-14 gap-y-10 md:grid-cols-2">
        @foreach(['applications', 'security', 'business', 'personal'] as $topic)
            <article class="reveal grid grid-cols-[auto_1fr] items-center gap-x-5 gap-y-3 border-t border-border pt-6">
                <img src="/assets/work-{{ $topic }}.webp" alt="" width="320" height="320" loading="lazy"
                     class="size-20 sm:size-24 lg:size-32 lg:row-span-2">
                <h3 class="text-foreground font-semibold text-xl lg:self-end">{{ __('guest.work.' . $topic . '.heading') }}</h3>
                <p class="col-span-full text-muted-foreground leading-relaxed lg:col-span-1 lg:self-start">{{ __('guest.work.' . $topic . '.text') }}</p>
            </article>
        @endforeach
    </div>
</section>
