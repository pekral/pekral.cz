<div>
    <x-page-header :back="route(($pagePrefix ?? '') . 'projects')" :back-label="__('guest.projects.detail.back_to_projects')">
        {{ $repository->name }}
        <x-slot:artwork>
            <img src="/assets/packages.webp" alt="" class="w-full" width="512" height="512">
        </x-slot:artwork>
        <x-slot:lead>
            <p>{{ $repository->localizedSummary() }}</p>
            @if(app()->isLocale('cs') && isset(__('guest.projects.usage')[$repository->name]))
                <p class="mt-3">{{ __('guest.projects.usage')[$repository->name] }}</p>
            @elseif($repository->hasDistinctComposerDescription())
                <p class="mt-3 text-sm text-muted-foreground/80 [overflow-wrap:anywhere]">{{ $repository->composerDescription }}</p>
            @endif

            <div class="text-sm flex flex-wrap items-center gap-2">
                <span class="tag">★ {{ trans_choice('guest.projects.stars_count', $repository->stars, ['count' => $repository->stars]) }}</span>
                <span class="tag">{{ $repository->language }}</span>
                @if($repository->phpVersion !== '')
                    <span class="tag">php ≥ {{ $repository->phpVersion }}</span>
                @endif
                @foreach($repository->topics as $topic)
                    <span class="tag max-w-full whitespace-normal [overflow-wrap:anywhere]">#{{ $topic }}</span>
                @endforeach
            </div>

            <div class="text-sm flex flex-wrap gap-3">
                <a href="{{ $repository->url }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary">
                    {{ __('guest.projects.detail.on_github') }}
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
                        <polyline points="15 3 21 3 21 9"></polyline>
                        <line x1="10" x2="21" y1="14" y2="3"></line>
                    </svg>
                </a>
                <a href="{{ $repository->url }}/issues" target="_blank" rel="noopener noreferrer" class="btn btn-ghost">
                    {{ __('guest.projects.detail.issues') }}
                </a>
            </div>
        </x-slot:lead>
    </x-page-header>

    <div class="mb-14 border-y border-border py-6">
        @if($repository->composerName !== '')
            <code class="text-primary [overflow-wrap:anywhere]">composer require {{ $repository->composerName }}</code>
            <p class="mt-2 text-sm text-muted-foreground">{{ __('guest.projects.detail.install_hint') }}</p>
        @else
            <code class="text-primary [overflow-wrap:anywhere]">git clone {{ $repository->url }}.git</code>
            <p class="mt-2 text-sm text-muted-foreground">{{ __('guest.projects.detail.clone_hint') }}</p>
        @endif
    </div>

    <section aria-labelledby="readme-heading" class="reveal">
        <div class="flex flex-wrap items-center gap-3 mb-6">
            <h2 id="readme-heading" class="display-sm">README.md</h2>
        </div>

        @if($readmeHtml !== null)
            <details @if(app()->isLocale('en')) open @endif>
                <summary class="cursor-pointer text-primary mb-6">{{ __('guest.projects.detail.readme_source') }}</summary>
                <article lang="en" class="[overflow-wrap:anywhere]">
                    <div class="blog-content readme-content max-w-none">
                        {!! $readmeHtml !!}
                    </div>
                </article>
            </details>
        @else
            <p class="text-muted-foreground">
                {{ __('guest.projects.detail.readme_missing') }}
                <a href="{{ $repository->url }}" target="_blank" rel="noopener noreferrer" class="text-primary hover:underline font-mono">GitHub</a>
            </p>
        @endif
    </section>
    <a href="{{ route(($pagePrefix ?? '') . 'ai-engineering') }}" class="mt-8 inline-flex min-h-11 items-center text-primary hover:underline" wire:navigate>{{ __('guest.services.link') }} →</a>
</div>
