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
        Schema::create('ai_predictions', function (Blueprint $table) {
            $table->id();
            $table->string("model_type", 50);
            $table->string("target_type", 50);
            $table->bigInteger("target_id")->nullable();
            $table->json("input_data");
            $table->json("prediction_data");
            $table->decimal("confidence_score", 5, 4)->nullable();
            $table->string("model_version", 50)->nullable();
            $table->boolean("is_active")->default(true);
            $table->timestamp("expires_at")->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ai_predictions');
    }
};
