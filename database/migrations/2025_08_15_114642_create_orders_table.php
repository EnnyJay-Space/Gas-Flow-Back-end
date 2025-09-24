<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string("order_number", 50)->unique();
            $table->foreignId("customer_id")->constrained("customer_profiles")->onDelete("cascade");
            $table->foreignId("vendor_id")->constrained("vendor_profiles")->onDelete("cascade");
            $table->text("delivery_address");
            $table->decimal("delivery_latitude", 10, 8);
            $table->decimal("delivery_longitude", 11, 8);
            $table->enum("order_status", ["pending", "accepted", "preparing", "in_transit", "delivered", "cancelled"]);
            $table->decimal("subtotal", 10, 2);
            $table->decimal("delivery_fee", 10, 2)->default(0.00);
            $table->decimal("tax_amount", 10, 2)->default(0.00);
            $table->decimal("total_amount", 10, 2);
            $table->enum("payment_status", ["pending", "paid", "failed", "refunded"]);
            $table->string("payment_method", 50)->nullable();
            $table->text("special_instructions")->nullable();
            $table->timestamp("estimated_delivery_time")->nullable();
            $table->timestamp("actual_delivery_time")->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
