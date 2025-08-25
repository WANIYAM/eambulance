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
    Schema::table('ambulances', function (Blueprint $table) {
        $table->string('type')->after('vehicle_number'); // e.g., ICU, Cardiac
        $table->string('image')->nullable()->after('cost'); // store image path
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ambulances', function (Blueprint $table) {
            //
        });
    }
};
