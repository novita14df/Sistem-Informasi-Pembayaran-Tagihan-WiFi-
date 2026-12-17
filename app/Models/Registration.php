<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    use HasFactory;

    protected $fillable = [
    'name',
    'whatsapp',
    'address',
    'package',
    'payment_method',
    'proof_of_payment',
    'status',
];
}