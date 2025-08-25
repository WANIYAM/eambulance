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
    Schema::create('ambulances', function (Blueprint $table) {
        $table->id();
        $table->string('vehicle_number')->unique();
        $table->enum('equipment_level', ['basic', 'advanced']);
        $table->enum('current_status', ['available', 'on_call', 'maintenance'])->default('available');
        $table->decimal('cost', 10, 2)->nullable(); // Admin sets ambulance cost
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ambulances');
    }
};
