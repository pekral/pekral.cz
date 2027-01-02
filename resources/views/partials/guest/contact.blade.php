@php($isServicePage = request()->routeIs('ai-engineering', 'cs.ai-engineering'))
<section id="contact" aria-labelledby="contact-heading" class="reveal">
    <div class="text-center">
        <img src="/assets/paper-plane.webp" alt="" width="480" height="320" loading="lazy" class="mx-auto mb-6 w-36 md:w-48">

        <h2 id="contact-heading" class="display-sm">
            {{ __($isServicePage ? 'guest.services.contact_heading' : 'guest.contact.heading') }}
        </h2>
        <p class="text-muted-foreground text-base md:text-lg leading-relaxed mt-5 mb-4">
            {{ __($isServicePage ? 'guest.services.contact_text' : 'guest.contact.text') }}
        </p>

        <div class="flex flex-wrap items-center justify-center gap-x-5 sm:gap-x-8 text-sm font-medium">
            <x-obfuscated-email
                class="inline-flex min-h-11 items-center gap-1.5 text-primary hover:underline underline-offset-4"
                :showIcon="true"
            >{{ __('guest.contact.email') }}</x-obfuscated-email>

            <a href="{{ config('social.linkedin') }}" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-11 items-center gap-1.5 text-foreground hover:text-primary hover:underline underline-offset-4">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path>
                    <rect width="4" height="12" x="2" y="9"></rect>
                    <circle cx="4" cy="4" r="2"></circle>
                </svg>
                <span>LinkedIn</span>
            </a>

            <a href="{{ config('social.github') }}" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-11 items-center gap-1.5 text-foreground hover:text-primary hover:underline underline-offset-4">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M15 22v-4a4.8 4.8 0 0 0-1-3.5c3 0 6-2 6-5.5.08-1.25-.27-2.48-1-3.5.28-1.15.28-2.35 0-3.5 0 0-1 0-3 1.5-2.64-.5-5.36-.5-8 0C6 2 5 2 5 2c-.3 1.15-.3 2.35 0 3.5A5.403 5.403 0 0 0 4 9c0 3.5 3 5.5 6 5.5-.39.49-.68 1.05-.85 1.65-.17.6-.22 1.23-.15 1.85v4"></path>
                    <path d="M9 18c-4.51 2-5-2-7-2"></path>
                </svg>
                <span>GitHub</span>
            </a>
        </div>
    </div>
</section>
