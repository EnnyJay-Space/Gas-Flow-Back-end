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
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId("order_id")->constrained("orders")->onDelete("cascade");
            $table->foreignId("customer_id")->constrained("customer_profiles")->onDelete("cascade");
            $table->foreignId("vendor_id")->constrained("vendor_profiles")->onDelete("cascade");
            $table->integer("rating")->check("rating >= 1 AND rating <= 5");
            $table->text("comment")->nullable();
            $table->boolean("is_verified")->default(false);
            $table->integer("helpful_votes")->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
