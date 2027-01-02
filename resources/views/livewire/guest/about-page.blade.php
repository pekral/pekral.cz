<div>
    <x-page-header :back="route(($pagePrefix ?? '') . 'home')" :back-label="__('guest.common.back_to_home')">
        {{ __('guest.about.hero_title') }}
        <x-slot:artwork>
            <span class="hero-halo block">
                <img src="/assets/profile-photo.jpg" alt="{{ __('guest.hero.name') }}" class="w-full aspect-square rounded-full border-2 border-primary object-cover" width="460" height="460">
            </span>
        </x-slot:artwork>
        <x-slot:lead>
            <p>{!! __('guest.about.paragraph_1') !!}</p>
            <p>{!! __('guest.about.paragraph_2') !!}</p>
            <p>
                {{ __('guest.agentic_vibes.role') }}
                <a href="{{ route(($pagePrefix ?? '') . 'projects') }}#agentic-vibes" class="mt-2 block w-fit text-primary hover:underline">{{ __('guest.agentic_vibes.tools') }} →</a>
            </p>
        </x-slot:lead>
    </x-page-header>

    <section class="mb-20" aria-labelledby="experience-heading">
        <hr class="gradient-band mb-14" aria-hidden="true">
        <h2 id="experience-heading" class="display-sm mb-10 reveal">
            {{ __('guest.about.experience_heading') }}
        </h2>

        <ol class="career-fan" style="--positions: {{ count($experiences) }}" role="list" aria-labelledby="experience-heading">
            @foreach($experiences as $exp)
                @php
                    $start = explode(' – ', $exp['period'])[0];
                    $position = $loop->index - ($loop->count - 1) / 2;
                @endphp
                <li class="career-item" style="--position: {{ $position }}">
                    <label class="career-card">
                        <input type="radio" name="experience" class="sr-only" @checked($loop->first)
                               aria-controls="experience-{{ $loop->index }}" value="{{ $loop->index }}">
                        <span class="sr-only">{{ $exp['company'] }} · {{ $start }}</span>
                        <span aria-hidden="true">{{ mb_substr($start, 0, 3) }}</span>
                        <strong aria-hidden="true">{{ mb_substr($start, -4) }}</strong>
                    </label>
                    <article id="experience-{{ $loop->index }}" class="min-w-0 [overflow-wrap:anywhere]">
                        <p class="text-sm text-muted-foreground mb-2 flex flex-wrap items-center gap-x-2 gap-y-1">
                            <span>{{ $exp['period'] }}</span>
                            @if($exp['location'] !== '')
                                <span aria-hidden="true">·</span>
                                <span>{{ $exp['location'] }}</span>
                            @endif
                        </p>
                        <h3 class="text-foreground font-semibold text-xl md:text-2xl leading-snug">{{ $exp['role'] }}</h3>
                        <p class="text-primary font-medium mt-1">
                            @if($exp['website'] !== '')
                                <a href="{{ $exp['website'] }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 hover:underline">
                                    {{ $exp['company'] }}
                                    <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
                                        <polyline points="15 3 21 3 21 9"></polyline>
                                        <line x1="10" x2="21" y1="14" y2="3"></line>
                                    </svg>
                                </a>
                            @else
                                {{ $exp['company'] }}
                            @endif
                        </p>
                        <p class="leading-relaxed mt-4"><x-linked-text :text="$exp['description']" :links="$companyLinks" /></p>
                        <p class="text-sm text-muted-foreground leading-relaxed mt-2"><x-linked-text :text="$exp['about']" :links="$companyLinks" /></p>
                    </article>
                </li>
            @endforeach
        </ol>
    </section>

    <section class="mb-20" aria-labelledby="focus-heading">
        <h2 id="focus-heading" class="display-sm mb-8 reveal">
            {{ __('guest.about.focus_heading') }}
        </h2>

        <ul class="grid gap-x-14 gap-y-8 sm:grid-cols-2" role="list">
            @foreach($focus as $item)
                <li class="border-t border-border pt-6 flex items-start gap-3 reveal">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-primary shrink-0 mt-0.5" aria-hidden="true">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                        <polyline points="22 4 12 14.01 9 11.01"></polyline>
                    </svg>
                    <p class="text-muted-foreground text-sm leading-relaxed">{{ $item }}</p>
                </li>
            @endforeach
        </ul>
    </section>
    <a href="{{ route(($pagePrefix ?? '') . 'ai-engineering') }}" class="mt-8 inline-flex min-h-11 items-center text-primary hover:underline" wire:navigate>{{ __('guest.services.link') }} →</a>
</div>
