<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('discipleship', function (Blueprint $table) {
            if (!Schema::hasColumn('discipleship', 'name')) {
                $table->string('name')->after('id');
            }

            if (!Schema::hasColumn('discipleship', 'email')) {
                $table->string('email')->unique()->after('name');
            }

            if (!Schema::hasColumn('discipleship', 'phone')) {
                $table->string('phone')->nullable()->after('email');
            }

            if (!Schema::hasColumn('discipleship', 'campus')) {
                $table->string('campus')->nullable()->after('phone');
            }

            if (!Schema::hasColumn('discipleship', 'address')) {
                $table->text('address')->nullable()->after('campus');
            }
        });
    }

    public function down(): void
    {
        Schema::table('discipleship', function (Blueprint $table) {
            if (Schema::hasColumn('discipleship', 'email')) {
                $table->dropUnique(['email']);
            }

            $columns = ['name', 'email', 'phone', 'campus', 'address'];

            foreach ($columns as $column) {
                if (Schema::hasColumn('discipleship', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
