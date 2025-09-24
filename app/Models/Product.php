<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        "vendor_id",
        "name",
        "description",
        "price",
        "stock_quantity",
        "unit",
        "category",
        "image_url",
        "is_active",
    ];

    protected $casts = [
        "is_active" => "boolean",
    ];

    public function vendorProfile()
    {
        return $this->belongsTo(VendorProfile::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
