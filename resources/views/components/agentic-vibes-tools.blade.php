<ul class="mt-8 grid gap-4 md:grid-cols-3" role="list">
    @foreach(['skill-checker' => 'Skill Checker', 'ai-instruction-checker' => 'AI Instruction Checker', 'ai-test-integrity' => 'AI Test Integrity'] as $slug => $name)
        <li class="reveal">
            <a href="{{ config('social.agentic_vibes') }}/{{ $slug }}" class="project-card project-card-lift group block h-full">
                <strong class="font-mono font-semibold text-foreground group-hover:text-primary">{{ $name }} <span aria-hidden="true" class="text-primary">↗</span></strong>
                <p class="mt-3 text-sm text-muted-foreground leading-relaxed">{{ __('guest.agentic_vibes.' . $slug) }}</p>
            </a>
        </li>
    @endforeach
</ul>
<a href="{{ config('social.agentic_vibes_repositories') }}" class="mt-4 inline-flex min-h-11 items-center gap-2 text-sm font-medium text-primary hover:underline">
    {{ __('guest.agentic_vibes.repositories') }} <span aria-hidden="true">↗</span>
</a>
