@php $currency = config('shop.currency'); @endphp
<article class="order-card">
    <div class="order-card-head">
        <div class="meta">
            <div><span>Order</span><strong>{{ $order->number }}</strong></div>
            <div><span>Placed</span><strong>{{ $order->created_at?->format('M j, Y') ?? '—' }}</strong></div>
            <div><span>Total</span><strong>{{ $currency }}{{ number_format((float) $order->total_price, 2) }}</strong></div>
            <div><span>Items</span><strong>{{ $order->total_items }}</strong></div>
        </div>
        <span class="status status-{{ $order->normalized_status }}">{{ $order->status_label }}</span>
    </div>
    <div class="order-card-body">
        <div class="order-thumbs">
            @foreach ($order->customerOrders->take(5) as $line)
                @if ($line->item)
                    <img src="{{ $line->item->image_url }}" alt="{{ $line->item->item }} × {{ $line->quantity }}" title="{{ $line->item->item }} × {{ $line->quantity }}" loading="lazy">
                @endif
            @endforeach
            @if ($order->customerOrders->count() > 5)
                <span class="small muted" style="align-self:center">+{{ $order->customerOrders->count() - 5 }} more</span>
            @endif
        </div>
        <div class="order-actions">
            <a href="{{ route('account.orders.show', $order) }}" class="btn btn-outline btn-sm">View &amp; track</a>
            @if (in_array($order->normalized_status, ['delivered', 'completed']))
                <form action="{{ route('buyAgain', $order) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-sm">Buy again</button>
                </form>
            @endif
            @if ($order->can_cancel)
                <form action="{{ route('cancelOrder', $order) }}" method="POST" data-confirm="Cancel order {{ $order->number }}? This cannot be undone.">
                    @csrf
                    <button type="submit" class="btn btn-danger-text btn-sm">Cancel</button>
                </form>
            @endif
        </div>
    </div>
</article>
