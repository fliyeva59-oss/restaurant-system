<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    // Massiv şəklində bazaya yazılmasına icazə verilən sütunlar
    protected $fillable = ['name', 'slug', 'image'];

    // Kateqoriyaya aid olan məhsulları qaytarır (HasMany Əlaqəsi)
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}