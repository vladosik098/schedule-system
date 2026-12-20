<?php

namespace App\Http\Controllers;

use App\Models\Przedmiot;
use App\Models\Semestr;
use Illuminate\Http\Request;

class KonfliktController extends Controller
{
    public function index(Request $request)
    {
        $semestry = Semestr::orderBy('data_rozpoczecia', 'desc')->get();
        $aktywnySemestr = Semestr::getAktywny();

        $query = Przedmiot::with(['wykladowca', 'sala', 'grupa', 'kierunek', 'semestr']);

        $wybranySemestrId = null;
        if ($request->has('semestr_id')) {
            if ($request->semestr_id !== 'all' && $request->filled('semestr_id')) {
                $wybranySemestrId = $request->semestr_id;
                $query->where('semestr_id', $wybranySemestrId);
            } elseif ($request->semestr_id === 'all') {
                $wybranySemestrId = 'all';
            }
        } elseif ($aktywnySemestr) {
            $wybranySemestrId = $aktywnySemestr->id;
            $query->where('semestr_id', $aktywnySemestr->id);
        }

        $przedmioty = $query->orderBy('dzien')->orderBy('od')->get();

        $wszystkieKonflikty = [];
        $statystyki = [
            'wszystkie' => 0,
            'sala' => 0,
            'wykladowca' => 0,
            'grupa' => 0,
        ];

        $count = $przedmioty->count();
        for ($i = 0; $i < $count; $i++) {
            for ($j = $i + 1; $j < $count; $j++) {
                $a = $przedmioty[$i];
                $b = $przedmioty[$j];

                if ($a->dzien !== $b->dzien) {
                    continue;
                }

                // Konflikty sprawdzamy tylko w ramach tego samego semestru
                if ($a->semestr_id != $b->semestr_id) {
                    continue;
                }

                // Sprawdzenie nakładania się przedziałów czasowych [od, do)
                if (!($a->od < $b->do && $a->do > $b->od)) {
                    continue;
                }

                $czyZdalna = $a->sala && $a->sala->budynek === 'Tryb zdalny';
                if ($a->sala_id && $a->sala_id === $b->sala_id && !$czyZdalna) {
                    $wszystkieKonflikty[] = [
                        'typ' => 'sala',
                        'typ_label' => 'Kolizja sali',
                        'zasob' => $a->sala ? $a->sala->nazwa : '—',
                        'dzien' => $a->dzien,
                        'a' => $a,
                        'b' => $b,
                    ];
                    $statystyki['sala']++;
                    $statystyki['wszystkie']++;
                }

                if ($a->wykladowca_id && $a->wykladowca_id === $b->wykladowca_id) {
                    $wszystkieKonflikty[] = [
                        'typ' => 'wykladowca',
                        'typ_label' => 'Kolizja wykładowcy',
                        'zasob' => $a->wykladowca ? ($a->wykladowca->imie . ' ' . $a->wykladowca->nazwisko) : '—',
                        'dzien' => $a->dzien,
                        'a' => $a,
                        'b' => $b,
                    ];
                    $statystyki['wykladowca']++;
                    $statystyki['wszystkie']++;
                }

                if ($a->grupa_id && $a->grupa_id === $b->grupa_id) {
                    $wszystkieKonflikty[] = [
                        'typ' => 'grupa',
                        'typ_label' => 'Kolizja grupy',
                        'zasob' => $a->grupa ? $a->grupa->nazwa : '—',
                        'dzien' => $a->dzien,
                        'a' => $a,
                        'b' => $b,
                    ];
                    $statystyki['grupa']++;
                    $statystyki['wszystkie']++;
                }
            }
        }

        $typKonfliktu = $request->get('typ_konfliktu', 'all');
        $konflikty = $typKonfliktu === 'all'
            ? $wszystkieKonflikty
            : array_values(array_filter($wszystkieKonflikty, fn ($k) => $k['typ'] === $typKonfliktu));

        return view('konflikty.index', compact(
            'konflikty',
            'semestry',
            'aktywnySemestr',
            'wybranySemestrId',
            'statystyki',
            'typKonfliktu'
        ));
    }
}
