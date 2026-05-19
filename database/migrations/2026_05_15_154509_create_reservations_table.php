<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            // İstifadəçi silinəndə rezervasiyaları qalsın (Analitika üçün önəmlidir), null ola bilsin
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('table_id')->constrained('tables')->onDelete('cascade');
            $table->string('customer_name');
            $table->string('customer_phone');
            $table->integer('guests_count'); // Model və Form ilə eyniləşdirildi
            $table->date('reservation_date'); 
            $table->time('reservation_time'); 
            // Statuslar verilənlər bazası standartına gətirildi
            $table->enum('status', ['pending', 'confirmed', 'rejected'])->default('pending');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};