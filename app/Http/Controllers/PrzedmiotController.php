<?php

namespace App\Http\Controllers;

use App\Models\Przedmiot;
use Illuminate\Http\Request;
use App\Models\Wykladowca;
use App\Models\Sala;
use App\Models\Kierunek;
use App\Models\DostepnoscWykladowcy;
use App\Models\Grupa;
use App\Models\Semestr;
use Barryvdh\DomPDF\Facade\Pdf;

class PrzedmiotController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index(Request $request)
{
    $przedmioty = Przedmiot::with(['wykladowca', 'zastepca', 'sala', 'kierunek', 'grupa', 'semestr']);
    $semestry = Semestr::orderBy('data_rozpoczecia', 'desc')->get();
    $aktywnySemestr = Semestr::getAktywny();

    $wybranySemestrId = null;
    if ($request->has('semestr_id')) {
        if ($request->semestr_id !== 'all' && $request->filled('semestr_id')) {
            $wybranySemestrId = $request->semestr_id;
            $przedmioty->where('semestr_id', $wybranySemestrId);
        } elseif ($request->semestr_id === 'all') {
            $wybranySemestrId = 'all';
        }
    } elseif ($aktywnySemestr) {
        $wybranySemestrId = $aktywnySemestr->id;
        $przedmioty->where('semestr_id', $aktywnySemestr->id);
    }

    if ($request->filled('dzien')) {
        $przedmioty->where(
            'dzien',
            $request->dzien
        );
    }

    if ($request->filled('szukaj')) {
        $przedmioty->where(
            'nazwa',
            'like',
            '%' . $request->szukaj . '%'
        );
    }

    $przedmioty = $przedmioty->get();

    return view(
        'przedmioty.index',
        compact('przedmioty', 'semestry', 'aktywnySemestr', 'wybranySemestrId')
    );
}
    /**
     * Show the form for creating a new resource.
     */
public function create()
{
    $wykladowcy = Wykladowca::all();
    $sale = Sala::all();
    $kierunki = Kierunek::all();
    $grupy = Grupa::all();
    $semestry = Semestr::where('czy_zarchiwizowany', false)->get();

    return view(
        'przedmioty.create',
        compact(
            'wykladowcy',
            'sale',
            'kierunki',
            'grupy',
            'semestry'
        )
    );
}

public function store(Request $request)
{
    $dostepny = DostepnoscWykladowcy::where(
        'wykladowca_id',
        $request->wykladowca_id
    )
    ->where(
        'dzien',
        $request->dzien
    )
    ->where(
        'od',
        '<=',
        $request->od
    )
    ->where(
        'do',
        '>=',
        $request->do
    )
    ->exists();

    if(!$dostepny)
    {
        return back()->with(
            'error',
            'Wykładowca nie jest dostępny!'
        );
    }

    $zajetaSala = Przedmiot::where(
        'sala_id',
        $request->sala_id
    )
    ->where(
        'dzien',
        $request->dzien
    )
    ->where(function($query) use ($request)
    {
        $query
            ->whereBetween(
                'od',
                [$request->od, $request->do]
            )
            ->orWhereBetween(
                'do',
                [$request->od, $request->do]
            );
    })
    ->exists();

    if($zajetaSala)
    {
        return back()->with(
            'error',
            'Sala jest już zajęta!'
        );
    }

    Przedmiot::create([

    'nazwa' => $request->nazwa,

    'typ' => $request->typ,

    'wykladowca_id' => $request->wykladowca_id,

    'sala_id' => $request->sala_id,

    'kierunek_id' => $request->kierunek_id,

    'grupa_id' => $request->grupa_id,

    'semestr_id' => $request->semestr_id,

    'status' => $request->input('status', 'Normalne'),

    'zastepca_id' => $request->input('status') === 'Zastępstwo' ? $request->zastepca_id : null,

    'uwagi' => $request->uwagi,

    'dzien' => $request->dzien,

    'od' => $request->od,

    'do' => $request->do,
]);

    $grupa = $request->grupa_id ? Grupa::find($request->grupa_id) : null;
    $sala = $request->sala_id ? Sala::find($request->sala_id) : null;

    if ($grupa && $sala && $grupa->liczba_studentow && $sala->pojemnosc && $grupa->liczba_studentow > $sala->pojemnosc) {
        return redirect()->route('przedmioty.index')->with(
            'warning',
            "Uwaga: Liczebność grupy {$grupa->nazwa} ({$grupa->liczba_studentow} os.) przekracza pojemność sali {$sala->nazwa} ({$sala->pojemnosc} miejsc)!"
        );
    }

    return redirect()->route('przedmioty.index');
}

    /**
     * Display the specified resource.
     */
    public function show(Przedmiot $przedmiot)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
