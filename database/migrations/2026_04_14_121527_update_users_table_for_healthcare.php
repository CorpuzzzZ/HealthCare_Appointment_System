<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            
            // Drop 'name' column if it still exists (default Breeze column)
            if (Schema::hasColumn('users', 'name')) {
                $table->dropColumn('name');
            }

            // Add first_name if it doesn't exist
            if (!Schema::hasColumn('users', 'first_name')) {
                $table->string('first_name');
            }

            // Add middle_name if it doesn't exist
            if (!Schema::hasColumn('users', 'middle_name')) {
                $table->string('middle_name')->nullable();
            }

            // Add last_name if it doesn't exist
            if (!Schema::hasColumn('users', 'last_name')) {
                $table->string('last_name');
            }

            // Add role if it doesn't exist
            if (!Schema::hasColumn('users', 'role')) {
                $table->enum('role', ['patient', 'doctor'])->default('patient');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['first_name', 'middle_name', 'last_name', 'role']);
            
            // Optional: restore original name column
            if (!Schema::hasColumn('users', 'name')) {
                $table->string('name')->nullable();
            }
        });
    }
};