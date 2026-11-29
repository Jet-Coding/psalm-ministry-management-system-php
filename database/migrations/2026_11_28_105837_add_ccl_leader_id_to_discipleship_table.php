<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('discipleship', function (Blueprint $table) {
            $table->foreignId('ccl_leader_id')
                ->nullable()
                ->after('campus')
                ->constrained('ccl_leaders')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('discipleship', function (Blueprint $table) {
            $table->dropForeign(['ccl_leader_id']);
            $table->dropColumn('ccl_leader_id');
        });
    }
};