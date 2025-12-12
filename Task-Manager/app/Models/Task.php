<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = ['title','description','priority','user_id'];
    protected $table='tasks';

    function user()
    {
        return $this->belongsTo(User::class);
    }
    function categories()
    {
        return $this->belongsToMany(Category::class,'category_task');
    }
}
