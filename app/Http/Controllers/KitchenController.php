<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Table;

class KitchenController extends Controller
{
    // Mətbəx Ekranı: Hazırlanmalı olan sifarişlərin siyahısı
    public function index()
    {
        $orders = Order::whereIn('status', ['pending', 'accepted', 'preparing'])
                       ->with(['table', 'items.product'])
                       ->latest()
                       ->get();

        return view('kitchen.dashboard', compact('orders'));
    }

    // Sifarişin Statusunu Yeniləmək
    public function updateStatus($id, $status)
    {
        $validStatuses = ['pending', 'accepted', 'preparing', 'completed', 'cancelled'];
        if (!in_array($status, $validStatuses)) {
            return response()->json(['success' => false, 'message' => 'Yanlış status növü!'], 400);
        }

        $order = Order::find($id);
        if (!$order) {
            return response()->json(['success' => false, 'message' => 'Sifariş tapılmadı!'], 404);
        }

        $order->update(['status' => $status]);

        // Əgər sifariş bitdisə və ya ləğv edildisə, masanı sərbəst burax
        if (in_array($status, ['completed', 'cancelled']) && $order->table_id) {
            Table::where('id', $order->table_id)->update(['is_reserved' => false]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Sifariş statusu uğurla yeniləndi!'
        ]);
    }


    public function kitchenData()
    {
        // Aşpaz həm yeni (pending), həm qəbul edilmiş (accepted), həm də hazırlanan (preparing) sifarişləri görməlidir
        $orders = Order::whereIn('status', ['pending', 'accepted', 'preparing'])
                       ->with(['table', 'items.product'])
                       ->latest()
                       ->get();

        return response()->json([
            'success' => true,
            'orders'  => $orders
        ]);
    }

    // Canlı Sayğac
    public function count()
    {
        $count = Order::where('status', 'pending')->count();

        return response()->json([
            'success' => true,
            'count'   => $count
        ]);
    }
}