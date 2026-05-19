<?php

namespace App\Observers;

use App\Models\Order;
use Illuminate\Support\Facades\Cache;

class OrderObserver
{
    /**
     * Order CREATED
     */
    public function created(Order $order): void
    {
        Cache::put('kitchen_update', now());
    }

    /**
     * Order UPDATED
     */
    public function updated(Order $order): void
    {
        Cache::put('kitchen_update', now());
    }

    /**
     * Order DELETED
     */
    public function deleted(Order $order): void
    {
        Cache::put('kitchen_update', now());
    }
}
