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
        Schema::create('videotrons', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('video_url')->nullable();
            $table->string('status')->default('offline');
            $table->enum('mode', ['single', 'playlist'])->default('single');
            $table->boolean('is_active')->default(false);
            $table->unsignedTinyInteger('playlist_order')->nullable();
            $table->datetime('start_at')->nullable();
            $table->datetime('end_at')->nullable();
            $table->datetime('last_ping')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('videotrons');
    }
};
