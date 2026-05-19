<style>
.order-card{
    border:none;
    border-radius:20px;
    padding:25px;
    margin-bottom:25px;
    background:white;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
}

.order-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:15px;
}

.order-number{
    font-size:28px;
    font-weight:bold;
}

.status-badge{
    padding:8px 14px;
    border-radius:10px;
    font-weight:bold;
    text-transform:uppercase;
}

.pending{background:#fff3cd;color:#856404;}
.preparing{background:#cce5ff;color:#004085;}
.ready{background:#d4edda;color:#155724;}
.delivered{background:#e2e3e5;color:#383d41;}

.items-list{
    list-style:none;
    padding:0;
}

.items-list li{
    background:#f8f9fa;
    padding:8px;
    margin-bottom:6px;
    border-radius:8px;
}

.buttons{
    display:flex;
    gap:10px;
    margin-top:15px;
}

.kitchen-btn{
    border:none;
    padding:10px 15px;
    border-radius:10px;
    color:white;
    cursor:pointer;
}

.preparing-btn{background:#007bff;}
.ready-btn{background:#28a745;}
.delivered-btn{background:#343a40;}

.time-box{
    margin-top:10px;
    font-weight:bold;
}
</style>

@if(count($orders) > 0)

@foreach($orders as $order)

@php
    // START TIME yoxdursa indi götür
    $start = $order->started_at ?? $order->created_at;

    // dəqiqə hesabı
    $minutes = \Carbon\Carbon::parse($start)->diffInMinutes(now());

    // 3 rəqəmli format (001, 025, 120 kimi)
    $minutesFormatted = str_pad($minutes, 3, "0", STR_PAD_LEFT);
@endphp

<div class="order-card" data-minutes="{{ $minutes }}">

    <div class="order-header">

        <div class="order-number">
            🍔 Order #{{ $order->id }}
        </div>

        <div class="status-badge {{ $order->status }}">
            {{ $order->status }}
        </div>

    </div>

    <ul class="items-list">
        @foreach($order->items as $item)
            <li>
                {{ $item->product->name ?? 'Unknown' }}
                — Qty: {{ $item->quantity }}
            </li>
        @endforeach
    </ul>

    {{-- ⏱ TIME (3 rəqəmli) --}}
    <div class="time-box">
        ⏱ Time:
        <span style="color: {{ $minutes > 20 ? 'red' : 'green' }}">
            {{ $minutesFormatted }} min
        </span>
    </div>

    <div class="buttons">

        <button class="update-status kitchen-btn preparing-btn"
                data-id="{{ $order->id }}"
                data-status="preparing">
            👨‍🍳 Preparing
        </button>

        <button class="update-status kitchen-btn ready-btn"
                data-id="{{ $order->id }}"
                data-status="ready">
            ✅ Ready
        </button>

        <button class="update-status kitchen-btn delivered-btn"
                data-id="{{ $order->id }}"
                data-status="delivered">
            🚚 Delivered
        </button>

    </div>

</div>

@endforeach

@else

<div class="empty-box">
    🍳 No Active Orders
</div>

@endif