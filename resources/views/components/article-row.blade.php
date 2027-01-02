@props(['article'])

<a href="{{ route(($pagePrefix ?? '') . 'blog.show', $article->slug) }}" {{ $attributes->merge(['class' => 'border-t border-border py-8 group block no-underline']) }} wire:navigate>
    <div class="flex flex-col sm:flex-row sm:items-center gap-6 md:gap-10">
        @if($article->imageVersion !== null)
            <div class="sm:w-1/3 shrink-0 aspect-video rounded-xl overflow-hidden bg-muted border border-border">
                <img
                    src="{{ route('blog.image', ['slug' => $article->slug, 'v' => $article->imageVersion]) }}"
                    alt=""
                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                    loading="lazy"
                    width="320"
                    height="180"
                />
            </div>
        @endif
        <div class="min-w-0 flex-1">
            <p class="hud-label flex flex-wrap items-center gap-x-1.5 gap-y-1">
                <time datetime="{{ $article->date->toIso8601String() }}">{{ $article->date->locale(app()->getLocale())->isoFormat('LL') }}</time>
                <span aria-hidden="true">·</span>
                <span>{{ __('guest.blog.min_read', ['minutes' => $article->readingTimeMinutes]) }}</span>
            </p>
            <h2 class="text-foreground [overflow-wrap:anywhere] group-hover:text-primary transition-colors font-semibold text-xl md:text-2xl mt-2 leading-snug">
                {{ $article->title }}
            </h2>
            @if($article->description)
                <p class="text-muted-foreground mt-3 line-clamp-3 leading-relaxed">
                    {{ $article->description }}
                </p>
            @endif
            <span class="inline-flex items-center gap-2 mt-4 text-sm text-primary font-medium">
                {{ __('guest.blog.read_article') }}
                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="transition-transform group-hover:translate-x-1" aria-hidden="true">
                    <path d="M5 12h14"></path>
                    <path d="m12 5 7 7-7 7"></path>
                </svg>
            </span>
        </div>
    </div>
</a>
