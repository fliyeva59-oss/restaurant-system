<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Reservation extends Model
{
    use HasFactory;

    protected $table = 'reservations';

    // Controller tərəfindən göndərilən və bazaya yazılmasına icazə verilən sütunlar.
    protected $fillable = [
        'user_id',          
        'table_id',        
        'customer_name',   
        'customer_phone',   
        'reservation_date', 
        'reservation_time', 
        'guests_count',     
        'status',          
        'notes'             
    ];

    // Rezervasiyanın aid olduğu masa.
    public function table()
    {
        return $this->belongsTo(Table::class, 'table_id');
    }

    // Rezervasiyanı edən istifadəçi (müştəri) əlaqəsi.
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}