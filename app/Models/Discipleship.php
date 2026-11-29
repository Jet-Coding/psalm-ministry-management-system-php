<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Discipleship extends Model
{
    use HasFactory;

    protected $table = 'discipleship';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'campus',
        'address',
        'ccl_leader_id',
    ];

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function cclSessions(): HasMany
    {
        return $this->hasMany(CclSession::class, 'discipleship_id');
    }

    public function cclLeader(): BelongsTo
    {
        return $this->belongsTo(CclLeader::class, 'ccl_leader_id');
    }
}