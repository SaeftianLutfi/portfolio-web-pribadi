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
        Schema::create('cv_profile_certificates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cv_profile_id')
                ->constrained('cv_profiles')
                ->cascadeOnDelete();
            $table->foreignId('certificate_id')
                ->constrained('certificates')
                ->cascadeOnDelete();
            $table->integer('sort_order');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cv_profile_certificates');
    }
};
