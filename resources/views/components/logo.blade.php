<svg viewBox="-20 -20 40 40" {{ $attributes->merge(['class' => 'h-9 w-9']) }} fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true">
    @foreach([0, 45, 90, 135] as $r)
        <ellipse cx="0" cy="0" rx="4" ry="16" transform="rotate({{ $r }})"/>
    @endforeach
    <circle r="4"/><circle r="1.2" fill="currentColor"/>
</svg>
