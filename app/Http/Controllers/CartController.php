<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Table;
use App\Models\Order;
use App\Models\OrderItem;

class CartController extends Controller
{
    // Səbət səhifəsini və masaları göstərir
    public function index()
    {
        $cart = session()->get('cart', []);
        $tables = class_exists(\App\Models\Table::class) ? Table::all() : [];

        // Səbətin ümumi məbləğini hesablayırıq
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return view('cart.index', compact('cart', 'tables', 'total'));
    }

    // Məhsulu səbətə əlavə edir (və ya sayını artırır)
    public function add(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $cart = session()->get('cart', []);

        // Əgər məhsul səbətdə artıq varsa, sayını 1 vahid artırırıq
        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            // Yoxdursa, yeni məhsul kimi sessiyaya yazırıq
            $cart[$id] = [
                "name" => $product->name,
                "quantity" => 1,
                "price" => $product->price,
                "image" => $product->image
            ];
        }

        session()->put('cart', $cart);

        if ($request->wantsJson() || $request->ajax()) {
            $totalQuantity = array_sum(array_column($cart, 'quantity'));
            return response()->json([
                'success' => true,
                'message' => 'Məhsul səbətə əlavə olundu!',
                'totalQuantity' => $totalQuantity
            ]);
        }

        return redirect()->back()->with('success', 'Məhsul səbətə əlavə olundu!');
    }

   //Səbətdəki məhsulun sayını yeniləyir (Artırma/Azaltma)
    public function update(Request $request)
    {
        if ($request->id && $request->quantity) {
            $cart = session()->get('cart', []);
            
            if (isset($cart[$request->id])) {
                $cart[$request->id]["quantity"] = $request->quantity;
                session()->put('cart', $cart);
                session()->flash('success', 'Səbət yeniləndi!');
                return response()->json(['success' => true, 'message' => 'Səbət yeniləndi!']);
            }
        }

        return response()->json(['success' => false, 'message' => 'Məhsul tapılmadı!'], 404);
    }

    // Məhsulu səbətdən tamamilə silir
    public function remove(Request $request)
    {
        if ($request->id) {
            $cart = session()->get('cart', []);

            if (isset($cart[$request->id])) {
                unset($cart[$request->id]);
                session()->put('cart', $cart);
                session()->flash('success', 'Məhsul səbətdən silindi!');
                return response()->json(['success' => true, 'message' => 'Məhsul silindi!']);
            }
        }

        return response()->json(['success' => false, 'message' => 'Məhsul tapılmadı!'], 404);
    }

   // SƏBƏTİ SİFARİŞƏ ÇEVİRMƏK 
    public function checkout(Request $request)
    {
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->back()->with('error', 'Səbətiniz boşdur!');
        }

        // Blade-dən gələn yeni inputlara uyğun doğrulama (Validation)
        $request->validate([
            'customer_name'    => 'required|string|max:255',
            'customer_phone'   => 'required|string|max:50',
            'delivery_type'    => 'required|in:table,delivery',
            'delivery_details' => 'required|string', // Ünvan və ya Masa nömrəsi bura yazılır
        ]);

        //  Ümumi məbləği hesabla
        $totalPrice = 0;
        foreach ($cart as $item) {
            $totalPrice += $item['price'] * $item['quantity'];
        }

        //  Əgər sifariş növü masadırsa, table_id tapmağa çalışırıq (opsional addım)
        $tableId = null;
        if ($request->delivery_type === 'table') {
            // Əgər istifadəçi sadəcə rəqəm yazıbsa (məsələn: 5), verilənlər bazasından həmin masanı tapırıq
            if (is_numeric($request->delivery_details)) {
                $table = Table::where('table_number', $request->delivery_details)->first();
                if ($table) {
                    $tableId = $table->id;
                    // Masanın statusunu 'dolu' (occupied) olaraq yeniləyirik
                    $table->update(['status' => 'occupied']);
                }
            }
        }

        // Əsas Sifarişi yarat (Order)
        // Qeyd: Əgər orders cədvəlində customer_name, phone və ya delivery_type sütunları yoxdursa, 
        // onları delivery_details-in içinə birləşdirib tək bir sütuna da yaza bilərsiniz. 
        // Aşağıdakı struktur verilənlər bazanızda bu sütunların olduğunu və ya nullable olduğunu fərz edir.
        $order = Order::create([
            'table_id'         => $tableId, 
            'price'            => $totalPrice, 
            'status'           => 'pending', 
            'customer_name'    => $request->customer_name,
            'customer_phone'   => $request->customer_phone,
            'delivery_type'    => $request->delivery_type,
            'delivery_details' => $request->delivery_details, 
        ]);

        // Sifariş daxili məhsulları qeyd et
        if (class_exists(\App\Models\OrderItem::class)) {
            foreach ($cart as $productId => $item) {
                OrderItem::create([
                    'order_id'   => $order->id,
                    'product_id' => $productId,
                    'quantity'   => $item['quantity'],
                    'price'      => $item['price'],
                ]);
            }
        }

        // Səbəti və sessiyadakı masa yaddaşını təmizlə
        session()->forget('cart');
        session()->forget('table_id');

        return redirect()->route('products.index')->with('success', 'Sifarişiniz qəbul olundu və mətbəxə göndərildi!');
    }
}