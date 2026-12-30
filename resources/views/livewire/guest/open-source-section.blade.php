<section id="open-source" aria-labelledby="open-source-heading">
    <div class="flex flex-col gap-5 md:flex-row md:items-center md:justify-between">
        <img src="/assets/packages.webp" alt="" width="512" height="512" loading="lazy"
             class="size-28 md:order-last md:size-44">
        <div>
            <x-section-heading :eyebrow="__('guest.projects.loaded_from_github')" id="open-source-heading">
                {{ __('guest.projects.open_source_php_projects') }}
            </x-section-heading>

            @if($repositoryCount > 0)
                <p class="mt-4 flex flex-wrap gap-x-4 text-sm text-muted-foreground">
                    <span>{{ trans_choice('guest.projects.repositories_count', $repositoryCount, ['count' => $repositoryCount]) }}</span>
                    <span>★ {{ trans_choice('guest.projects.stars_count', $starCount, ['count' => $starCount]) }}</span>
                </p>
            @endif
        </div>
    </div>

    @if($repositories->isEmpty())
        <p class="mt-8 text-muted-foreground">
            {{ __('guest.projects.empty') }}
            <a href="{{ config('social.github') }}" target="_blank" rel="noopener noreferrer" class="text-primary hover:underline font-mono">github.com/pekral</a>
        </p>
    @else
        <ul class="mt-8 grid gap-x-14 md:grid-cols-2" role="list">
            @foreach($repositories as $repository)
                <li class="reveal">
                    <x-repo-card :repository="$repository" :compact="true" class="h-full" />
                </li>
            @endforeach
        </ul>
    @endif

    <div class="mt-5 flex flex-wrap gap-x-6 text-sm font-medium">
        <a href="{{ route('projects') }}" class="inline-flex min-h-11 items-center gap-2 text-primary hover:underline" wire:navigate>
            {{ __('guest.projects.view_all_open_source') }} <span aria-hidden="true">→</span>
        </a>
        <a href="{{ config('social.github') }}?tab=repositories" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-11 items-center gap-2 hover:text-primary">
            {{ __('guest.projects.view_all_repositories') }} <span aria-hidden="true">↗</span>
        </a>
    </div>

    <div class="mt-6 border-t border-border pt-6">
        <p class="text-muted-foreground leading-relaxed">{{ __('guest.agentic_vibes.role') }}</p>
        <a href="{{ config('social.agentic_vibes') }}" class="inline-flex min-h-11 items-center gap-2 text-sm font-medium text-primary hover:underline">
            {{ __('guest.agentic_vibes.github') }} <span aria-hidden="true">↗</span>
        </a>
    </div>
</section>
