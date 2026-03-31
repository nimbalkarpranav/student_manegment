<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class teacher extends Model
{
    protected $fillable = ['name','email','password','mobile','status',];

//  public function subjects()
// {
//     return $this->belongsToMany(
//         Subject::class,
//         'teacher_subject' // 👈 pivot table name
//     );
// }
    
public function subjects()
{
    return $this->belongsToMany(
        Subject::class,
        'teacher_subject',
        'teacher_id',
        'subject_id'
    );
}


    }
