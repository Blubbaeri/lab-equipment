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
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // siapa yang menerima notifikasi (admin misalnya)
            $table->foreignId('borrowing_transaction_id')->constrained()->onDelete('cascade'); // relasi ke transaksi peminjaman
            $table->string('title');
            $table->text('message');
            $table->boolean('is_read')->default(false); // status baca
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};