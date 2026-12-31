@unless($loop->last)
    <svg class="career-route" viewBox="0 0 80 200" preserveAspectRatio="none" aria-hidden="true">
        <defs>
            <path id="route-{{ $loop->index }}" d="M40 0 C40 46 8 52 16 96 S56 146 40 200"
                  fill="none" stroke-linecap="round" vector-effect="non-scaling-stroke" />
        </defs>
        <use href="#route-{{ $loop->index }}" stroke="currentColor" stroke-width="2" stroke-dasharray="3 7" />
        <use href="#route-{{ $loop->index }}" class="career-trace" stroke-width="5" stroke-dasharray="24 176" />
    </svg>
@endunless
