<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Przedmiot extends Model
{
    protected $table = 'przedmioty';

protected $fillable = [
    'nazwa',
    'typ',
    'wykladowca_id',
    'sala_id',
    'kierunek_id',
    'grupa_id',
    'semestr_id',
    'status',
    'zastepca_id',
    'uwagi',
    'dzien',
    'od',
    'do'
];

    public function wykladowca()
    {
        return $this->belongsTo(Wykladowca::class);
    }

    public function sala()
{
    return $this->belongsTo(Sala::class);
}

    public function kierunek()
    {
        return $this->belongsTo(Kierunek::class);
    }
    public function grupa()
{
    return $this->belongsTo(Grupa::class);
}

    public function semestr()
    {
        return $this->belongsTo(Semestr::class);
    }

    public function zastepca()
    {
        return $this->belongsTo(Wykladowca::class, 'zastepca_id');
    }
}