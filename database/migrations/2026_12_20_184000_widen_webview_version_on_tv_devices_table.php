<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('tv_devices') && Schema::hasColumn('tv_devices', 'webview_version')) {
            Schema::table('tv_devices', function (Blueprint $table) {
                $table->string('webview_version', 255)->nullable()->change();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('tv_devices') && Schema::hasColumn('tv_devices', 'webview_version')) {
            Schema::table('tv_devices', function (Blueprint $table) {
                $table->string('webview_version', 40)->nullable()->change();
            });
        }
    }
};
