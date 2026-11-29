
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('campuses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('district_id')
                ->constrained('districts')
                ->restrictOnDelete();

            $table->string('campus_name');
            $table->string('location')->nullable();
            $table->string('status')->default('active');
            $table->timestamps();

            $table->unique(['district_id', 'campus_name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campuses');
    }
};
