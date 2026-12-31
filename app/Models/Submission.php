<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    use HasFactory;

    public const STATUSES = ['Pending', 'Accepted', 'Wrong Answer', 'Time Limit Exceeded', 'Runtime Error'];
    public const LANGUAGES = ['Python', 'C++', 'Java', 'JavaScript'];

    protected $fillable = ['participant_id', 'problem_id', 'language', 'code', 'status', 'score'];

    public function participant()
    {
        return $this->belongsTo(Participant::class);
    }

    public function problem()
    {
        return $this->belongsTo(Problem::class);
    }
}
