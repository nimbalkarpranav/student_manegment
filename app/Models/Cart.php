<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $fillable = [
        'user_id','course_id','quantity'
    ];

    public function course()
    {
        return $this->belongsTo(Corse::class, 'course_id');
    }
}
