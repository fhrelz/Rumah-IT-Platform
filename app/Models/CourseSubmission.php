<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseSubmission extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'character_choice',
        'status',
    ];

    // Relasi ke User (untuk tahu siapa admin yang mengajukan)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}