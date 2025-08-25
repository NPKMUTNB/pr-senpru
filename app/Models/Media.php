<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    use HasFactory;

    protected $primaryKey = 'media_id';
    
    protected $fillable = [
        'ref_id',
        'ref_type',
        'file_path',
        'file_type',
        'is_cover',
    ];

    protected $casts = [
        'is_cover' => 'boolean',
    ];

    // Relationships
    public function mediaable()
    {
        return $this->morphTo();
    }
}
