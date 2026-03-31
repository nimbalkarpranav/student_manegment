<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class subject extends Model
{
    use HasFactory;
    protected $table ='subject';

    protected $fillable=[
        'name',
        'img',
        'Dis',
                'course_id'

    ];
        public function sections()
    {
        return $this->hasMany(section::class, 'sub_id');
    }

    public function course()
{
    return $this->belongsTo(Corse::class,'course_id');
}


public function enrollments()
{
    return $this->hasManyThrough(
        Indrolements::class,
        Corse::class,
        'id',        // Course primary key
        'cores_id',  // enrollment foreign key
        'course_id', // subject foreign key
        'id'
    );
}

}
