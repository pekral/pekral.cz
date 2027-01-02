<div>
    <x-page-header :back="route(($pagePrefix ?? '') . 'home')" :back-label="__('guest.blog.back_to_home')">
        {{ __('guest.blog.title') }}
        <x-slot:artwork>
            <img src="/assets/notebook.webp" alt="" class="w-full" width="512" height="512">
        </x-slot:artwork>
        <x-slot:lead>
            <p>{{ __('guest.blog.subtitle') }}</p>
            <p>
                <a href="{{ route(($pagePrefix ?? '') . 'feed') }}" class="inline-flex items-center gap-2 text-sm text-primary hover:underline font-mono">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 11a9 9 0 0 1 9 9"></path>
                        <path d="M4 4a16 16 0 0 1 16 16"></path>
                        <circle cx="5" cy="19" r="1"></circle>
                    </svg>
                    {{ __('guest.blog.feed') }}
                </a>
            </p>
        </x-slot:lead>
    </x-page-header>

    @if($articles->isEmpty())
        <p class="text-muted-foreground">{{ __('guest.blog.no_articles') }}</p>
    @else
        <ul class="space-y-4" role="list">
            @foreach($articles as $article)
                <li class="reveal">
                    <x-article-row :article="$article" />
                </li>
            @endforeach
        </ul>

        @if($articles->hasPages())
            <div class="mt-10">
                {{ $articles->links() }}
            </div>
        @endif
    @endif
    <a href="{{ route(($pagePrefix ?? '') . 'ai-engineering') }}" class="mt-8 inline-flex min-h-11 items-center text-primary hover:underline" wire:navigate>{{ __('guest.services.link') }} →</a>
</div>
