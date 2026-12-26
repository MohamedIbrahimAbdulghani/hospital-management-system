<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Creates the patients profile table linked to users.
     */
    public function up(): void
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();

            // Personal information (login data is in users)
            $table->string('national_id', 20)->unique()->nullable();
            $table->enum('gender', ['male', 'female'])->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('blood_type', 5)->nullable(); // A+, B-, etc.
            $table->string('marital_status')->nullable();
            $table->string('nationality')->nullable()->default('Egyptian');

            // Emergency contact
            $table->string('emergency_contact_name')->nullable();
            $table->string('emergency_contact_phone', 20)->nullable();
            $table->string('emergency_contact_relation')->nullable();

            // Medical
            $table->text('allergies')->nullable();
            $table->text('chronic_diseases')->nullable();

            $table->timestamps();
        });

        // Translated fields: name and address
        Schema::create('patient_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->string('locale')->index();
            $table->string('name');
            $table->string('city')->nullable();
            $table->string('address')->nullable();

            $table->unique(['patient_id', 'locale']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop the child table first
        Schema::dropIfExists('patient_translations');
        Schema::dropIfExists('patients');
    }
};
