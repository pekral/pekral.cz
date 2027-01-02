<ul class="mt-4 space-y-2" role="list">
    @foreach(['skill-checker-missing-reference', 'codex-shadowed-instructions'] as $slug)
        <li>
            <a href="{{ route(($pagePrefix ?? '') . 'blog.show', $slug) }}" class="inline-block py-2 font-medium text-primary hover:underline" wire:navigate>
                {{ __('guest.agentic_vibes.' . $slug) }} <span aria-hidden="true">→</span>
            </a>
        </li>
    @endforeach
</ul>
