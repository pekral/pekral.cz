<div>
    <x-page-header :back="route('home')" :back-label="__('guest.common.back_to_home')">
        {{ __('guest.skills.hero_title') }}
        <x-slot:artwork>
            <img src="/assets/toolbox.webp" alt="" class="w-full" width="512" height="512">
        </x-slot:artwork>
        <x-slot:lead>
            <p>{{ __('guest.skills.hero_description') }}</p>
        </x-slot:lead>
    </x-page-header>

    @php($skills = $this->getSkillsByCategory())

    <div class="space-y-20 md:space-y-28">
        <div class="grid items-center gap-8 md:grid-cols-[1fr_30%] md:gap-16">
            <div class="space-y-9">
                @foreach(['languages', 'frameworks'] as $category)
                    <section aria-labelledby="skills-{{ $category }}">
                        <h2 id="skills-{{ $category }}" class="mb-3 text-sm font-medium text-muted-foreground">{{ __('guest.skills.' . $category) }}</h2>
                        <ul class="flex flex-wrap items-baseline gap-x-5 gap-y-2 text-2xl font-semibold tracking-tight sm:text-4xl" role="list">
                            @foreach($skills[$category] as $skill)
                                <li class="first:font-serif first:text-5xl first:italic first:font-normal first:text-primary sm:first:text-6xl">{{ $skill['name'] }}</li>
                            @endforeach
                        </ul>
                    </section>
                @endforeach
            </div>
            <img src="/assets/work-applications.webp" width="320" height="320" alt="" class="hidden md:block w-full">
        </div>

        <section aria-labelledby="skills-tools" class="grid items-start gap-8 md:grid-cols-[30%_1fr] md:gap-14">
            <div>
                <h2 id="skills-tools" class="display-sm">{{ __('guest.skills.tools') }}</h2>
                <p class="mt-4 leading-relaxed text-muted-foreground">{{ __('guest.skills.tools_intro') }}</p>
            </div>
            <div class="divide-y divide-border border-y border-border">
                @foreach(collect($skills['tools'])->groupBy('group') as $group => $tools)
                    <details class="group">
                        <summary class="cursor-pointer list-none py-5 [&::-webkit-details-marker]:hidden">
                            <span class="flex items-center justify-between gap-3 text-xl font-semibold">
                                {{ __('guest.skills.tasks.' . $group . '.title') }}
                                <span aria-hidden="true" class="text-2xl text-primary group-open:rotate-45 motion-safe:transition-transform">+</span>
                            </span>
                            <span class="mt-2 block text-sm leading-6 text-muted-foreground">{{ $tools->pluck('name')->implode(' · ') }}</span>
                        </summary>
                        <p class="pb-6 leading-relaxed">{{ __('guest.skills.tasks.' . $group . '.example') }}</p>
                    </details>
                @endforeach
            </div>
        </section>

        <section aria-labelledby="skills-ai" class="grid items-center gap-6 md:grid-cols-[35%_1fr] md:gap-16">
            <img src="/assets/work-business.webp" alt="" loading="lazy" width="320" height="320" class="w-36 md:w-full">
            <div>
                <h2 id="skills-ai" class="display-sm">{{ __('guest.skills.ai') }}</h2>
                <p class="mt-5 text-lg leading-relaxed">{{ __('guest.skills.ai_example') }}</p>
                <ul role="list" class="mt-6 flex flex-wrap gap-x-5 gap-y-2 text-muted-foreground">
                    @foreach($skills['ai'] as $skill)
                        <li @class(['text-primary font-medium' => isset($skill['product'])])>{{ $skill['name'] }}</li>
                    @endforeach
                </ul>
                <a href="{{ route('projects') }}#agentic-vibes" class="mt-6 inline-flex min-h-11 items-center gap-2 font-medium hover:text-primary" wire:navigate>
                    {{ __('guest.agentic_vibes.tools') }} <span aria-hidden="true" class="text-primary">→</span>
                </a>
            </div>
        </section>

        <section aria-labelledby="skills-practices" class="mx-auto max-w-3xl text-center">
            <h2 id="skills-practices" class="text-sm font-medium text-muted-foreground">{{ __('guest.skills.practices') }}</h2>
            <p class="mt-4 text-balance font-serif text-4xl italic leading-tight sm:text-5xl">{{ __('guest.skills.principle') }}</p>
            <ul class="mt-7 flex flex-wrap justify-center gap-x-6 gap-y-2 font-mono text-sm text-primary" role="list">
                @foreach($skills['practices'] as $skill)
                    <li>{{ $skill['name'] }}</li>
                @endforeach
            </ul>
        </section>
    </div>
</div>
