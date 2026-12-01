<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('general_settings', function (Blueprint $table) {
            $table->unsignedInteger('visitor_request_limit')->default(60)->after('paginate_number');
            $table->unsignedInteger('visitor_time_minutes')->default(1)->after('visitor_request_limit');
            $table->unsignedInteger('visitor_lock_minutes')->default(1)->after('visitor_time_minutes');
        });
    }

    public function down(): void
    {
        Schema::table('general_settings', function (Blueprint $table) {
            $table->dropColumn(['visitor_request_limit', 'visitor_time_minutes', 'visitor_lock_minutes']);
        });
    }
};
