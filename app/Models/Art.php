<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Art extends Model
{
    use HasFactory;
    protected $table = 'art';
    protected $primaryKey = 'art_id';

    public function categoryInfo() // Define relationship to ArtCategory
    {
        return $this->belongsTo(ArtCategory::class, 'category', 'category_id'); // foreign key, local key
    }
}

