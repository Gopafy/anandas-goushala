<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gallery_items', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('type', ['image', 'video', 'youtube'])->default('image');
            $table->string('file_path')->nullable();      // local file path
            $table->string('thumbnail')->nullable();      // thumbnail path
            $table->string('youtube_url')->nullable();    // YouTube URL
            $table->string('youtube_id')->nullable();     // extracted video ID
            $table->string('album')->nullable();
            $table->string('category')->nullable();
            $table->boolean('is_visible')->default(true);
            $table->integer('sort_order')->default(0);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gallery_items');
    }
};
