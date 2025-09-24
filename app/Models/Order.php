<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        "order_number",
        "customer_id",
        "vendor_id",
        "delivery_address",
        "delivery_latitude",
        "delivery_longitude",
        "order_status",
        "subtotal",
        "delivery_fee",
        "tax_amount",
        "total_amount",
        "payment_status",
        "payment_method",
        "special_instructions",
        "estimated_delivery_time",
        "actual_delivery_time",
    ];

    protected $casts = [
        "estimated_delivery_time" => "datetime",
        "actual_delivery_time" => "datetime",
    ];

    public function customerProfile()
    {
        return $this->belongsTo(CustomerProfile::class, "customer_id");
    }

    public function vendorProfile()
    {
        return $this->belongsTo(VendorProfile::class, "vendor_id");
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function review()
    {
        return $this->hasOne(Review::class);
    }

    public function deliveryTracking()
    {
        return $this->hasMany(DeliveryTracking::class);
    }
}
