<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wykladowca;
use App\Models\Semestr;
use App\Services\IcsGenerator;
use Barryvdh\DomPDF\Facade\Pdf;

class WykladowcaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index()
{
    $wykladowcy = Wykladowca::all();

    return view('wykladowcy.index', compact('wykladowcy'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('wykladowcy.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         Wykladowca::create($request->all());

        return redirect('/wykladowcy');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $wykladowca = Wykladowca::findOrFail($id);
        return view('wykladowcy.edit', compact('wykladowca'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $wykladowca = Wykladowca::findOrFail($id);
        $wykladowca->update($request->all());

        return redirect('/wykladowcy');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
            $wykladowca = Wykladowca::findOrFail($id);
    $wykladowca->delete();

    return redirect('/wykladowcy');
    }
    public function plan(Request $request, $id)
    {
        $wykladowca = Wykladowca::findOrFail($id);

        $query = $wykladowca->przedmioty();
        $aktywnySemestr = Semestr::getAktywny();

        if ($request->has('semestr_id')) {
            if ($request->semestr_id !== 'all' && $request->filled('semestr_id')) {
                $query->where('semestr_id', $request->semestr_id);
            }
        } elseif ($aktywnySemestr) {
            $query->where('semestr_id', $aktywnySemestr->id);
        }

        $zajecia = $query->with(['grupa', 'sala', 'semestr', 'zastepca'])->get();
        $semestry = Semestr::orderBy('data_rozpoczecia', 'desc')->get();

        return view('wykladowcy.plan', compact('wykladowca', 'zajecia', 'semestry', 'aktywnySemestr'));
    }

    public function exportPdf(Request $request, $id)
    {
        $wykladowca = Wykladowca::findOrFail($id);
        $query = $wykladowca->przedmioty();

        if ($request->filled('semestr_id')) {
            $query->where('semestr_id', $request->semestr_id);
        }

        $zajecia = $query->with(['grupa', 'sala', 'semestr'])->orderBy('dzien')->orderBy('od')->get();
        $semestr = $request->filled('semestr_id') ? Semestr::find($request->semestr_id) : null;

        $pdf = Pdf::loadView('pdf.plan', [
            'tytul' => 'Plan Zajęć Wykładowcy',
            'podtytul' => $wykladowca->imie . ' ' . $wykladowca->nazwisko,
            'zajecia' => $zajecia,
            'semestr' => $semestr,
            'dodatkoweInfo' => 'Wykładowca: ' . $wykladowca->imie . ' ' . $wykladowca->nazwisko . ($wykladowca->email ? ' (' . $wykladowca->email . ')' : ''),
        ]);

        return $pdf->download('plan-' . str_replace(' ', '_', $wykladowca->nazwisko) . '.pdf');
    }

    public function exportIcs(Request $request, $id)
    {
        $wykladowca = Wykladowca::findOrFail($id);
        $query = $wykladowca->przedmioty();
        $aktywnySemestr = Semestr::getAktywny();

        if ($request->has('semestr_id')) {
            if ($request->semestr_id !== 'all' && $request->filled('semestr_id')) {
                $query->where('semestr_id', $request->semestr_id);
            }
        } elseif ($aktywnySemestr) {
            $query->where('semestr_id', $aktywnySemestr->id);
        }

        $zajecia = $query->with(['grupa', 'sala', 'semestr', 'wykladowca', 'zastepca'])->get();
        $calName = 'Plan – ' . $wykladowca->imie . ' ' . $wykladowca->nazwisko;
        $ics = IcsGenerator::generate($zajecia, $calName);

        return response($ics, 200, [
            'Content-Type' => 'text/calendar; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="plan-' . str_replace(' ', '_', $wykladowca->nazwisko) . '.ics"',
        ]);
    }
}
