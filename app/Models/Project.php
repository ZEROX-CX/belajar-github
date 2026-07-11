<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $table = 'projects';
    protected $fillable = [
        'judul',
        'foto',
        'deskripsi',
        'link',
        'bahasa',
    ];
    
    protected $casts = [
    'bahasa' => 'array',
    ];
}
