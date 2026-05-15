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
       Schema::create('lesson_student', function (Blueprint $table) {
    $table->id();
    
    // 👤 Connects directly to the student's user profile ID
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    
    // 📖 Connects directly to the specific lesson completed
    $table->foreignId('lesson_id')->constrained()->onDelete('cascade');
    
    // 🟢 True/False flag mapping completion status
    $table->boolean('is_completed')->default(true);
    
    // Tracking time data for certificates and grading logs
    $table->timestamp('completed_at')->useCurrent();
    $table->timestamps();

    // 🔒 CORE SECURITY CONTROLLER: This unique restriction prevents a student 
    // from duplicating completion logs for the exact same lesson record.
    $table->unique(['user_id', 'lesson_id']);
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lesson_student');
    }
};
