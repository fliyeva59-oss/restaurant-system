<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservation;
use App\Models\Table;
use Carbon\Carbon;

class ReservationController extends Controller
{
    // Öz rezervasiyalarını tarixə görə sıralayır
    public function index()
    {
        $myReservations = Reservation::with('table')
            ->where('user_id', auth()->id())
            ->orderBy('reservation_date', 'desc')
            ->orderBy('reservation_time', 'desc')
            ->get();

        return view('reservation.index', compact('myReservations'));
    }

    // Yeni rezervasiya qeyd edir
    public function store(Request $request)
    {
        $request->validate([
            'customer_name'    => 'required|string|max:255',
            'customer_phone'   => 'required|string|max:50',
            'table_id'         => 'required|exists:tables,id',
            'reservation_date' => 'required|date|after_or_equal:today',
            'reservation_time' => 'required',
            'guests_count'     => 'required|integer|min:1|max:20',
        ]);

        $tableId = $request->input('table_id');
        $date = $request->input('reservation_date');
        $time = $request->input('reservation_time');

        //  VAXT PLANLAMA MEXANİZMİ (±2 saatlıq pəncərə yoxlanışı)
        $requestedTime = Carbon::parse($time);
        $startTime = $requestedTime->copy()->subHours(2)->format('H:i:s');
        $endTime = $requestedTime->copy()->addHours(2)->format('H:i:s');

        $isBooked = Reservation::where('table_id', $tableId)
            ->where('reservation_date', $date)
            ->where('status', 'confirmed') 
            ->whereBetween('reservation_time', [$startTime, $endTime])
            ->exists();

        if ($isBooked) {
            return redirect()->back()
                ->withErrors(['reservation_time' => 'Bu masa seçdiyiniz saat aralığında (±2 saat pəncərəsində) artıq rezerv olunub. Zəhmət olmasa başqa saat və ya masa seçin.'])
                ->withInput();
        }

        // Masa tutumunu yoxlayırıq
        $table = Table::findOrFail($tableId);
        if ($request->input('guests_count') > ($table->seats ?? $table->capacity ?? 4)) {
            return redirect()->back()
                ->withErrors(['guests_count' => "Bu masa maksimum " . ($table->seats ?? $table->capacity ?? 4) . " nəfərlikdir."])
                ->withInput();
        }

        Reservation::create([
            'user_id'          => auth()->id(),
            'table_id'         => $tableId,
            'customer_name'    => $request->input('customer_name'),
            'customer_phone'   => $request->input('customer_phone'),
            'reservation_date' => $date,
            'reservation_time' => $time,
            'guests_count'     => $request->input('guests_count'),
            'status'           => 'pending', 
        ]);

        return redirect()->route('reservation.index')->with('success', 'Rezervasiya sorğunuz uğurla göndərildi! Admin tərəfindən təsdiq gözlənilir.');
    }

    // Bütün rezervasiyaları görmək üçün panel ekranı
    public function adminIndex()
    {
        $reservations = Reservation::with('table')
            ->orderBy('reservation_date', 'desc')
            ->orderBy('reservation_time', 'desc')
            ->get();

        return view('admin.reservations.index', compact('reservations'));
    }

    // Rezervasiyanı təsdiqləyir və ya imtina edir
    public function updateStatus($id, $status)
    {
        
        $validStatuses = ['pending', 'confirmed', 'rejected', 'cancelled'];

        if (!in_array($status, $validStatuses)) {
            return redirect()->back()->with('error', 'Yanlış status!');
        }

    
        if ($status === 'cancelled') {
            $status = 'rejected';
        }

        $reservation = Reservation::findOrFail($id);
        $reservation->status = $status;
        $reservation->save();

        // Əgər bu günün rezervasiyası təsdiqlənirsə, masanı məşğul edirik
        if ($status === 'confirmed' && $reservation->reservation_date == now()->format('Y-m-d')) {
            Table::where('id', $reservation->table_id)->update(['is_reserved' => true]);
        } else {
            Table::where('id', $reservation->table_id)->update(['is_reserved' => false]);
        }

        return redirect()->back()->with('success', 'Rezervasiya statusu uğurla yeniləndi!');
    }
}