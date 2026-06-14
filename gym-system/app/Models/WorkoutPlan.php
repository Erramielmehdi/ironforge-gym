<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkoutPlan extends Model
{
    protected $fillable = ['name', 'level', 'description', 'schedule', 'duration_weeks', 'is_active'];

    protected $casts = ['schedule' => 'array', 'is_active' => 'boolean'];

    public function members()
    {
        return $this->belongsToMany(Member::class, 'member_workout_plans')
                    ->withPivot('assigned_date', 'end_date')
                    ->withTimestamps();
    }

    public function levelBadge(): string
    {
        return match ($this->level) {
            'beginner'     => 'success',
            'intermediate' => 'warning',
            'advanced'     => 'danger',
            default        => 'secondary',
        };
    }
}
