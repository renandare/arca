<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    //Disable timestamps
    public $timestamps = false;

    //Fillable fields
    protected $fillable = [
        'name', 'enabled'
    ];

    public function companies() { return $this->belongsToMany(Company::class); }

    
}
