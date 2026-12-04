<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasIndex(
            'activity_log',
            'idx_activity_causer_created'
        )) {
            Schema::table('activity_log', function (Blueprint $table) {
                $table->index(
                    ['causer_type', 'causer_id', 'created_at'],
                    'idx_activity_causer_created'
                );
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasIndex(
            'activity_log',
            'idx_activity_causer_created'
        )) {
            Schema::table('activity_log', function (Blueprint $table) {
                $table->dropIndex('idx_activity_causer_created');
            });
        }
    }
};