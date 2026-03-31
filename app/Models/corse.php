<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class corse extends Model
{
    use HasFactory;
    protected $table='corse';


    protected $fillable=[
        'name',
        'mrp',
        'sellprice',
         'sub_id'

    ];


     public function subject()
    {
        return $this->belongsTo(subject::class, 'sub_id');
    }
    // In Course model
// public function subjects()
// {
//     return $this->hasMany(Subject::class, 'id', 'sub_id'); // pseudo-code
// }
// In Course model
public function subjects()
{
    $subjectIds = json_decode($this->sub_id, true) ?? [];
    return Subject::whereIn('id', $subjectIds);
}

// Helper method to get subject names
public function getSubjectNamesAttribute()
{
    $subjectIds = json_decode($this->sub_id, true) ?? [];
    $subjects = Subject::whereIn('id', $subjectIds)->pluck('name')->toArray();
    return implode(', ', $subjects);
}

    public function orderItems()
{
    return $this->hasMany(OrderItem::class, 'course_id');
}
    public function course()
    {
        return $this->belongsTo(corse::class, 'course_id'); // 'course_id' should match your column
    }

    public function enrollments()
{
    return $this->hasMany(Indrolements::class,'cores_id');
}


}
