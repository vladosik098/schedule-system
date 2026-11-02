<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wykladowca extends Model
{
    protected $fillable = ['imie', 'nazwisko', 'email'];

    protected $table = 'wykladowcy';

    public function dostepnosci()
    {
        return $this->hasMany(DostepnoscWykladowcy::class);
    }
    public function przedmioty()
{
    return $this->hasMany(Przedmiot::class);
}
}