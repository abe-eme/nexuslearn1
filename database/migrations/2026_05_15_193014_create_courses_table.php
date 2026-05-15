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
        Schema::create('courses', function (Blueprint $table) {
    $table->id();
    
    // 👨‍🏫 Relationship link: Connects this course to a specific user id.
    // constrained() automatically links it to the 'users' table.
    // onDelete('cascade') means if a teacher's account is completely deleted, their courses are removed too.
    $table->foreignId('user_id')->constrained()->onDelete('cascade'); 
    
    $table->string('title');
    $table->text('description')->nullable(); // nullable means this field can be left blank if needed
    
    // 📊 Course Lifecycle States: Default state is 'draft' when a teacher is working on it.
    // Allowed state strings: 'draft', 'pending', 'approved', 'rejected', 'suspended'
    $table->string('status')->default('draft'); 
    
    $table->timestamps(); // Automatically creates 'created_at' and 'updated_at' tracking columns

    // ⚡ INDEX: Speeds up dashboard queries when pulling and filtering courses by status
    $table->index('status');
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
