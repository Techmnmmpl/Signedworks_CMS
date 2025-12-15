<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ArtMedium extends Model
{
    use HasFactory;
    protected $table = 'art_medium';
    protected $primaryKey = 'medium_id';
}
