<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LabCategory extends Model
{
    protected $fillable = [

        'name',
        'icon',
        'description',
        'active',
        'sort_order'

    ];

    public function tests()
    {
        return $this->hasMany(
            LabTest::class
        );
    }
}
