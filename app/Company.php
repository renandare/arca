<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    public $timestamps = false;
    protected $fillable = [
        'title', 'phone', 'adress', 'postal', 'city', 'state', 'description'
    ];

    //Pivot relationship
    public function categories() { 
        return $this->belongsToMany(Category::class); 
    }
}
