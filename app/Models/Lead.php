<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\FollowUp;

class Lead extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'name', 'email', 'phone', 'company', 'source', 'status', 'expected_value'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function followUps()
    {
        return $this->hasMany(FollowUp::class);
    }
}
