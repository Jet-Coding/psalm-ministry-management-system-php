<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CclSession extends Model
{
    use HasFactory;

    protected $table = 'ccl_sessions';

    protected $fillable = [
        'discipleship_id',
        'lesson_number',
        'session_date',
        'session_conducted',
        'lesson_completed',
        'approval_status',
        'submitted_by',
        'reviewed_by',
        'reviewed_at',
        'rejection_reason',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'session_date' => 'date',
            'session_conducted' => 'boolean',
            'lesson_completed' => 'boolean',
            'reviewed_at' => 'datetime',
        ];
    }

    public function disciple(): BelongsTo
    {
        return $this->belongsTo(Discipleship::class, 'discipleship_id');
    }

    public function submitter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
