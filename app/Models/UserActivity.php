<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserActivity extends Model
{
    use HasFactory;

    protected $table = 'user_activity';

    protected $fillable = [
        'user_id',
        'time_spent',
        'last_login_at',
        'last_logout_at',
    ];

    // Relationship: Activity belongs to a user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
