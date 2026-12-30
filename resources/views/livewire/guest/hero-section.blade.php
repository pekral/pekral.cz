<section class="relative pt-36 pb-16 md:pt-44 md:pb-24" aria-labelledby="hero-heading">

    <div class="container max-w-5xl mx-auto px-6">
        <div class="animate-fade-in-up">
            <p class="hud-label flex flex-wrap items-center gap-x-2 gap-y-1">
                <span class="text-foreground">{{ __('guest.hero.first_name') }}</span>
                <span aria-hidden="true">·</span>
                <span>{{ $role }}</span>
            </p>

            <h1 id="hero-heading" class="display mt-4">
                {{ __('guest.hero.headline_lead') }}
                <em>{{ __('guest.hero.headline_accent') }}</em>
            </h1>

            <p class="mt-7 flow-root text-base md:flex md:items-center md:gap-9 md:text-lg text-muted-foreground leading-relaxed">
                <span class="hero-halo float-left mt-2 mr-6 mb-4 shrink-0 md:m-0">
                    <img src="{{ $profileImage }}" alt="{{ __('guest.hero.img_alt', ['name' => $name]) }}" class="size-20 md:size-28 rounded-full border-2 border-primary object-cover glow-border" width="112" height="112">
                </span>
                {{ $bio }}
            </p>

            <div class="mt-8 flex flex-wrap items-center gap-3">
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

            <dl class="mt-12 grid grid-cols-1 sm:grid-cols-3 gap-3">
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
