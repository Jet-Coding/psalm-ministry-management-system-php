
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('monthly_targets', function (Blueprint $table) {
            $table->id();

            $table->unsignedSmallInteger('year');
            $table->unsignedTinyInteger('month');

            // central, district, or campus
            $table->string('scope_type', 20);
            
            // 0 for central; district_id or campus_id otherwise
            $table->unsignedBigInteger('scope_id')->default(0);

            // Five official ministry indicators
            $table->unsignedInteger('evangelistic_contacts')->nullable();
            $table->unsignedInteger('spiritual_interest')->nullable();
            $table->unsignedInteger('enrolled')->nullable();
            $table->unsignedInteger('decision')->nullable();
            $table->unsignedInteger('graduates')->nullable();

            $table->timestamps();

            // One target record per month, year, and scope
            $table->unique(
                ['year', 'month', 'scope_type', 'scope_id'],
                'monthly_targets_scope_unique'
            );

            $table->index(['year', 'scope_type', 'scope_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('monthly_targets');
    }
};
