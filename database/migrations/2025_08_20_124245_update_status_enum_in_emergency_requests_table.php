<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
{
    DB::statement("ALTER TABLE emergency_requests MODIFY status ENUM('pending','assigned','in_progress','completed','cancelled') DEFAULT 'pending'");
}

public function down(): void
{
    DB::statement("ALTER TABLE emergency_requests MODIFY status ENUM('pending','assigned','completed') DEFAULT 'pending'");
}

};
