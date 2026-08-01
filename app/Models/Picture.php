<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Picture extends Model
{
    use HasFactory;
    protected $fillable = [
        'title', 'description', 'image','user_id'
    ];

    protected $with = [
        'user'
    ];

    public function user()
    {
       return $this->belongsTo(User::class);
        //return $this->belongsTo(App\Models\User::class);
    }

    public function likes()
    {
        return $this->belongsToMany(User::class, 'picture_user', 'picture_id', 'user_id');
    }
}
