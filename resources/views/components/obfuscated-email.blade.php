@props(['showIcon' => false])

<a href="{{ route(($pagePrefix ?? '') . 'privacy-policy') }}#contact-email" data-email-link {{ $attributes }}>
    @if($showIcon)
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect width="20" height="16" x="2" y="4" rx="2"></rect>
            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
        </svg>
    @endif
    {{ $slot->isEmpty() ? str_replace('@', ' [at] ', config('social.email')) : $slot }}
</a>

@once
    <script data-navigate-once>
        document.addEventListener('click', function (event) {
            const link = event.target.closest('a[data-email-link]');

            if (link && event.isTrusted) {
                link.href = 'mailto:' + atob('{{ base64_encode(config('social.email')) }}');
            }
        });
    </script>
@endonce
