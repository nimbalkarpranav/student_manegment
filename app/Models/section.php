<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class section extends Model
{
    use HasFactory;

    protected $table='section';
    protected $fillable =[
'tital',
'dis',
'sub_id'
    ];
        public function subject()
    {
        return $this->belongsTo(subject::class, 'sub_id');
    }
    public function sessions()
{
    return $this->hasMany(Sessions::class, 'section_id');
}



}
