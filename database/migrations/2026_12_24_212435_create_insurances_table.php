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
        Schema::create('insurances', function (Blueprint $table) {
            $table->id();
            $table->string('insurance_code');
            $table->string('discount_percentage');
            $table->string('company_rate');
            $table->boolean('status');
            $table->timestamps();
        });

        // To Create insurance's translations table in database
        Schema::create('insurance_translations', function (Blueprint $table) {
            $table->id();
            $table->string('locale')->index();
            $table->string('name');
            $table->string('notes')->nullable();
            $table->foreignId('insurance_id')->constrained('insurances')->cascadeOnDelete();

            $table->unique(['insurance_id', 'locale']);
            $table->unique(['name', 'locale']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('insurances');
        Schema::dropIfExists('insurance_translations');
    }
};
