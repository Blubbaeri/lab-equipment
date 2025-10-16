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
        Schema::create('borrowing_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('token')->nullable()->unique();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->enum('status', ['BOOKING', 'SEDANG_DIPINJAM', 'SELESAI', 'DITOLAK'])->default('BOOKING');
            $table->string('qr_code_token')->unique();
            $table->timestamp('qr_code_expires_at');
            $table->timestamp('borrowed_at')->nullable();
            $table->timestamp('returned_at')->nullable();
            $table->foreignId('admin_confirm_borrow_id')->nullable()
        ->constrained('users')
        ->onDelete('set null');
            $table->foreignId('admin_confirm_return_id')->nullable()
        ->constrained('users')
        ->onDelete('set null');
            $table->timestamp('admin_confirm_borrow_at')->nullable()
        ->constrained('users')
        ->onDelete('set null');
            $table->timestamp('admin_confirm_return_at')->nullable()
        ->constrained('users')
        ->onDelete('set null');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
