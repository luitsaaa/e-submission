<?php
// app/Models/Submission.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Submission extends Model
{
    use HasFactory;

    protected $fillable = [
        'assignment_id',
        'student_id',
        'file_path',
        'file_name',
        'submitted_at',
        'score',
        'feedback',
        'status',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
    ];

    // Relationships
    public function assignment()
    {
        return $this->belongsTo(Assignment::class);
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    // Helper methods
    public function isLate()
    {
        return $this->submitted_at->isAfter($this->assignment->deadline);
    }

    public function getFileUrl()
    {
        return Storage::url($this->file_path);
    }

    public function getFileSize()
    {
        try {
            if (Storage::exists($this->file_path)) {
                return Storage::size($this->file_path);
            }
            return 0;
        } catch (\Exception $e) {
            return 0;
        }
    }

    public function getFormattedFileSize()
    {
        try {
            $bytes = $this->getFileSize();
            
            if ($bytes == 0) {
                return 'File tidak ditemukan';
            }
            
            $units = ['B', 'KB', 'MB', 'GB'];
            
            for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
                $bytes /= 1024;
            }
            
            return round($bytes, 2) . ' ' . $units[$i];
        } catch (\Exception $e) {
            return 'Unknown';
        }
    }
    
    public function fileExists()
    {
        try {
            return Storage::exists($this->file_path);
        } catch (\Exception $e) {
            return false;
        }
    }

    public function deleteFile()
    {
        if (Storage::exists($this->file_path)) {
            Storage::delete($this->file_path);
        }
    }
}