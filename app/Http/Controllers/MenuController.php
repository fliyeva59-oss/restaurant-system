<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\Table;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class MenuController extends Controller
{
    // Müştəri Menyu Səhifəsi (Masa nömrəsinə görə)
    public function showMenu($id)
    {
        $table = Table::findOrFail($id);
        $categories = Category::with('products')->get();
        
        return view('client.menu', compact('table', 'categories'));
    }

    // Sifarişi Verilənlər Bazasına Yazma (Checkout)
    public function submitOrder(Request $request, $tableId)
    {
        $request->validate([
            'cart' => 'required|json' 
        ]);

        $table = Table::findOrFail($tableId);
        $cartData = json_decode($request->cart, true);

        if (empty($cartData)) {
            return redirect()->back()->with('error', 'Səbətiniz boşdur!');
        }

        // Tranzaksiya başladırıq ki, hər hansı xəta olsa baza yarımçıq qalmasın
        DB::transaction(function () use ($table, $tableId, $cartData) {
            
            // Ümumi məbləği hesablayaq
            $totalPrice = 0;
            foreach ($cartData as $item) {
                $product = Product::find($item['id']);
                if ($product) {
                    $totalPrice += $product->price * $item['quantity'];
                }
            }

            // Sifarişi `orders` cədvəlinə yazaq
            $order = Order::create([
                'table_id'    => $tableId,
                'total_price' => $totalPrice,
                'status'      => 'pending' 
            ]);

            // Sifarişin içindəki yeməkləri `order_items` cədvəlinə yazaq
            foreach ($cartData as $item) {
                $product = Product::find($item['id']);
                if ($product) {
                    OrderItem::create([
                        'order_id'   => $order->id,
                        'product_id' => $product->id,
                        'quantity'   => $item['quantity'],
                        'price'      => $product->price
                    ]);
                }
            }

            // Masanı anlıq olaraq məşğul (is_reserved = true) edək
            $table->update(['is_reserved' => true]);
        });

        return redirect()->back()->with('success', 'Sifarişiniz mətbəxə ötürüldü! Tezliklə hazırlanacaq.');
    }
}