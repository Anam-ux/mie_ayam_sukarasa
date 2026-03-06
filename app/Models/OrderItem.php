<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    // Kolom yang boleh diisi (PENTING!)
    protected $fillable = [
        'order_id', 
        'menu_id', 
        'quantity', 
        'subtotal'
    ];

    /**
     * Relasi balik ke Order
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Relasi ke Menu (Item ini merujuk ke menu yang mana)
     */
    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }
}