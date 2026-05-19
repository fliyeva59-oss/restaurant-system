<?php

namespace App\Http\Controllers;

use App\Models\Table;
use Illuminate\Http\Request;

class TableController extends Controller
{
    
    public function index()
    {
        $tables = Table::orderBy('table_number', 'asc')->get();
        return view('tables.index', compact('tables'));
    }

    // Anlıq Masa Rezervasiyası / Masaya Əyləşmə (Sifariş üçün)
    // Müştəri restorandadırsa və QR kodu skan edib və ya masanı seçib sifariş vermək istəyirsə:
    public function reserve(Request $request, $id)
    {
        $table = Table::findOrFail($id);

        // Əgər masa hazırda doludursa (başqa müştəri oturub yemək yeyirsə)
        if ($table->is_reserved) { 
            return back()->with('error', 'Bu masa hazırda doludur. Zəhmət olmasa başqa masa seçin.');
        }

        // Masanı anlıq olaraq kilidləyirik (Mətbəx/Ofisiant bilsin ki, bura doludur)
        $table->update([
            'is_reserved' => true
        ]);

        //  Eyni zamanda bu masa ID-sini sessiyaya yazırıq ki, 
        // CheckoutController sifarişi bazaya yazanda avtomatik bu masaya bağlasın.
        session(['table_id' => $table->id]);

        return redirect()->route('products.index')->with('success', 'Masa ' . $table->table_number . ' seçildi! İndi menyudan sifarişinizi verə bilərsiniz.');
    }

    // Masanı Boşaltmaq (Admin və ya Ofisiant üçün)
    // Müştəri hesabı ödəyib gedəndən sonra masanı yenidən aktiv etmək üçün:
     
public function freeTable($id)
{
    $table = \App\Models\Table::findOrFail($id);
    
    // Masanın statusunu 'empty' və ya 'available' olaraq yeniləyin (sizin bazaya uyğun)
    $table->update([
        'status' => 'available', 
        'user_id' => null 
    ]);

    return redirect()->route('admin.dashboard')->with('success', "Masa {$table->id} uğurla boşaldıldı!");
}
}