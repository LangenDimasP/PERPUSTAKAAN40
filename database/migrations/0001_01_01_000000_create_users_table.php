<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->rememberToken();
            $table->enum('role', ['admin', 'teacher', 'student', 'librarian']);
            $table->enum('class', ['X', 'XI', 'XII'])->nullable();
            $table->enum('major', ['RPL', 'DKV 1', 'DKV 2', 'MP', 'BR', 'AK'])->nullable();
            $table->string('nisn')->nullable();
            $table->boolean('is_sanctioned')->default(0);
            $table->string('id_card_image')->nullable();
            $table->boolean('is_verified')->default(0)->nullable();
            $table->string('nim_nip')->nullable();
            $table->string('profile_photo')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};