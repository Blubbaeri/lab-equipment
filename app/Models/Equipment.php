<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Equipment extends Model
{
    use HasFactory;

    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';


    protected $fillable = [
       'id', 'image_url', 'name', 'description', 'category_id', 'location_id',
        'quantity_total', 'quantity_available',
        'image_url', 'status',
    ];
    protected $table = 'equipments';

    public function category()
    {
        return $this->belongsTo(EquipmentCategory::class, 'category_id');
    }

    public function location()
    {
        return $this->belongsTo(EquipmentLocation::class, 'location_id');
    }

    public function borrowingItems()
    {
        return $this->hasMany(BorrowingTransactionItem::class);
    }
}
