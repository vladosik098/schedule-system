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

    public static function getAktywny()
    {
        return static::where('czy_aktywny', true)->first();
    }

    public function ustawJakoAktywny()
    {
        static::where('id', '!=', $this->id)->update(['czy_aktywny' => false]);
        $this->update(['czy_aktywny' => true, 'czy_zarchiwizowany' => false]);
    }

    public function archiwizuj()
    {
        $this->update([
            'czy_zarchiwizowany' => true,
            'czy_aktywny' => false,
        ]);
    }

    public function przywroc()
    {
        $this->update([
            'czy_zarchiwizowany' => false,
        ]);
    }

    public function scopeBiezace($query)
    {
        return $query->where('czy_zarchiwizowany', false);
    }

    public function scopeZarchiwizowane($query)
    {
        return $query->where('czy_zarchiwizowany', true);
    }
}
