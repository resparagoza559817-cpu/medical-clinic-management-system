<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            // This changes the column from ENUM to a standard string
            $table->string('status')->change();
        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            // No need to revert for a deadline, but standard practice:
            $table->enum('status', ['Pending', 'Confirmed', 'Ongoing', 'Completed', 'Cancelled'])->change();
        });
    }
};