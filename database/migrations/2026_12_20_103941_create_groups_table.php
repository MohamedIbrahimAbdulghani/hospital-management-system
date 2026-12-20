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
        Schema::create('groups', function (Blueprint $table) {
            $table->id();
            $table->decimal('total_before_discount', 8, 2);
            $table->decimal('discount_value', 8, 2);
            $table->decimal('total_after_discount', 8, 2);
            $table->decimal('tax_rate', 8, 2);
            $table->decimal('total_with_tax', 8, 2);
            $table->timestamps();
        });

        // To Create groups's translations table in database
        Schema::create('group_translations', function (Blueprint $table) {
            $table->id();
            $table->string('locale')->index();
            $table->string('name');
            $table->text('notes')->nullable();
            $table->foreignId('group_id')->constrained('groups')->cascadeOnDelete();

            $table->unique(['group_id', 'locale']);
            $table->unique(['locale', 'name']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('group_translations');
        Schema::dropIfExists('groups');
    }
};
