<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CclLeader extends Model
{
    use HasFactory;

    protected $table = 'ccl_leaders';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'campus',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function disciples(): HasMany
    {
        return $this->hasMany(Discipleship::class, 'ccl_leader_id');
    }
}