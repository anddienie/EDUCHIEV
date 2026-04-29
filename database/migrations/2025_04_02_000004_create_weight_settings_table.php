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
        Schema::create('weight_settings', function (Blueprint $table) {
            $table->id();
            $table->integer('academic_weight')->default(50); // Percentage weight for academic
            $table->integer('non_academic_weight')->default(50); // Percentage weight for non-academic
            $table->foreignId('updated_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('weight_settings');
    }
};
