<?php

namespace App\Http\Controllers;

use App\Models\Grupa;
use App\Models\Kierunek;
use App\Models\Przedmiot;
use App\Models\Semestr;
use Illuminate\Http\Request;

class PublicPlanController extends Controller
{
    public function index(Request $request)
    {
        $kierunki = Kierunek::orderBy('nazwa')->get();
        $semestry = Semestr::where('czy_zarchiwizowany', false)
            ->orderBy('data_rozpoczecia', 'desc')
            ->get();
        $aktywnySemestr = Semestr::getAktywny();

        $wybranyKierunekId = $request->get('kierunek_id');
        $wybranaGrupaId = $request->get('grupa_id');
        $wybranyDzien = $request->get('dzien');

        $grupyQuery = Grupa::with('kierunek')->orderBy('nazwa');
        if ($wybranyKierunekId) {
            $grupyQuery->where('kierunek_id', $wybranyKierunekId);
        }
        $grupy = $grupyQuery->get();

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

        $wybranaGrupa = $wybranaGrupaId ? Grupa::with('kierunek')->find($wybranaGrupaId) : null;

        $zajecia = collect();
        if ($wybranaGrupaId || $wybranyKierunekId) {
            $query = Przedmiot::with(['wykladowca', 'zastepca', 'sala', 'grupa', 'kierunek', 'semestr']);

            if ($wybranaGrupaId) {
                $query->where('grupa_id', $wybranaGrupaId);
            } elseif ($wybranyKierunekId) {
                $query->where('kierunek_id', $wybranyKierunekId);
            }

            if ($wybranySemestrId && $wybranySemestrId !== 'all') {
                $query->where('semestr_id', $wybranySemestrId);
            }

            if ($wybranyDzien) {
                $query->where('dzien', $wybranyDzien);
            }

            $dniKolejnosc = [
                'Poniedziałek' => 1,
                'Wtorek' => 2,
                'Środa' => 3,
                'Czwartek' => 4,
                'Piątek' => 5,
            ];

            $zajecia = $query->orderBy('od')->get()->sortBy(function ($item) use ($dniKolejnosc) {
                return ($dniKolejnosc[$item->dzien] ?? 99) . '_' . $item->od;
            })->values();
        }

        $zajeciaWgDni = $zajecia->groupBy('dzien');

        return view('public.plan', compact(
            'kierunki',
            'grupy',
            'semestry',
            'aktywnySemestr',
            'wybranyKierunekId',
            'wybranaGrupaId',
            'wybranaGrupa',
            'wybranySemestrId',
            'wybranyDzien',
            'zajecia',
            'zajeciaWgDni'
        ));
    }
}
