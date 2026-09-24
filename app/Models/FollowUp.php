<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FollowUp extends Model
{
    use HasFactory;

    protected $fillable = ['lead_id', 'follow_up_date', 'notes', 'status'];
    protected $casts = [
        'follow_up_date' => 'date'
    ];
    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }
}
