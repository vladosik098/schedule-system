<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DostepnoscWykladowcy extends Model
{
    protected $table = 'dostepnosc_wykladowcow';

    protected $fillable = [
        'wykladowca_id',
        'dzien',
        'od',
        'do'
    ];
}
