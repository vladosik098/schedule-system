<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kierunek extends Model
{
    protected $table = 'kierunki';
    protected $fillable = ['nazwa'];

    public function grupy()
    {
        return $this->hasMany(Grupa::class);
    }
}
