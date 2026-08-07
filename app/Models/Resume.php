<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Resume extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'summary',
        'education',
        'experience',
        'skills',
        'resume_file',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}