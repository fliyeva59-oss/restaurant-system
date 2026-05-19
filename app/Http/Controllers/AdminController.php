<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\Order; 
use App\Models\Table; 
use App\Models\Reservation;
use Carbon\Carbon;

class AdminController extends Controller
{
    // Admin Dashboard: Statistika və Ümumi İdarəetmə Paneli
    public function dashboard()
    {
        // Ümumi sayğaclar
        $categoriesCount = Category::count();
        $productsCount   = Product::count();
        $ordersCount     = Order::count();
        $tablesCount     = Table::count();

        // Sifariş statuslarının sayı
        $pendingOrdersCount   = Order::where('status', 'pending')->count();
        $acceptedOrdersCount  = Order::where('status', 'accepted')->count();
        $completedOrdersCount = Order::where('status', 'completed')->count();
        $cancelledOrdersCount = Order::where('status', 'cancelled')->count();

        // Masaların is_reserved sütununa görə doluluq statistikası
        $occupiedTablesCount  = Table::where('is_reserved', true)->count();

        // Ümumi gəlir (Tamamlanmış sifarişlərin cəmi)
        $totalEarnings = Order::where('status', 'completed')->sum('total_price') ?? 0;

        // Sırf bu günün tamamlanmış sifarişlərinin gəliri
        $todayEarnings = Order::where('status', 'completed')
            ->whereDate('created_at', Carbon::today())
            ->sum('total_price') ?? 0;

        // Ən son 10 sifariş (N+1 optimallaşdırılmış şəkildə)
        $recentOrders = Order::with(['table', 'items.product'])->latest()->take(10)->get();

        // Masaların ümumi vəziyyəti
        $activeTables = Table::orderBy('number', 'asc')->get();

        // Son gələn 5 rezervasiyanı masası ilə birlikdə əsas səhifə üçün çəkirik
        $recentReservations = Reservation::with('table')
            ->orderBy('reservation_date', 'desc')
            ->orderBy('reservation_time', 'desc')
            ->take(5) 
            ->get();

        //'recentReservations' dəyişəni compact daxilinə ötürüldü
        return view('admin.dashboard', compact(
            'categoriesCount', 
            'productsCount', 
            'ordersCount', 
            'tablesCount',
            'pendingOrdersCount',
            'acceptedOrdersCount',
            'completedOrdersCount',
            'cancelledOrdersCount',
            'occupiedTablesCount',
            'totalEarnings',
            'todayEarnings',
            'recentOrders',
            'activeTables',
            'recentReservations'
        ));
    }

    // Sifarişlərin hamısını görmək və idarə etmək üçün siyahı (Filtr ilə)
    public function ordersIndex(Request $request)
    {
        $status = $request->get('status');
        $query = Order::with(['table', 'items.product'])->latest();
        
        if (in_array($status, ['pending', 'accepted', 'completed', 'cancelled'])) {
            $query->where('status', $status);
        }

        $orders = $query->paginate(15);

        return view('admin.orders.index', compact('orders'));
    }

    // Sifarişin Statusunu Yeniləmə Metodu (Admin Panelindən)
    public function updateOrderStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,accepted,completed,cancelled'
        ]);

        $order = Order::findOrFail($id);
        $order->update(['status' => $request->status]);

        //AVTOMATİK MASA STATUSU İDARƏETMƏSİ
        if ($order->table_id) {
            if (in_array($request->status, ['completed', 'cancelled'])) {
                // Sifariş tamamlandıqda və ya ləğv edildikdə masanı boşalt
                Table::where('id', $order->table_id)->update(['is_reserved' => false]);
            } elseif ($request->status === 'accepted') {
                // Sifariş admin tərəfindən qəbul edildikdə masanı dolu olaraq işarələ
                Table::where('id', $order->table_id)->update(['is_reserved' => true]);
            }
        }

        return redirect()->back()->with('success', 'Sifariş statusu uğurla yeniləndi və masa vəziyyəti tənzimləndi!');
    }

    // MƏTBƏXDƏN GƏLƏN VƏ YENİ TAMAMLANMIŞ SİFARİŞLƏRİ CANLI YOXLAMAQ

    public function checkCompletedOrders()
    {
        // Son 1 dəqiqə ərzində tamamlanmış sifarişləri tapır
        $justCompleted = Order::where('status', 'completed')
            ->where('updated_at', '>=', now()->subMinutes(1))
            ->with('table')
            ->get();

        return response()->json([
            'success' => true,
            'orders'  => $justCompleted
        ]);
    }
}