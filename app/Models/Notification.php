<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    // Laravel notifications use UUID primary key
    public $incrementing = false;
    protected $keyType = 'string';

    protected $table = 'notifications';

    protected $fillable = [
        'id',
        'type',
        'notifiable_id',
        'notifiable_type',
        'data',
        'read_at',
    ];

    protected $casts = [
        'data' => 'array',
        'read_at' => 'datetime',
    ];

    /**
     * User relationship
     */
    public function user()
    {
        return $this->morphTo('notifiable');
    }
}
