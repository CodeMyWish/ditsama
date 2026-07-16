<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('videotron_requests', function (Blueprint $table) {
            $table->enum('mode', ['single', 'playlist'])->default('single')->after('name');
            $table->string('name_2')->nullable()->after('mode');
            $table->string('name_3')->nullable()->after('name_2');
            $table->string('video_url_2')->nullable()->after('video_url');
            $table->string('video_url_3')->nullable()->after('video_url_2');
        });
    }

    public function down(): void
    {
        Schema::table('videotron_requests', function (Blueprint $table) {
            $table->dropColumn(['mode', 'name_2', 'name_3', 'video_url_2', 'video_url_3']);
        });
    }
};
