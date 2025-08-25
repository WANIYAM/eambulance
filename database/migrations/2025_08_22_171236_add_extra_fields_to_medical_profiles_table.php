<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('medical_profiles', function (Blueprint $table) {
            $table->integer('age')->nullable()->after('user_id');
            $table->string('gender', 10)->nullable()->after('age');
            $table->string('emergency_contact', 255)->nullable()->after('medications');
        });
    }

    public function down()
    {
        Schema::table('medical_profiles', function (Blueprint $table) {
            $table->dropColumn(['age', 'gender', 'emergency_contact']);
        });
    }
};
