<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product; 
use App\Models\Table; 
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    // Sifarişin təsdiqlənməsi (Checkout) əsas səhifəsi
    public function index()
    {
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('products.index')->with('error', 'Səbətiniz boşdur!');
        }
        
        return view('checkout.index', compact('cart'));
    }

    // Sifariş məlumatlarını bazaya yazır və ödəniş mərhələsinə yönləndirir
    public function store(Request $request)
    {
        $request->validate([
            'customer_name'   => 'required|string|max:255',
            'customer_phone'  => 'required|string|max:50',
            'delivery_type'   => 'required|in:table,delivery', 
            'delivery_details'=> 'required|string', 
        ]);

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('products.index')->with('error', 'Səbətiniz boşdur!');
        }

        $totalPrice = 0;
        $validatedProducts = [];

        foreach ($cart as $id => $item) {
            $product = Product::find($id);

            if (!$product) {
                unset($cart[$id]);
                session()->put('cart', $cart);
                return redirect()->route('products.index')->with('error', 'Səbətinizdəki bəzi məhsullar artıq mövcud deyil.');
            }

            $totalPrice += $product->price * $item['quantity'];
            
            $validatedProducts[$id] = [
                'quantity' => $item['quantity'],
                'price'    => $product->price
            ];
        }

        // Sessiyadan masa ID-sini götürürük
        $sessionTableId = session()->get('table_id', null);
        $finalTableId = null;

        // Əgər seçim masadırsa və daxil edilən dəyər rəqəmdirsə, verilənlər bazasından yoxlayırıq
        if ($request->delivery_type === 'table') {
            if (is_numeric($request->delivery_details)) {
                $table = Table::where('table_number', $request->delivery_details)->first();
                if ($table) {
                    $finalTableId = $table->id;
                    // Masanın statusunu dolu olaraq yeniləyirik
                    $table->update(['status' => 'occupied']);
                }
            }
            
            // Əgər daxil edilən yazıya uyğun masa tapılmadısa, sessiyadakı ID-ni backup saxlayırıq
            if (!$finalTableId && $sessionTableId) {
                $finalTableId = $sessionTableId;
            }
        }

        DB::beginTransaction();
        try {
            $order = Order::create([
                'user_id'          => auth()->check() ? auth()->id() : null,
                'table_id'         => $finalTableId, 
                'customer_name'    => $request->customer_name,
                'customer_phone'   => $request->customer_phone,
                'delivery_type'    => $request->delivery_type,
                'delivery_details' => $request->delivery_details,
                'payment_method'   => 'cash', 
                'payment_status'   => 'pending',
                'total_price'      => $totalPrice,
                'status'           => 'pending',
            ]);

            foreach ($validatedProducts as $productId => $data) {
                OrderItem::create([
                    'order_id'   => $order->id,
                    'product_id' => $productId,
                    'quantity'   => $data['quantity'],
                    'price'      => $data['price'], 
                ]);
            }

            DB::commit();
            
            // Sifariş bazaya uğurla yazıldıqdan dərhal sonra,
            // ödəniş səhifəsinə keçməmişdən qabaq köhnə sessiya məlumatlarını təmizləyirik.
            // Bu, brauzerin səhifəni yeniləyərkən köhnə məlumatları keşdən oxumasının qarşısını alır.
            session()->forget('table_id');

            return redirect()->route('checkout.payment', ['order' => $order->id]);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Xəta baş verdi: ' . $e->getMessage());
        }
    }

    // Ödəniş üsulunun seçildiyi səhifə
    public function payment(Order $order)
    {
        if ($order->payment_status === 'paid') {
            return redirect()->route('checkout.success', ['order' => $order->id]);
        }

        return view('checkout.payment', compact('order'));
    }

    // Ödənişi emal edən metod
    public function process_payment(Request $request, Order $order)
    {
        $request->validate([
            'payment_method' => 'required|in:cash,terminal,online'
        ]);

        if ($request->payment_method === 'online') {
            $request->validate([
                'card_number' => 'required|string|min:16',
                'card_expiry' => 'required|string',
                'card_cvc'    => 'required|string|min:3',
            ]);
            $order->update(['payment_status' => 'paid']);
        } else {
            $order->update(['payment_status' => 'pending']);
        }

        $order->update([
            'payment_method' => $request->payment_method
        ]);

        // Səbəti ödəniş bitdikdə təmizləyirik
        session()->forget('cart');

        return redirect()->route('checkout.success', ['order' => $order->id])->with('success', 'Sifariş tamamlandı!');
    }

    // Sifariş uğurla tamamlandıqdan sonra yönləndirilən metod
    public function success(Order $order)
    {
        return view('checkout.success', compact('order'));
    }
}