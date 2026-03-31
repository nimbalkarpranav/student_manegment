<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Indrolements extends Model
{
    use HasFactory;

    protected $table ='indrolement';

    protected $fillable=[
        'student_id',
        'cores_id',
        'sell_price',
        'mrp',
        'status',
    ];

    // Student relation
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    // Course relation
    public function course()
    {
        return $this->belongsTo(Corse::class, 'cores_id');
    }
}
