<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contest extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'description', 'start_time', 'end_time'];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];

    public function problems()
    {
        return $this->hasMany(Problem::class);
    }

    public function participants()
    {
        return $this->belongsToMany(Participant::class, 'contest_participant');
    }

    public function getStatusAttribute(): string
    {
        $now = now();
        if ($now->lt($this->start_time)) return 'Upcoming';
        if ($now->gt($this->end_time)) return 'Ended';
        return 'Running';
    }

    public function scopeSearch($query, ?string $term)
    {
        return $term
            ? $query->where(fn ($q) => $q->where('title', 'like', "%{$term}%")
                                          ->orWhere('description', 'like', "%{$term}%"))
            : $query;
    }
}
