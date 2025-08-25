<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alumnus extends Model
{
    use HasFactory;

    protected $primaryKey = 'alumni_id';
    
    protected $fillable = [
        'program_id',
        'name_th',
        'name_en',
        'graduation_year',
        'current_position_th',
        'current_position_en',
        'company_th',
        'company_en',
        'biography_th',
        'biography_en',
    ];

    protected $casts = [
        'graduation_year' => 'integer',
    ];

    // Relationships
    public function program()
    {
        return $this->belongsTo(Program::class, 'program_id');
    }

    public function media()
    {
        return $this->morphMany(Media::class, 'mediaable');
    }
}
