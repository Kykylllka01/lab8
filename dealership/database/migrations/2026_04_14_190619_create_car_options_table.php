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
        Schema::create('car_options', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('car_id');
            $table->unsignedBigInteger('feature_id');
            $table->decimal('installation_price', 10, 2)->nullable();
            $table->timestamps();

            $table->foreign('car_id')
                  ->references('car_id')
                  ->on('cars')
                  ->onDelete('cascade');
            
            $table->foreign('feature_id')
                  ->references('feature_id')
                  ->on('features')
                  ->onDelete('cascade');
            
            $table->index(['car_id', 'feature_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('car_options');
    }
};
