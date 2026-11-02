<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Zajecie extends Model
{
    public function wykladowca()
{
    return $this->belongsTo(Wykladowca::class);
}
}
