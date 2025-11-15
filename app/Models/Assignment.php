<?php
// app/Models/Assignment.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    use HasFactory;

    protected $fillable = [
        'subject_id',
        'title',
        'description',
        'deadline',
        'max_score',
        'is_active',
    ];

    protected $casts = [
        'deadline' => 'datetime',
        'is_active' => 'boolean',
    ];

    // Relationships
    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function submissions()
    {
        return $this->hasMany(Submission::class);
    }

    // Helper methods
    public function isOverdue()
    {
        return now()->isAfter($this->deadline);
    }

    public function daysUntilDeadline()
    {
        return now()->diffInDays($this->deadline, false);
    }

    public function submissionCount()
    {
        return $this->submissions()->count();
    }

    public function gradedCount()
    {
        return $this->submissions()->where('status', 'graded')->count();
    }
}