<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('doctor_specialty', 120)->nullable();
            $table->string('doctor_photo_path')->nullable();
            $table->boolean('doctor_is_active')->default(true);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn(['doctor_specialty', 'doctor_photo_path', 'doctor_is_active']);
        });
    }
};
