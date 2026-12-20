<?php

namespace App\Http\Controllers;

use App\Models\Semestr;
use App\Models\Wykladowca;
use Carbon\Carbon;
use Illuminate\Http\Request;

class RaportController extends Controller
{
    public function obciazenie(Request $request)
    {
        $semestry = Semestr::orderBy('data_rozpoczecia', 'desc')->get();
        $aktywnySemestr = Semestr::getAktywny();

        $wybranySemestrId = null;
        if ($request->has('semestr_id')) {
            if ($request->semestr_id !== 'all' && $request->filled('semestr_id')) {
                $wybranySemestrId = $request->semestr_id;
            } elseif ($request->semestr_id === 'all') {
                $wybranySemestrId = 'all';
            }
        } elseif ($aktywnySemestr) {
            $wybranySemestrId = $aktywnySemestr->id;
        }

        $wykladowcy = Wykladowca::with(['przedmioty' => function ($query) use ($wybranySemestrId) {
            if ($wybranySemestrId && $wybranySemestrId !== 'all') {
                $query->where('semestr_id', $wybranySemestrId);
            }
        }])->orderBy('nazwisko')->orderBy('imie')->get();

        $raport = [];
        $podsumowanie = [
            'wyklady' => 0,
            'laboratoria' => 0,
            'suma' => 0,
            'zajecia' => 0,
        ];

        foreach ($wykladowcy as $w) {
            $minutyWyklad = 0;
            $minutyLab = 0;
            $liczbaZajec = 0;

            foreach ($w->przedmioty as $p) {
                if ($p->status === 'Odwołane') {
                    continue;
                }

                $liczbaZajec++;
                $od = Carbon::parse($p->od);
                $do = Carbon::parse($p->do);
                $minuty = $od->diffInMinutes($do, false);
                if ($minuty <= 0) {
                    continue;
                }

                if ($p->typ === 'Wykład') {
                    $minutyWyklad += $minuty;
                } else {
                    $minutyLab += $minuty;
                }
            }

            $godzWyklad = round($minutyWyklad / 60, 2);
            $godzLab = round($minutyLab / 60, 2);
            $sumaGodzin = round(($minutyWyklad + $minutyLab) / 60, 2);

            $raport[] = [
                'wykladowca' => $w,
                'liczba_zajec' => $liczbaZajec,
                'godz_wyklad' => $godzWyklad,
                'godz_lab' => $godzLab,
                'suma_godzin' => $sumaGodzin,
            ];

            $podsumowanie['wyklady'] += $godzWyklad;
            $podsumowanie['laboratoria'] += $godzLab;
            $podsumowanie['suma'] += $sumaGodzin;
            $podsumowanie['zajecia'] += $liczbaZajec;
        }

        usort($raport, fn ($a, $b) => $b['suma_godzin'] <=> $a['suma_godzin']);
        $maxGodzin = !empty($raport) ? max(array_column($raport, 'suma_godzin')) : 1;
        if ($maxGodzin <= 0) {
            $maxGodzin = 1;
        }

        return view('raporty.obciazenie', compact(
            'raport',
            'podsumowanie',
            'semestry',
            'aktywnySemestr',
            'wybranySemestrId',
            'maxGodzin'
        ));
    }
}
