<article>
    <x-page-header :back="route(($pagePrefix ?? '') . 'home')" :back-label="__('guest.common.back_to_home')">
        {{ __('guest.skills.hero_title') }}
        <x-slot:artwork>
            <img src="/assets/toolbox.webp" alt="" class="ml-auto w-full max-w-40" width="512" height="512">
        </x-slot:artwork>
    </x-page-header>

    <div class="space-y-6 text-base leading-8 md:text-lg md:leading-8">
        <p class="text-muted-foreground">{{ __('guest.skills.hero_description') }}</p>
        <p>{{ __('guest.skills.story.start') }}</p>
        <p>{{ __('guest.skills.story.reproduce') }}</p>

        <figure class="py-5">
            <div class="grid grid-cols-[1fr_28%_1fr] items-center gap-y-3" aria-hidden="true">
                <div class="flex justify-center -space-x-4">
                    @foreach(['-rotate-12', 'rotate-6'] as $tilt)
                        <svg viewBox="0 0 64 80" class="w-10 sm:w-16 {{ $tilt }}" fill="none">
                            <path d="M5 4 58 2 60 76 51 71 42 77 33 72 24 78 15 73 4 77Z" fill="#f3e6c6" stroke="var(--color-background)" stroke-width="2"/>
                            <path d="M15 18h18M15 43h34M15 51h25M15 62h33" stroke="#154347" stroke-width="3"/>
                            <path d="M15 30h32" stroke="var(--color-primary)" stroke-width="7"/>
                        </svg>
                    @endforeach
                </div>
                <svg viewBox="0 0 160 80" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" class="w-full text-primary">
                    <path d="M4 10C76 10 40 40 94 40M4 70C76 70 40 40 94 40" stroke-dasharray="4 7"/>
                    <path d="M94 40H152M138 28 152 40 138 52"/>
                </svg>
                <svg viewBox="0 0 90 90" class="mx-auto w-16 sm:w-24 -rotate-6" fill="none">
                    <path d="M5 23 48 6 85 25 84 70 43 86 5 64Z" fill="#ee7b36"/>
                    <path d="M5 23 43 42 85 25 48 6Z" fill="#f3e6c6"/>
                    <path d="M43 42 85 25 84 70 43 86Z" fill="#176366"/>
                    <path d="M27 15 65 34V51" stroke="#0a3436" stroke-width="10"/>
                    <path d="M13 46 21 56 34 44" stroke="#162d31" stroke-width="5"/>
                </svg>
            </div>
            <div class="mt-3 flex justify-between text-center text-sm font-medium sm:text-base">
                <span class="w-[36%]">{{ __('guest.skills.story.retry') }}</span>
                <span class="w-[36%]">{{ __('guest.skills.story.result') }}</span>
            </div>
            <figcaption class="mt-5 text-sm leading-relaxed text-muted-foreground">{{ __('guest.skills.story.caption') }}</figcaption>
        </figure>

        <p>{{ __('guest.skills.story.fix') }}</p>
        <h2 class="display-sm pt-6">{{ __('guest.skills.story.question') }}</h2>
        <p>{{ __('guest.skills.story.ai') }}</p>
        <p>{{ __('guest.skills.story.check') }}</p>
        <a href="{{ route(($pagePrefix ?? '') . 'projects') }}#agentic-vibes" class="inline-block py-2 font-medium text-primary hover:underline" wire:navigate>
            {{ __('guest.skills.story.tools') }} <span aria-hidden="true">→</span>
        </a>

        <x-case-study-links />

        <section aria-labelledby="work-process" class="space-y-6 pt-10">
            <h2 id="work-process" class="display-sm">{{ __('guest.skills.process.title') }}</h2>
            <p>{{ __('guest.skills.process.intro') }}</p>
            <ul class="career-timeline py-3" role="list">
                @foreach(__('guest.skills.process.steps') as $step)
                    <li class="career-item">
                        @include('partials.guest.timeline-route')
                        <img src="/assets/process-{{ $loop->iteration }}.webp" alt="" width="320" height="320"
                             loading="lazy" decoding="async" class="w-24 md:w-full">
                        <div class="min-w-0 wrap-anywhere">
                            <h3 class="display-sm text-balance">{{ $step['title'] }}</h3>
                            <p class="text-muted-foreground text-base md:text-lg leading-relaxed mt-5">{{ $step['text'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ul>
        </section>
    </div>
    <a href="{{ route(($pagePrefix ?? '') . 'ai-engineering') }}" class="mt-8 inline-flex min-h-11 items-center text-primary hover:underline" wire:navigate>{{ __('guest.services.link') }} →</a>
</article>
