<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BorrowingTransactionItem extends Model
{
    use HasFactory;

    public $timestamps = false; // karena hanya ada created_at
    protected $table = 'borrowing_transaction_items';

    protected $fillable = ['transaction_id', 'equipment_id', 'quantity'];

    protected $dates = ['created_at'];

    public function transaction()
    {
        return $this->belongsTo(BorrowingTransaction::class, 'transaction_id');
    }

    public function equipment()
    {
        return $this->belongsTo(Equipment::class);
    }
}