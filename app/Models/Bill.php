<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bill extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'month',
        'amount',
        'status',
        'payment_method'
    ];

    // Relasi ke Model Registration (atau Customer)
    public function customer()
    {
        return $this->belongsTo(Registration::class, 'customer_id');
    }
}