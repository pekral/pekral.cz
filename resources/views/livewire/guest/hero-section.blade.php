<section class="relative pt-24 pb-14 md:pt-32 md:pb-20" aria-labelledby="hero-heading">

    <div class="container max-w-5xl mx-auto px-6">
        <div class="animate-fade-in-up grid grid-cols-[1fr_auto] items-center md:grid-cols-[3fr_2fr] md:gap-x-8">
            <p class="hud-label flex flex-wrap items-center gap-x-2 gap-y-1">
                <span class="text-foreground">{{ __('guest.hero.first_name') }}</span>
                <span aria-hidden="true">·</span>
                <span>{{ $role }}</span>
            </p>

            <img src="/assets/hello-computer.webp" alt="" width="800" height="800" fetchpriority="high"
                 class="w-24 sm:w-32 md:col-start-2 md:row-start-1 md:row-span-4 md:w-full">

            <h1 id="hero-heading" class="display intro-heading col-span-full mt-4 md:col-span-1">
                {{ __('guest.hero.headline_lead') }}
                <em class="block">{{ __('guest.hero.headline_accent') }}</em>
            </h1>

            <p class="col-span-full md:col-span-1 mt-7 flow-root text-base md:flex md:items-center md:gap-6 md:text-lg text-muted-foreground leading-relaxed">
                <span class="hero-halo float-left mt-2 mr-6 mb-4 shrink-0 md:m-0">
                    <img src="{{ $profileImage }}" alt="{{ __('guest.hero.img_alt', ['name' => $name]) }}" class="size-20 md:size-28 rounded-full border-2 border-primary object-cover glow-border" width="112" height="112">
                </span>
                {{ $bio }}
            </p>

            <div class="col-span-full md:col-span-1 mt-8 flex flex-wrap items-center gap-3">
                <a href="#contact" class="btn btn-primary">
                    {{ __('guest.hero.cta_contact') }}
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14"></path>
                        <path d="m12 5 7 7-7 7"></path>
                    </svg>
                </a>
                <a href="{{ route('projects') }}" class="btn btn-ghost" wire:navigate>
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
