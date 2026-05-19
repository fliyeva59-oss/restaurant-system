<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Table; 
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // Mətbəx panelinin əsas səhifəsini yükləyir
    public function kitchen()
    {
        return view('kitchen.dashboard');
    }

    // Aktiv sifarişləri dinamik olaraq JSON formatında qaytarır (Ajax üçün)
    public function kitchenData()
    {
        // 'pending' (gözləyən) və 'preparing' (hazırlanan) sifarişləri gətirir
        $orders = Order::with('items.product', 'table') // Masa əlaqəsini də bura əlavə etdik
            ->whereIn('status', ['pending', 'preparing', 'accepted'])
            ->orderBy('created_at', 'asc')
            ->get();

        return response()->json([
            success => true,
            'orders' => $orders
        ]);
    }

    // Sifarişin statusunu yeniləyir və Masanın vəziyyətini avtomatik tənzimləyir
    public function updateStatus(Request $request, $id)
    {
        // Dashboard düymələrindən gələn status dəyərini alırıq
        $status = $request->input('status');

        // Admin dashboard və Mətbəx panelindəki bütün statusları əhatə edirik
        $validStatuses = ['pending', 'accepted', 'preparing', 'ready', 'completed', 'cancelled'];
        
        if (!in_array($status, $validStatuses)) {
            return redirect()->back()->with('error', 'Yanlış status növü!');
        }

        $order = Order::findOrFail($id);
        $order->status = $status;
        $order->save();

        //  Sifariş tamamlandıqda və ya ləğv edildikdə masanı real vaxtda boşalt
        if (in_array($status, ['completed', 'cancelled']) && $order->table_id) {
            Table::where('id', $order->table_id)->update(['is_reserved' => false]);
        }
        
        // Əgər sifariş qəbul edilibsə və masası varsa, masanı avtomatik dolu (is_reserved = true) et
        if ($status === 'accepted' && $order->table_id) {
            Table::where('id', $order->table_id)->update(['is_reserved' => true]);
        }

        return redirect()->back()->with('success', 'Sifariş statusu uğurla yeniləndi və masa vəziyyəti tənzimləndi!');
    }

    // Aktiv gözləyən sifarişlərin sayını qaytarır (Bildiriş nişanı üçün)
    public function count()
    {
        $count = Order::where('status', 'pending')->count();
        return response()->json(['count' => $count]);
    }

    // ADMIN STATİSTİKA (Dashboard üçün məlumatlar)
    public function adminStats()
    {
        $today = now()->startOfDay();

        // Dashboard Blade faylının gözlədiyi bütün dəyişənləri və Masaları bura bağlayırıq
        $todayEarnings = Order::where('status', 'completed')->where('created_at', '>=', $today)->sum('total_price');
        $totalEarnings = Order::where('status', 'completed')->sum('total_price');
        $ordersCount = Order::count();
        $pendingOrdersCount = Order::where('status', 'pending')->count();
        
        // Masaların vəziyyəti üçün statistika
        $tablesCount = Table::count();
        $occupiedTablesCount = Table::where('is_reserved', true)->count();
        $activeTables = Table::orderBy('number', 'asc')->get();

        // Son daxil olan 10 sifariş (Masa və Sifariş elementləri ilə birlikdə)
        $recentOrders = Order::with(['table', 'items.product'])
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'todayEarnings', 
            'totalEarnings', 
            'ordersCount', 
            'pendingOrdersCount', 
            'tablesCount', 
            'occupiedTablesCount', 
            'activeTables',
            'recentOrders'
        ));
    }
}