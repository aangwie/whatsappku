<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'price',
        'message_limit',
        'device_limit',
        'payment_link',
        'billing_cycle',
        'payment_methods',
        'qris_image',
        'features',
        'bank_accounts',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'features' => 'array',
        'bank_accounts' => 'array',
        'payment_methods' => 'array',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }
}
