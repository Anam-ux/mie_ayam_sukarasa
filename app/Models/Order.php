<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    // Kolom yang boleh diisi secara massal (PENTING!)
    protected $fillable = [
        'user_id', 
        'table_number', 
        'total_price', 
        'status', 
        'payment_method'
    ];

    /**
     * Relasi ke OrderItem (Satu Order memiliki banyak Item/Menu)
     */
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Relasi ke User (Siapa kasir yang melayani)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}