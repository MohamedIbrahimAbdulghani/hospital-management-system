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
        Schema::create('ambulances', function (Blueprint $table) {
            $table->id();
            $table->string('car_number')->unique();
            $table->string('car_year_model');
            $table->string('car_type')->default('owned');    // owned, rented
            $table->boolean('status')->default(true);
            $table->timestamps();
        });

        // To Create ambulance's translations table in database
        Schema::create('ambulance_translations', function (Blueprint $table) {
            $table->id();
            $table->string('locale')->index();
            $table->string('car_model');
            $table->text('notes')->nullable();
            $table->foreignId('ambulance_id')->constrained('ambulances')->cascadeOnDelete();

            $table->unique(['ambulance_id', 'locale']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    Schema::dropIfExists('ambulance_translations');
    Schema::dropIfExists('ambulances');
    }
};
