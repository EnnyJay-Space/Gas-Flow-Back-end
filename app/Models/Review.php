<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        "order_id",
        "customer_id",
        "vendor_id",
        "rating",
        "comment",
        "is_verified",
        "helpful_votes",
    ];

    protected $casts = [
        "is_verified" => "boolean",
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function customerProfile()
    {
        return $this->belongsTo(CustomerProfile::class, "customer_id");
    }

    public function vendorProfile()
    {
        return $this->belongsTo(VendorProfile::class, "vendor_id");
    }
}
