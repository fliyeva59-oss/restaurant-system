<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->unsignedBigInteger('table_id')->nullable(); 
            
            $table->string('customer_name');
            $table->string('customer_phone');
            $table->string('delivery_type'); // table, delivery, pickup
            
            // 🌟 ÖDƏNİŞ SÜTUNLARI BURA BİRLƏŞDİRİLDİ:
            // Ödəniş növü: cash (nağd), terminal (masada kartla), online (onlayn kartla)
            $table->string('payment_method')->default('cash');
            // Ödəniş statusu: pending (gözlənilir), paid (ödənilib), failed (uğursuz)
            $table->string('payment_status')->default('pending');
            
            $table->text('delivery_details')->nullable();
            $table->decimal('total_price', 8, 2);
            $table->string('status')->default('pending'); // pending, preparing, completed, cancelled
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};