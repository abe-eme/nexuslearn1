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
Schema::create('users', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('email')->unique();
    $table->string('password');
    
    // 👔 Define the user's operational role. Default is 'student'.
    // Allowed operational strings: 'admin', 'teacher', 'student'
    $table->string('role')->default('student'); 
    
    // 🔒 Define the user's account lifecycle state. Default is 'pending'.
    // Allowed state strings: 'pending', 'active', 'suspended'
    $table->string('status')->default('pending'); 
    
    // 🌍 Low-Bandwidth Controller Toggle switch. 
    // false = standard rich interface | true = lightweight text-first mode
    $table->boolean('data_saver_mode')->default(false); 
    
    $table->rememberToken();
    $table->timestamps();

    // ⚡ CRITICAL INDEX: Instructs MySQL to bundle email and status paths together 
    // for blazing fast lookup performance when checking credentials during login.
    $table->index(['email', 'status']);
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
