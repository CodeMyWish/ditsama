<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('videotron_requests', function (Blueprint $table) {
            $table->text('running_text')->nullable()->after('video_url');
            $table->text('running_text_2')->nullable()->after('video_url_2');
            $table->text('running_text_3')->nullable()->after('video_url_3');
        });
    }

    public function down(): void
    {
        Schema::table('videotron_requests', function (Blueprint $table) {
            $table->dropColumn(['running_text', 'running_text_2', 'running_text_3']);
        });
    }
};
