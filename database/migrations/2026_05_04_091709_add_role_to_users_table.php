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
        Schema::table('users', function (Blueprint $table) {
            // 'admin' or 'user'
            $table->string('role')->default('user');

            // e.g., 'SICTO[N]', 'ICTO[E]' - These are the 'Assigned To' labels from your sheet
            $table->string('staff_code')->unique()->nullable();

            // e.g., 'Systems Team', 'Network Team' - The 'Actors' from your sheet
            $table->string('team')->nullable();

            // e.g., 'System Administration', 'User Support' - The 'Sections' from your sheet
            $table->string('section')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
