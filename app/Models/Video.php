<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    use HasFactory;

    protected $primaryKey = 'video_id';
    
    protected $fillable = [
        'program_id',
        'title_th',
        'title_en',
        'description_th',
        'description_en',
        'video_url',
        'thumbnail_path',
    ];

    // Relationships
    public function program()
    {
        return $this->belongsTo(Program::class, 'program_id');
    }
}