public function edit($id)
{
    $przedmiot = Przedmiot::findOrFail($id);

    $wykladowcy = Wykladowca::all();

    $sale = Sala::all();

    $kierunki = Kierunek::all();

    $grupy = Grupa::all();

    $semestry = Semestr::where('czy_zarchiwizowany', false)->get();

    return view(
        'przedmioty.edit',
        compact(
            'przedmiot',
            'wykladowcy',
            'sale',
            'kierunki',
            'grupy',
            'semestry'
        )
    );
}

    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, $id)
{
    $przedmiot = Przedmiot::findOrFail($id);

    $dostepny = DostepnoscWykladowcy::where(
        'wykladowca_id',
        $request->wykladowca_id
    )
    ->where(
        'dzien',
        $request->dzien
    )
    ->where(
        'od',
        '<=',
        $request->od
    )
    ->where(
        'do',
        '>=',
        $request->do
    )
    ->exists();

    if(!$dostepny)
    {
        return back()->with(
            'error',
            'Wykładowca nie jest dostępny!'
        );
    }

    $konfliktWykladowcy = Przedmiot::where(
        'wykladowca_id',
        $request->wykladowca_id
    )
    ->where(
        'dzien',
        $request->dzien
    )
    ->where(
        'id',
        '!=',
        $id
    )
    ->where(function($query) use ($request)
    {
        $query
            ->where('od', '<', $request->do)
            ->where('do', '>', $request->od);
    })
    ->exists();

    if($konfliktWykladowcy)
    {
        return back()->with(
            'error',
            'Wykładowca ma już zajęcia w tym terminie!'
        );
    }

    $zajetaSala = Przedmiot::where(
        'sala_id',
        $request->sala_id
    )
    ->where(
        'dzien',
        $request->dzien
    )
    ->where(
        'id',
        '!=',
        $id
    )
    ->where(function($query) use ($request)
    {
        $query
            ->where('od', '<', $request->do)
            ->where('do', '>', $request->od);
    })
    ->exists();

    if($zajetaSala)
    {
        return back()->with(
            'error',
            'Sala jest już zajęta!'
        );
    }

    $przedmiot->update([

        'nazwa' => $request->nazwa,

        'typ' => $request->typ,

        'wykladowca_id' => $request->wykladowca_id,

        'sala_id' => $request->sala_id,

        'kierunek_id' => $request->kierunek_id,

        'grupa_id' => $request->grupa_id,

        'semestr_id' => $request->semestr_id,

        'status' => $request->input('status', 'Normalne'),

        'zastepca_id' => $request->input('status') === 'Zastępstwo' ? $request->zastepca_id : null,

        'uwagi' => $request->uwagi,

        'dzien' => $request->dzien,

        'od' => $request->od,

        'do' => $request->do,
    ]);

    $grupa = $request->grupa_id ? Grupa::find($request->grupa_id) : null;
    $sala = $request->sala_id ? Sala::find($request->sala_id) : null;

    if ($grupa && $sala && $grupa->liczba_studentow && $sala->pojemnosc && $grupa->liczba_studentow > $sala->pojemnosc) {
        return redirect()->route('przedmioty.index')->with(
            'warning',
            "Uwaga: Liczebność grupy {$grupa->nazwa} ({$grupa->liczba_studentow} os.) przekracza pojemność sali {$sala->nazwa} ({$sala->pojemnosc} miejsc)!"
        );
    }

    return redirect()->route('przedmioty.index');
}

    /**
     * Remove the specified resource from storage.
     */
public function destroy($id)
{
    $przedmiot = Przedmiot::findOrFail($id);

    $przedmiot->delete();

    return redirect()->route('przedmioty.index');
}
public function copy($id)
{
    $przedmiot = Przedmiot::findOrFail($id);

    $nowyPrzedmiot = $przedmiot->replicate();

    $nowyPrzedmiot->save();

    return redirect()->route(
        'przedmioty.edit',
        $nowyPrzedmiot->id
    );
}

public function exportPdf(Request $request)
{
    $query = Przedmiot::with(['wykladowca', 'zastepca', 'sala', 'kierunek', 'grupa', 'semestr']);

    if ($request->filled('dzien')) {
        $query->where('dzien', $request->dzien);
    }
    if ($request->filled('szukaj')) {
        $query->where('nazwa', 'like', '%' . $request->szukaj . '%');
    }
    $aktywnySemestr = Semestr::getAktywny();
    $semestr = null;
    if ($request->has('semestr_id')) {
        if ($request->semestr_id !== 'all' && $request->filled('semestr_id')) {
            $query->where('semestr_id', $request->semestr_id);
            $semestr = Semestr::find($request->semestr_id);
        }
    } elseif ($aktywnySemestr) {
        $query->where('semestr_id', $aktywnySemestr->id);
        $semestr = $aktywnySemestr;
    }

    $zajecia = $query->orderBy('dzien')->orderBy('od')->get();

    $pdf = Pdf::loadView('pdf.plan', [
        'tytul' => 'Plan Zajęć',
        'podtytul' => 'Ogólny wykaz przedmiotów i zajęć',
        'zajecia' => $zajecia,
        'semestr' => $semestr,
    ]);

    return $pdf->download('plan-zajec.pdf');
}
}
