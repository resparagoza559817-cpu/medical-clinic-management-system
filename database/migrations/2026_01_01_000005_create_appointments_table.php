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
    Schema::create('appointments', function (Blueprint $table) {
        $table->id();
        $table->foreignId('patient_id')->constrained()->onDelete('cascade');
        $table->foreignId('doctor_id')->constrained()->onDelete('cascade');
        $table->dateTime('appointment_time');
        $table->decimal('base_fee', 10, 2);
        $table->decimal('additional_charges', 10, 2)->default(0);
        $table->decimal('total_fee', 10, 2);
        $table->enum('status', ['Pending', 'Confirmed', 'Ongoing', 'Completed', 'Cancelled'])->default('Pending');
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
