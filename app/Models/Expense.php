<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    // Pastikan kolom ini sesuai dengan tabel 'expenses' di database kamu
    protected $fillable = ['description', 'amount', 'date'];
}