{{-- Star display. $rating: float 0–5. --}}
@php $r = (float) ($rating ?? 0); @endphp
<span class="stars" aria-label="Rated {{ number_format($r, 1) }} out of 5">
    @for ($i = 1; $i <= 5; $i++)
        @if ($r >= $i)
            <i class="bi bi-star-fill" aria-hidden="true"></i>
        @elseif ($r >= $i - 0.5)
            <i class="bi bi-star-half" aria-hidden="true"></i>
        @else
            <i class="bi bi-star" aria-hidden="true"></i>
        @endif
    @endfor
</span>
