<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HelpTicket extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category',
        'description',
        'status',
        'admin_response'
    ];

    // Relasi balik ke User (Pelapor)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}