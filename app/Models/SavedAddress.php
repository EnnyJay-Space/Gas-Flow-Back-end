<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SavedAddress extends Model
{
    use HasFactory;

    protected $fillable = [
        "customer_id",
        "label",
        "address_line1",
        "address_line2",
        "city",
        "state",
        "postal_code",
        "country",
        "latitude",
        "longitude",
        "is_default",
    ];

    protected $casts = [
        "is_default" => "boolean",
    ];

    public function customerProfile()
    {
        return $this->belongsTo(CustomerProfile::class);
    }
}
