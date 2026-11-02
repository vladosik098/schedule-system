<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Przedmiot;

class Sala extends Model
{
    protected $table = 'sale';

    protected $fillable = [
        'nazwa',
        'budynek',
        'pojemnosc'
    ];

    public function przedmioty()
    {
        return $this->hasMany(Przedmiot::class);
    }
}
