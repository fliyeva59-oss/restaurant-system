<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            // Xəta olmasın deyə orders cədvəlinə xarici açar bağlayırıq
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            
            // Sənin menyu cədvəlinin adı 'products' olduğu üçün bura product_id yazırıq
            $table->foreignId('product_id')->constrained()->onDelete('cascade'); 
            
            $table->integer('quantity');
            $table->decimal('price', 8, 2); // Sifariş anındakı qiymət
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};