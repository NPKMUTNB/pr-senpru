<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CareerOpportunity extends Model
{
    use HasFactory;

    protected $primaryKey = 'career_id';
    
    protected $fillable = [
        'program_id',
        'title_th',
        'title_en',
        'description_th',
        'description_en',
    ];

    // Relationships
    public function program()
    {
        return $this->belongsTo(Program::class, 'program_id');
    }
}
