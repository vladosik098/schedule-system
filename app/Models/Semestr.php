<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Semestr extends Model
{
    protected $table = 'semestry';

    protected $fillable = [
        'nazwa',
        'rok_akademicki',
        'data_rozpoczecia',
        'data_zakonczenia',
        'czy_aktywny',
        'czy_zarchiwizowany',
    ];

    protected $casts = [
        'data_rozpoczecia' => 'date',
        'data_zakonczenia' => 'date',
        'czy_aktywny' => 'boolean',
        'czy_zarchiwizowany' => 'boolean',
    ];

    public function przedmioty()
    {
        return $this->hasMany(Przedmiot::class);
    }
}
