<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeletedUser extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'username',
        'points',
        'materials_completed',
        'account_created_at',
        'deleted_at_timestamp',
    ];
    
    // Casting agar timestamp terbaca sebagai Carbon object (untuk format tanggal)
    protected $casts = [
        'account_created_at' => 'datetime',
        'deleted_at_timestamp' => 'datetime',
    ];
}