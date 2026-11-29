
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('annual_targets', function (Blueprint $table) {
            $table->id();

            $table->unsignedSmallInteger('year');

            // central, district, or campus
            $table->string('scope_type', 20);

            // 0 for central; district_id or campus_id otherwise
            $table->unsignedBigInteger('scope_id')->default(0);

            // Optional annual overrides
            $table->unsignedInteger('evangelistic_contacts')->nullable();
            $table->unsignedInteger('spiritual_interest')->nullable();
            $table->unsignedInteger('enrolled')->nullable();
            $table->unsignedInteger('decision')->nullable();
            $table->unsignedInteger('graduates')->nullable();

            $table->timestamps();

            // One annual override record per year and scope
            $table->unique(
                ['year', 'scope_type', 'scope_id'],
                'annual_targets_scope_unique'
            );

            $table->index(['year', 'scope_type', 'scope_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('annual_targets');
    }
};
