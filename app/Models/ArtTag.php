<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ArtTag extends Model
{
    use HasFactory;
    protected $table = 'art_tag';
    protected $primaryKey = 'tag_id';
}
