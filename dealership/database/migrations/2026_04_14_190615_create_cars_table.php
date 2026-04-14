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
        Schema::create('cars', function (Blueprint $table) {
            $table->id('car_id');
            $table->unsignedBigInteger('brand_id');
            $table->string('model');
            $table->integer('manufacture_year');
            $table->decimal('price', 10, 2);
            $table->string('foto')->nullable();
            $table->timestamps();

            $table->foreign('brand_id')
                  ->references('brand_id')
                  ->on('brands')
                  ->onDelete('cascade');
            
            $table->index('brand_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
