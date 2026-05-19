@extends('layouts.app')

@section('content')

<style>
body {
    background: #fbbf24;
    color: #000;
    font-family: Arial;
}

h1 {
    text-align: center;
    font-size: 44px;
    margin: 20px 0;
    font-weight: bold;
}

#ordersBox {
    max-width: 1000px;
    margin: auto;
    padding: 15px;
}

.order-card {
    background: #fff;
    border-radius: 15px;
    padding: 15px;
    margin-bottom: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
}

.time {
    font-weight: bold;
}
</style>

<h1>🍳 LIVE KITCHEN</h1>

<div id="ordersBox">
    @include('kitchen.partials.orders', ['orders' => $orders])
</div>

@endsection


@push('scripts')

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/laravel-echo/dist/echo.iife.js"></script>
<script src="https://js.pusher.com/8.2/pusher.min.js"></script>

<script>

let soundUnlocked = false;

/* ================= SOUND UNLOCK ================= */
document.addEventListener("click", function () {
    soundUnlocked = true;
    let test = new Audio("/sounds/notification.mp3");
    test.play().catch(() => {});
}, { once: true });

function playSound(file) {

    if (!soundUnlocked) return;

    let audio = new Audio(file);
    audio.volume = 1;
    audio.play().catch(() => {});
}

/* ================= LOAD ORDERS ================= */
function loadOrders() {
    $.get("/kitchen-data", function(data) {
        $("#ordersBox").html(data);
    });
}

/* ================= WARNING SYSTEM (STEP 4) ================= */
function checkWarning() {

    document.querySelectorAll('.order-card').forEach(card => {

        let minutes = parseInt(card.dataset.minutes || 0);

        if (minutes > 20) {
            playSound("/sounds/warning.mp3");
            console.log("⚠️ WARNING: 20+ min order");
        }

    });
}

/* ================= STATUS SOUND (STEP 5) ================= */
function playStatusSound(status) {

    if (status === "pending") playSound("/sounds/new-order.mp3");
    if (status === "preparing") playSound("/sounds/beep.mp3");
    if (status === "ready") playSound("/sounds/ding.mp3");
    if (status === "delivered") playSound("/sounds/done.mp3");
}

/* ================= REVERB ================= */
window.Echo = new Echo({
    broadcaster: 'reverb',
    host: window.location.hostname + ':8080'
});

Echo.channel('kitchen')
.listen('.new-order', (e) => {

    playSound("/sounds/notification.mp3");
    loadOrders();
});

/* ORDER STATUS UPDATE */
Echo.channel('kitchen')
.listen('.order-updated', (e) => {

    playStatusSound(e.order.status);
    loadOrders();
});

/* ================= MANUAL CHECK ================= */
setInterval(() => {
    loadOrders();
    checkWarning();
}, 5000);

</script>

@endpush