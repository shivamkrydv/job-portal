<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    protected $guarded = [];

    public function jobapplication(){
        return $this->hasMany(jobApplication::class);
    }

    public function company(){
        return $this->belongsTo(Company::class);
    }
}

