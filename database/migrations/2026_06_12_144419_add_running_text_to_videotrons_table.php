<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('videotrons', function (Blueprint $table) {
            $table->text('running_text')->nullable()->after('video_url');
        });
    }

    public function down(): void
    {
        Schema::table('videotrons', function (Blueprint $table) {
            $table->dropColumn('running_text');
        });
    }
};
