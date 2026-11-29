
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ccl_sessions', function (Blueprint $table) {
            $table->id();

            // The disciple attending the CCL session
            $table->foreignId('discipleship_id')
                ->constrained('discipleship')
                ->cascadeOnDelete();

            // CCL lesson being studied (1 to 10)
            $table->unsignedTinyInteger('lesson_number');

            // Actual date of the meeting
            $table->date('session_date');

            // Only actual conducted meetings count as sessions
            $table->boolean('session_conducted')->default(true);

            // Whether the disciple completed the lesson
            $table->boolean('lesson_completed')->default(false);

            // Approval workflow for lesson completion
            // not_required, pending, approved, rejected
            $table->string('approval_status', 20)->default('not_required');

            $table->foreignId('submitted_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('reviewed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('reviewed_at')->nullable();

            $table->text('rejection_reason')->nullable();

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index([
                'discipleship_id',
                'lesson_number',
                'approval_status'
            ]);

            $table->index('session_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ccl_sessions');
    }
};
