<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Kierunek;

class Grupa extends Model
{
    protected $table = 'grupy';
    protected $fillable = ['nazwa', 'kierunek_id', 'liczba_studentow'];

    public function kierunek()
    {
        return $this->belongsTo(Kierunek::class);
    }
}
