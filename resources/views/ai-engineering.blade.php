<x-layouts.guest.layout>
    <div class="container max-w-5xl mx-auto px-6 pt-36 pb-24">
        <x-page-header :back="route($pagePrefix . 'home')" :back-label="__('guest.common.back_to_home')">
            {{ __('guest.services.title') }}
            <x-slot:artwork>
                <img src="/assets/toolbox.webp" alt="" width="512" height="512" class="w-full">
            </x-slot:artwork>
            <x-slot:lead>
                <p>{{ __('guest.services.intro') }}</p>
            </x-slot:lead>
        </x-page-header>

        <hr class="gradient-band mb-14" aria-hidden="true">
        <ol class="space-y-10">
            @foreach(__('guest.services.steps') as $step)
                <li class="grid gap-3 md:grid-cols-2 border-t border-border pt-6">
                    <h2 class="text-xl font-semibold"><span class="font-mono text-primary">0{{ $loop->iteration }}</span> {{ $step['title'] }}</h2>
                    <p class="text-muted-foreground leading-relaxed">{{ $step['text'] }}</p>
                </li>
            @endforeach
        </ol>

        <section class="mt-12 border-t border-border pt-6 space-y-6">
            <h2 class="display-sm">{{ __('guest.services.start') }}</h2>
            <p class="max-w-2xl leading-relaxed">{{ __('guest.services.brief') }}</p>
            <a href="#contact" class="btn btn-primary">{{ __('guest.services.cta') }}</a>
        </section>
    </div>
</x-layouts.guest.layout>
