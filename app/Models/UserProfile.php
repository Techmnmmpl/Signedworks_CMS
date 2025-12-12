<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class UserProfile extends Model
{
    protected $table = 'user_profiles';
    protected $primaryKey = 'profile_id';

    protected $fillable = [
        'user_id',
        'profile_img',
        'banner_img',
        'profile_name',
        'about',
        'country',
        'state',
        'city',
        'pin_code',
        'address',
        'phone',
        'facebook',
        'twitter',
        'instagram',
        'linkedin',
        'is_active',
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
