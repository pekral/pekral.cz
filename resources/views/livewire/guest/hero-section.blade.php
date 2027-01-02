<section class="relative pt-24 pb-14 md:pt-32 md:pb-20" aria-labelledby="hero-heading">

    <div class="container max-w-5xl mx-auto px-6">
        <div class="animate-fade-in-up grid grid-cols-1 items-center md:grid-cols-[3fr_2fr] md:gap-x-8">
            <img src="/assets/hello-computer.webp" alt="" width="800" height="800" fetchpriority="high"
                 class="w-24 sm:w-32 md:col-start-2 md:row-start-1 md:row-span-3 md:w-full">

            <h1 id="hero-heading" class="display intro-heading mt-4 md:mt-0">
                {{ __('guest.hero.headline_lead') }}
                <em class="block">{{ __('guest.hero.headline_accent') }}</em>
            </h1>

            <p class="mt-7 text-base md:text-lg text-muted-foreground leading-relaxed">
                {{ __('guest.hero.bio') }}
            </p>

            <div class="mt-8 flex flex-wrap items-center gap-3">
                <a href="{{ route(($pagePrefix ?? '') . 'ai-engineering') }}" class="btn btn-primary" wire:navigate>{{ __('guest.services.link') }}</a>
                <x-obfuscated-email class="btn btn-ghost" :showIcon="true">
                    {{ __('guest.hero.cta_contact') }}
                </x-obfuscated-email>
                <a href="{{ route(($pagePrefix ?? '') . 'projects') }}#agentic-vibes" class="btn btn-ghost" wire:navigate>
                    {{ __('guest.hero.cta_projects') }}
                </a>
            </div>

            <dl class="col-span-full mt-12 grid gap-5 border-t border-border pt-6 sm:grid-cols-3">
                @foreach(['years', 'ecomail', 'community'] as $fact)
                    <div class="stat">
                        <dt class="stat-label order-2"><x-linked-text :text="__('guest.hero.facts.' . $fact . '.label')" :links="$companyLinks" /></dt>
                        <dd class="stat-value">{{ __('guest.hero.facts.' . $fact . '.value') }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </div>
</section>
