@props(['chips' => []])
{{-- Removable chips for applied filters: [label => key|array of keys]. --}}
@if ($chips)
    <div class="active-filters">
        <span>Filtered by</span>
        @foreach ($chips as $label => $keys)
            <span class="chip">{{ $label }}
                <a href="{{ request()->fullUrlWithQuery(collect((array) $keys)->mapWithKeys(fn ($k) => [$k => null])->put('page', null)->all()) }}" aria-label="Remove filter {{ $label }}"><i class="bi bi-x" aria-hidden="true"></i></a>
            </span>
        @endforeach
        <a href="{{ url()->current() }}" class="card-link" style="margin-left:4px">Clear all</a>
    </div>
@endif
