<x-layouts.guest.layout>
    <div class="container max-w-5xl mx-auto px-6 pt-36 pb-24">
        <x-page-header :back="route(($pagePrefix ?? '') . 'home')" :back-label="__('guest.gdpr.back_to_homepage')">
            {{ __('guest.gdpr.title') }}
            <x-slot:artwork>
                <img src="/assets/work-security.webp" alt="" class="w-full" width="320" height="320">
            </x-slot:artwork>
            <x-slot:lead>
                <p>{{ __('privacy.updated', ['date' => now()->locale(app()->getLocale())->isoFormat('LL')]) }}</p>
            </x-slot:lead>
        </x-page-header>

        <div class="max-w-3xl space-y-10 [overflow-wrap:anywhere]">
            <section class="border-t border-border pt-6">
                <h2 class="text-xl md:text-2xl font-semibold text-foreground mb-4">
                    {{ __('privacy.controller') }}
                </h2>
                <p class="text-muted-foreground leading-relaxed mb-3">
                    {{ __('privacy.controller_intro') }}
                </p>
                <div class="bg-secondary/50 rounded-lg p-4 border border-border text-sm">
                    <p class="text-foreground font-semibold">Petr Král</p>
                    <p class="text-muted-foreground"><span class="text-primary">{{ __('privacy.id') }}</span> 19326343</p>
                    <p class="text-muted-foreground"><span class="text-primary">{{ __('privacy.address') }}</span> {{ __('privacy.location') }}</p>
                    <p class="text-muted-foreground">{{ __('privacy.registration') }}</p>
                    <p class="text-muted-foreground">{{ __('privacy.vat') }}</p>
                    <p id="contact-email" class="scroll-mt-28 text-muted-foreground mt-2">
                        <span class="text-primary">{{ __('privacy.email') }}</span> <x-obfuscated-email class="text-primary hover:underline" />
                    </p>
                    <p class="text-muted-foreground">
                        <span class="text-primary">{{ __('privacy.phone') }}</span> <a href="tel:+420733382412" class="text-primary hover:underline">+420 733 382 412</a>
                    </p>
                </div>
            </section>

            <section class="border-t border-border pt-6">
                <h2 class="text-xl md:text-2xl font-semibold text-foreground mb-4">
                    {{ __('privacy.data') }}
                </h2>
                <p class="text-muted-foreground leading-relaxed mb-3">
                    {{ __('privacy.data_intro') }}
                </p>
                <ul class="text-sm text-muted-foreground space-y-2">
                    <li class="flex items-start gap-2">
                        <span class="text-primary mt-0.5">→</span>
                        <span><strong class="text-foreground">{{ __('privacy.contact_data') }}</strong> {{ __('privacy.contact_examples') }}</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-primary mt-0.5">→</span>
                        <span><strong class="text-foreground">{{ __('privacy.technical_data') }}</strong> {{ __('privacy.technical_examples') }}</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-primary mt-0.5">→</span>
                        <span><strong class="text-foreground">{{ __('privacy.traffic') }}</strong> {{ __('privacy.traffic_examples') }}</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-primary mt-0.5">→</span>
                        <span><strong class="text-foreground">{{ __('privacy.cookies') }}</strong> {{ __('privacy.cookie_types') }}</span>
                    </li>
                </ul>
            </section>

            <section class="border-t border-border pt-6">
                <h2 class="text-xl md:text-2xl font-semibold text-foreground mb-4">
                    {{ __('privacy.purposes') }}
                </h2>
                <p class="text-muted-foreground leading-relaxed mb-3">
                    {{ __('privacy.purposes_intro') }}
                </p>
                <ul class="text-sm text-muted-foreground space-y-2">
                    <li class="flex items-start gap-2">
                        <span class="text-primary mt-0.5">→</span>
                        <span>{{ __('privacy.services') }}</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-primary mt-0.5">→</span>
                        <span>{{ __('privacy.analysis') }}</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-primary mt-0.5">→</span>
                        <span>{{ __('privacy.quality') }}</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-primary mt-0.5">→</span>
                        <span>{{ __('privacy.operation') }}</span>
                    </li>
                </ul>
            </section>

            <section class="border-t border-border pt-6">
                <h2 class="text-xl md:text-2xl font-semibold text-foreground mb-4">
                    {{ __('privacy.basis') }}
                </h2>
                <p class="text-muted-foreground leading-relaxed mb-3">
                    {{ __('privacy.basis_intro') }}
                </p>
                <ul class="text-sm text-muted-foreground space-y-2">
                    <li class="flex items-start gap-2">
                        <span class="text-primary mt-0.5">→</span>
                        <span><strong class="text-foreground">{{ __('privacy.consent') }}</strong> {{ __('privacy.consent_use') }}</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-primary mt-0.5">→</span>
                        <span><strong class="text-foreground">{{ __('privacy.interest') }}</strong> {{ __('privacy.interest_use') }}</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-primary mt-0.5">→</span>
                        <span><strong class="text-foreground">{{ __('privacy.contract') }}</strong> {{ __('privacy.contract_use') }}</span>
                    </li>
                </ul>
            </section>

            <section class="border-t border-border pt-6">
                <h2 class="text-xl md:text-2xl font-semibold text-foreground mb-4">
                    {{ __('privacy.analytics') }}
                </h2>
                <p class="text-muted-foreground leading-relaxed mb-3">
                    {{ __('privacy.analytics_intro') }}
                </p>
                <p class="text-muted-foreground leading-relaxed mb-3">
                    {{ __('privacy.transfer') }}
                </p>
                <p class="text-muted-foreground leading-relaxed mb-3">
                    {{ __('privacy.preferences') }}
                </p>
                <p class="text-muted-foreground leading-relaxed">
                    {{ __('privacy.more') }}
                    <a href="https://policies.google.com/privacy" target="_blank" rel="noopener noreferrer" class="text-primary hover:underline font-mono text-xs ml-1">
                        policies.google.com/privacy
                        <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="inline ml-0.5">
                            <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
                            <polyline points="15 3 21 3 21 9"></polyline>
                            <line x1="10" x2="21" y1="14" y2="3"></line>
                        </svg>
                    </a>
                </p>
            </section>

            <section class="border-t border-border pt-6">
                <h2 class="text-xl md:text-2xl font-semibold text-foreground mb-4">
                    {{ __('privacy.retention') }}
                </h2>
                <p class="text-muted-foreground leading-relaxed mb-3">
                    {{ __('privacy.retention_intro') }}
                </p>
                <ul class="text-sm text-muted-foreground space-y-2">
                    <li class="flex items-start gap-2">
                        <span class="text-primary mt-0.5">→</span>
                        <span><strong class="text-foreground">{{ __('privacy.contact_data') }}</strong> {{ __('privacy.contact_duration') }}</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-primary mt-0.5">→</span>
                        <span><strong class="text-foreground">{{ __('privacy.analytics_data') }}</strong> {{ __('privacy.analytics_duration') }}</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-primary mt-0.5">→</span>
                        <span><strong class="text-foreground">{{ __('privacy.technical_cookies') }}</strong> {{ __('privacy.cookie_duration') }}</span>
                    </li>
                </ul>
            </section>

            <section class="border-t border-border pt-6">
                <h2 class="text-xl md:text-2xl font-semibold text-foreground mb-4">
                    {{ __('privacy.rights') }}
                </h2>
                <p class="text-muted-foreground leading-relaxed mb-3">
                    {{ __('privacy.rights_intro') }}
                </p>
                <ul class="text-sm text-muted-foreground space-y-2">
                    <li class="flex items-start gap-2">
                        <span class="text-primary mt-0.5">→</span>
                        <span><strong class="text-foreground">{{ __('privacy.information') }}</strong> {{ __('privacy.information_scope') }}</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-primary mt-0.5">→</span>
                        <span><strong class="text-foreground">{{ __('privacy.access') }}</strong> {{ __('privacy.access_scope') }}</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-primary mt-0.5">→</span>
                        <span><strong class="text-foreground">{{ __('privacy.rectification') }}</strong> {{ __('privacy.rectification_scope') }}</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-primary mt-0.5">→</span>
                        <span><strong class="text-foreground">{{ __('privacy.erasure') }}</strong> {{ __('privacy.personal_scope') }}</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-primary mt-0.5">→</span>
                        <span><strong class="text-foreground">{{ __('privacy.restriction') }}</strong> {{ __('privacy.processing_scope') }}</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-primary mt-0.5">→</span>
                        <span><strong class="text-foreground">{{ __('privacy.portability') }}</strong> {{ __('privacy.personal_scope') }}</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-primary mt-0.5">→</span>
                        <span><strong class="text-foreground">{{ __('privacy.objection') }}</strong> {{ __('privacy.objection_scope') }}</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-primary mt-0.5">→</span>
                        <span><strong class="text-foreground">{{ __('privacy.withdrawal') }}</strong> {{ __('privacy.withdrawal_scope') }}</span>
                    </li>
                </ul>
            </section>

            <section class="border-t border-border pt-6">
                <h2 class="text-xl md:text-2xl font-semibold text-foreground mb-4">
                    {{ __('privacy.contact') }}
                </h2>
                <p class="text-muted-foreground leading-relaxed mb-3">
                    {{ __('privacy.contact_intro') }}
                </p>
                <div class="bg-secondary/50 rounded-lg p-4 border border-border text-sm">
                    <p class="text-muted-foreground">
                        <span class="text-primary">{{ __('privacy.email') }}</span> <x-obfuscated-email class="text-primary hover:underline" />
                    </p>
                    <p class="text-muted-foreground">
                        <span class="text-primary">{{ __('privacy.phone') }}</span> <a href="tel:+420733382412" class="text-primary hover:underline">+420 733 382 412</a>
                    </p>
                </div>
            </section>

            <section class="border-t border-border pt-6">
                <h2 class="text-xl md:text-2xl font-semibold text-foreground mb-4">
                    {{ __('privacy.changes') }}
                </h2>
                <p class="text-muted-foreground leading-relaxed">
                    {{ __('privacy.changes_intro') }}
                </p>
            </section>
        </div>
    </div>
</x-layouts.guest.layout>
