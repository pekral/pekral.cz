<x-layouts.guest.layout>
    <div class="container max-w-5xl mx-auto px-6 pt-36 pb-24">
        <x-page-header eyebrow="Petr Král" :back="route('home')" :back-label="__('guest.gdpr.back_to_homepage')">
            {{ __('guest.gdpr.title') }}
            <x-slot:artwork>
                <img src="/assets/work-security.webp" alt="" class="w-full" width="320" height="320">
            </x-slot:artwork>
            <x-slot:lead>
                <p>Last updated: {{ date('F j, Y') }}</p>
            </x-slot:lead>
        </x-page-header>

        <div class="max-w-3xl space-y-10 [overflow-wrap:anywhere]">
            <section class="border-t border-border pt-6">
                <h2 class="text-xl md:text-2xl font-semibold text-foreground mb-4">
                    1. Data Controller
                </h2>
                <p class="text-muted-foreground leading-relaxed mb-3">
                    The data controller is:
                </p>
                <div class="bg-secondary/50 rounded-lg p-4 border border-border text-sm">
                    <p class="text-foreground font-semibold">Petr Král</p>
                    <p class="text-muted-foreground"><span class="text-primary">ID:</span> 19326343</p>
                    <p class="text-muted-foreground"><span class="text-primary">Address:</span> Družstevní 709, 503 51 Chlumec nad Cidlinou, Czech Republic</p>
                    <p class="text-muted-foreground">Registered as a sole proprietor in the Trade Register</p>
                    <p class="text-muted-foreground">Non-VAT payer</p>
                    <p id="contact-email" class="scroll-mt-28 text-muted-foreground mt-2">
                        <span class="text-primary">Email:</span> <x-obfuscated-email class="text-primary hover:underline" />
                    </p>
                    <p class="text-muted-foreground">
                        <span class="text-primary">Phone:</span> <a href="tel:+420733382412" class="text-primary hover:underline">+420 733 382 412</a>
                    </p>
                </div>
            </section>

            <section class="border-t border-border pt-6">
                <h2 class="text-xl md:text-2xl font-semibold text-foreground mb-4">
                    2. Personal Data We Process
                </h2>
                <p class="text-muted-foreground leading-relaxed mb-3">
                    As part of our services, we may process the following personal data:
                </p>
                <ul class="text-sm text-muted-foreground space-y-2">
                    <li class="flex items-start gap-2">
                        <span class="text-primary mt-0.5">→</span>
                        <span><strong class="text-foreground">Contact information:</strong> name, email address, phone number</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-primary mt-0.5">→</span>
                        <span><strong class="text-foreground">Technical data:</strong> IP address, browser type, operating system</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-primary mt-0.5">→</span>
                        <span><strong class="text-foreground">Traffic data:</strong> pages you visit, time spent on pages</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-primary mt-0.5">→</span>
                        <span><strong class="text-foreground">Cookies:</strong> technical cookies for website functionality, analytics cookies</span>
                    </li>
                </ul>
            </section>

            <section class="border-t border-border pt-6">
                <h2 class="text-xl md:text-2xl font-semibold text-foreground mb-4">
                    3. Purpose of Personal Data Processing
                </h2>
                <p class="text-muted-foreground leading-relaxed mb-3">
                    We process your personal data for the following purposes:
                </p>
                <ul class="text-sm text-muted-foreground space-y-2">
                    <li class="flex items-start gap-2">
                        <span class="text-primary mt-0.5">→</span>
                        <span>Providing our services and communicating with you</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-primary mt-0.5">→</span>
                        <span>Website traffic analysis using Google Analytics</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-primary mt-0.5">→</span>
                        <span>Improving the quality of our services</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-primary mt-0.5">→</span>
                        <span>Technical operation of the website</span>
                    </li>
                </ul>
            </section>

            <section class="border-t border-border pt-6">
                <h2 class="text-xl md:text-2xl font-semibold text-foreground mb-4">
                    4. Legal Basis for Processing
                </h2>
                <p class="text-muted-foreground leading-relaxed mb-3">
                    We process personal data based on:
                </p>
                <ul class="text-sm text-muted-foreground space-y-2">
                    <li class="flex items-start gap-2">
                        <span class="text-primary mt-0.5">→</span>
                        <span><strong class="text-foreground">Consent:</strong> for analytics cookies and marketing purposes</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-primary mt-0.5">→</span>
                        <span><strong class="text-foreground">Legitimate interest:</strong> for technical cookies necessary for website operation</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-primary mt-0.5">→</span>
                        <span><strong class="text-foreground">Contract performance:</strong> for providing our services</span>
                    </li>
                </ul>
            </section>

            <section class="border-t border-border pt-6">
                <h2 class="text-xl md:text-2xl font-semibold text-foreground mb-4">
                    5. Google Analytics
                </h2>
                <p class="text-muted-foreground leading-relaxed mb-3">
                    We use Google Analytics 4 (Measurement ID: G-5Y5XCMQSTB), a web analytics service provided by Google LLC, on our website. Google Analytics uses cookies to analyze how you use our website.
                </p>
                <p class="text-muted-foreground leading-relaxed mb-3">
                    Information about your use of this website (including your IP address) will be transmitted to and stored by Google on servers in the United States. Google may transfer this information to third parties where required by law or where such third parties process the information on Google's behalf.
                </p>
                <p class="text-muted-foreground leading-relaxed mb-3">
                    Google Analytics cookies are only loaded after your consent through the cookie banner. You can withdraw your consent at any time or prevent cookies from being stored by adjusting your browser settings; however, please note that in this case, not all features of this website may be fully functional.
                </p>
                <p class="text-muted-foreground leading-relaxed">
                    For more information on how Google processes your data, visit:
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
                    6. Data Retention Period
                </h2>
                <p class="text-muted-foreground leading-relaxed mb-3">
                    We retain personal data only for as long as necessary to fulfill the purpose of processing:
                </p>
                <ul class="text-sm text-muted-foreground space-y-2">
                    <li class="flex items-start gap-2">
                        <span class="text-primary mt-0.5">→</span>
                        <span><strong class="text-foreground">Contact information:</strong> for the duration of the business relationship</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-primary mt-0.5">→</span>
                        <span><strong class="text-foreground">Analytics data:</strong> maximum 26 months</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-primary mt-0.5">→</span>
                        <span><strong class="text-foreground">Technical cookies:</strong> according to your browser settings</span>
                    </li>
                </ul>
            </section>

            <section class="border-t border-border pt-6">
                <h2 class="text-xl md:text-2xl font-semibold text-foreground mb-4">
                    7. Your Rights
                </h2>
                <p class="text-muted-foreground leading-relaxed mb-3">
                    In connection with the processing of personal data, you have the following rights:
                </p>
                <ul class="text-sm text-muted-foreground space-y-2">
                    <li class="flex items-start gap-2">
                        <span class="text-primary mt-0.5">→</span>
                        <span><strong class="text-foreground">Right to information:</strong> about the processing of your personal data</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-primary mt-0.5">→</span>
                        <span><strong class="text-foreground">Right of access:</strong> to your personal data</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-primary mt-0.5">→</span>
                        <span><strong class="text-foreground">Right to rectification:</strong> of inaccurate personal data</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-primary mt-0.5">→</span>
                        <span><strong class="text-foreground">Right to erasure:</strong> of personal data</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-primary mt-0.5">→</span>
                        <span><strong class="text-foreground">Right to restriction:</strong> of processing</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-primary mt-0.5">→</span>
                        <span><strong class="text-foreground">Right to data portability:</strong> of personal data</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-primary mt-0.5">→</span>
                        <span><strong class="text-foreground">Right to object:</strong> to processing of personal data</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-primary mt-0.5">→</span>
                        <span><strong class="text-foreground">Right to withdraw consent:</strong> for personal data processing</span>
                    </li>
                </ul>
            </section>

            <section class="border-t border-border pt-6">
                <h2 class="text-xl md:text-2xl font-semibold text-foreground mb-4">
                    8. Contact
                </h2>
                <p class="text-muted-foreground leading-relaxed mb-3">
                    To exercise your rights or for any questions regarding the processing of personal data, please contact us:
                </p>
                <div class="bg-secondary/50 rounded-lg p-4 border border-border text-sm">
                    <p class="text-muted-foreground">
                        <span class="text-primary">Email:</span> <x-obfuscated-email class="text-primary hover:underline" />
                    </p>
                    <p class="text-muted-foreground">
                        <span class="text-primary">Phone:</span> <a href="tel:+420733382412" class="text-primary hover:underline">+420 733 382 412</a>
                    </p>
                </div>
            </section>

            <section class="border-t border-border pt-6">
                <h2 class="text-xl md:text-2xl font-semibold text-foreground mb-4">
                    9. Policy Changes
                </h2>
                <p class="text-muted-foreground leading-relaxed">
                    We may update this privacy policy from time to time. We will notify you of significant changes through our website or by email.
                </p>
            </section>
        </div>
    </div>
</x-layouts.guest.layout>
