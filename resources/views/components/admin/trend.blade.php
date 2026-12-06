@props(['change', 'period' => 'last week'])
{{-- Percentage change vs a previous period; null means there is nothing to compare with. --}}
@if ($change === null)
    <span class="trend flat">—</span> <span>no {{ $period }} data to compare</span>
@else
    @php $dir = $change > 0.05 ? 'up' : ($change < -0.05 ? 'down' : 'flat'); @endphp
    <span class="trend {{ $dir }}">
        <i class="bi {{ $dir === 'up' ? 'bi-arrow-up-short' : ($dir === 'down' ? 'bi-arrow-down-short' : 'bi-dash') }}" aria-hidden="true"></i>{{ number_format(abs($change), 1) }}%
    </span>
    <span>vs {{ $period }}</span>
@endif
