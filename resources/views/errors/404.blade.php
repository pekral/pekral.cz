<x-layouts.guest.layout>
    <div class="container max-w-5xl mx-auto px-6 pt-36 pb-24">
        <x-page-header>
            <em>404</em> {{ __('errors.404.heading') }}
            <x-slot:artwork>
                <img src="/assets/paper-plane.webp" alt="" class="w-full" width="480" height="320">
            </x-slot:artwork>
            <x-slot:lead>
                <p>{{ __('errors.404.message') }}</p>
                <nav class="mt-8 flex flex-wrap gap-3" aria-label="{{ __('errors.404.nav_label') }}">
                    <a href="{{ route(($pagePrefix ?? '') . 'home') }}" class="btn btn-primary">{{ __('errors.404.home') }}</a>
                    <a href="{{ route(($pagePrefix ?? '') . 'blog.index') }}" class="btn btn-ghost">{{ __('errors.404.blog') }}</a>
                    <a href="{{ route(($pagePrefix ?? '') . 'projects') }}" class="btn btn-ghost">{{ __('errors.404.projects') }}</a>
                </nav>
            </x-slot:lead>
        </x-page-header>
    </div>
</x-layouts.guest.layout>
