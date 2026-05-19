<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;

    protected $table = 'orders';

    // Bazaya kütləvi şəkildə yazılmasına icazə verilən sütunlar.
    protected $fillable = [
        'user_id',
        'table_id',         
        'customer_name',    
        'customer_phone',   
        'delivery_type',
        'delivery_details',
        'payment_method',   
        'payment_status',   
        'total_price',
        'status',
    ];

    // Sifarişin daxilindəki məhsullar (1 sifarişin çoxlu məhsulu ola bilər)
    public function items()
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }

    // Sifarişi verən qeydiyyatlı istifadəçi (Giriş edibsə)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Sifarişin aid olduğu masa məlumatı
    public function table()
    {
        return $this->belongsTo(Table::class, 'table_id', 'id');
    }
}