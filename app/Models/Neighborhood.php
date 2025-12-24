<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Neighborhood extends Model
{
    //


    public function zone()
    {
        return $this->belongsTo(Zone::class);
    }
}
