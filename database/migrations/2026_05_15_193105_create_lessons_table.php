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
        Schema::create('lessons', function (Blueprint $table) {
    $table->id();
    
    // 📚 Relationship link: Connects this lesson directly to its parent course.
    $table->foreignId('course_id')->constrained()->onDelete('cascade');
    
    $table->string('title');
    
    // 🌍 LOW-BANDWIDTH FOCUS: This longText column holds your markdown and study notes.
    // Text payloads consume up to 95% less cellular data than streaming videos.
    $table->longText('text_content'); 
    
    // 🎙️ Audio/Video paths: Optional elements for recorded clips (compressed via frontend)
    $table->string('audio_url')->nullable(); 
    $table->string('video_url')->nullable(); 
    
    // 🔢 The Progression Rule Indicator: Holds an integer sequence mapping (e.g., 1, 2, 3...)
    // This column dictates the exact order of learning material.
    $table->integer('sort_order'); 
    
    $table->timestamps();

    // 🔒 THE RIGID SEQUENTIAL GATEKEEPER: This composite unique rule prevents a single course 
    // from having two lessons assigned to the exact same sequence slot.
    $table->unique(['course_id', 'sort_order']);
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lessons');
    }
};
