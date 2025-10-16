<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class BorrowingTransaction extends Model
{
    use HasFactory;


    protected $fillable = [
        'token', // Tambahkan atribut token
        'user_id', 'status', 'qr_code_token', 'qr_code_expires_at',
        'borrowed_at', 'returned_at',
        'admin_confirm_borrow_id', 'admin_confirm_return_id',
        'admin_confirm_borrow_at', 'admin_confirm_return_at', 'notes',
    ];
    protected $table = 'borrowing_transactions';

      // Auto-generate or update token when creating or updating
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->token = Str::uuid();
        });

        static::updating(function ($model) {
            // regenerate token if status still BOOKING
            if ($model->status === 'BOOKING') {
                $id = 'trx_' . (string) Str::uuid();
                $model->token = $id;
                $model->qr_code_token = $id;
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function adminConfirmBorrow()
    {
        return $this->belongsTo(User::class, 'admin_confirm_borrow_id');
    }

    public function adminConfirmReturn()
    {
        return $this->belongsTo(User::class, 'admin_confirm_return_id');
    }

    public function items()
    {
        return $this->hasMany(BorrowingTransactionItem::class, 'transaction_id');
    }
}
