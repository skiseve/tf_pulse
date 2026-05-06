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
        Schema::create('activity_templates', function (Blueprint $table) {
            $table->id();
            $table->string('activity_name'); // From your Excel "Activity" column

            // The 13 Categories (System Admin, Network Infrastructure, etc.)
            $table->string('section_name');

            // How often it should repeat
            $table->enum('period', ['Daily', 'Weekly', 'Monthly', 'Quarterly', 'Bi-Annually', 'Annually', 'Projects']);

            // This stores "Tuesday", "Week 1", etc.
            $table->string('scheduled_time')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_templates');
    }
};
