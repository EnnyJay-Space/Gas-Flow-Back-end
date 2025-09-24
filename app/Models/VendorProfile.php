<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VendorProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'business_name',
        'business_address',
        'latitude',
        'longitude',
        'is_verified',
        'verification_documents',
        'operating_hours',
        'delivery_radius',
        'average_rating',
        'total_orders',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
        'verification_documents' => 'array',
        'operating_hours' => 'array',
        'average_rating' => 'float',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}
