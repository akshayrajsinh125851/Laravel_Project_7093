<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Problem extends Model
{
    use HasFactory;

    protected $fillable = ['contest_id', 'title', 'statement', 'sample_input',
                           'sample_output', 'difficulty', 'points'];

    public function contest()
    {
        return $this->belongsTo(Contest::class);
    }

    public function submissions()
    {
        return $this->hasMany(Submission::class);
    }

    public function scopeSearch($query, ?string $term)
    {
        return $term
            ? $query->where(fn ($q) => $q->where('title', 'like', "%{$term}%")
                                          ->orWhere('statement', 'like', "%{$term}%"))
            : $query;
    }
}
