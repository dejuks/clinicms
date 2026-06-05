<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LabCategory extends Model
{
    //
    protected $fillable = [
        'name',
        'icon'
    ];

    public function tests()
    {
        return $this->hasMany(LabTest::class);
    }
}
