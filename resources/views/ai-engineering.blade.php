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
        <section aria-labelledby="examples-heading">
            <h2 id="examples-heading" class="display-sm">{{ __('guest.services.examples_title') }}</h2>
            <ul class="mt-8 grid gap-8 md:grid-cols-3">
                @foreach(__('guest.services.examples') as $example)
                    <li class="border-t border-border pt-6">
                        <h3 class="text-xl font-semibold">{{ $example['title'] }}</h3>
                        <p class="mt-3 text-muted-foreground leading-relaxed">{{ $example['text'] }}</p>
                    </li>
                @endforeach
            </ul>
        </section>

        <section class="mt-20" aria-labelledby="process-heading">
            <h2 id="process-heading" class="display-sm">{{ __('guest.services.process_title') }}</h2>
            <ol class="mt-8 space-y-10">
                @foreach(__('guest.services.steps') as $step)
                    <li class="grid gap-3 md:grid-cols-2 border-t border-border pt-6">
                        <h3 class="flex gap-3 text-xl font-semibold">
                            <span class="font-mono text-primary" aria-hidden="true">0{{ $loop->iteration }}</span>
                            {{ $step['title'] }}
                        </h3>
                        <p class="text-muted-foreground leading-relaxed">{{ $step['text'] }}</p>
                    </li>
                @endforeach
            </ol>
        </section>

        <article class="mt-20 border-t border-border pt-10">
            <h2 class="display-sm">{{ __('guest.services.experience_title') }}</h2>
            <p class="mt-6 max-w-2xl leading-relaxed">{{ __('guest.services.experience') }}</p>
            <a href="{{ route($pagePrefix . 'blog.show', 'github-readme-generator-evidence-based-readmes') }}"
               class="mt-4 inline-flex min-h-11 items-center text-primary hover:underline" wire:navigate>
                {{ __('guest.services.article') }} <span aria-hidden="true">→</span>
            </a>
        </article>
    </div>
</x-layouts.guest.layout>
