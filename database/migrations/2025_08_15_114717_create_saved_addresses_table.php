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
        Schema::create('saved_addresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId("customer_id")->constrained("customer_profiles")->onDelete("cascade");
            $table->string("label", 100)->nullable();
            $table->string("address_line1");
            $table->string("address_line2")->nullable();
            $table->string("city", 100);
            $table->string("state", 100);
            $table->string("postal_code", 20)->nullable();
            $table->string("country", 100);
            $table->decimal("latitude", 10, 8);
            $table->decimal("longitude", 11, 8);
            $table->boolean("is_default")->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('saved_addresses');
    }
};
