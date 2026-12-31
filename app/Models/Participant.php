<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Participant extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'name', 'email', 'college'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function contests()
    {
        return $this->belongsToMany(Contest::class, 'contest_participant');
    }

    public function submissions()
    {
        return $this->hasMany(Submission::class);
    }

    public function scopeSearch($query, ?string $term)
    {
        return $term
            ? $query->where(fn ($q) => $q->where('name', 'like', "%{$term}%")
                                          ->orWhere('email', 'like', "%{$term}%")
                                          ->orWhere('college', 'like', "%{$term}%"))
            : $query;
    }
}
