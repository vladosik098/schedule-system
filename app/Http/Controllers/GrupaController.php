<?php
namespace App\Http\Controllers;
use App\Models\Grupa;
use App\Models\Kierunek;
use App\Models\Przedmiot;
use App\Models\Semestr;
use App\Services\IcsGenerator;
use Barryvdh\DomPDF\Facade\Pdf;

use Illuminate\Http\Request;

class GrupaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    $grupy = Grupa::with('kierunek')->get();
    return view('grupy.index', compact('grupy'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
          $kierunki = Kierunek::all();
        return view('grupy.create', compact('kierunki'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Grupa::create($request->all());
    return redirect('/grupy');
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
    public function edit(string $id)
    {
         $grupa = Grupa::findOrFail($id);
    $kierunki = Kierunek::all();

    return view('grupy.edit', compact('grupa', 'kierunki'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
            $grupa = Grupa::findOrFail($id);
    $grupa->update($request->all());

    return redirect('/grupy');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
            $grupa = Grupa::findOrFail($id);
    $grupa->delete();

    return redirect('/grupy');
    }
    public function plan(Request $request, $id)
    {
        $grupa = Grupa::findOrFail($id);

        $query = Przedmiot::where('grupa_id', $id);
        $aktywnySemestr = Semestr::getAktywny();

        if ($request->has('semestr_id')) {
            if ($request->semestr_id !== 'all' && $request->filled('semestr_id')) {
                $query->where('semestr_id', $request->semestr_id);
            }
        } elseif ($aktywnySemestr) {
            $query->where('semestr_id', $aktywnySemestr->id);
        }

        $zajecia = $query->with(['wykladowca', 'zastepca', 'sala', 'semestr'])->get();
        $semestry = Semestr::orderBy('data_rozpoczecia', 'desc')->get();

        return view('grupy.plan', compact('grupa', 'zajecia', 'semestry', 'aktywnySemestr'));
    }

    public function exportPdf(Request $request, $id)
    {
        $grupa = Grupa::with('kierunek')->findOrFail($id);
        $query = Przedmiot::where('grupa_id', $id);

        if ($request->filled('semestr_id')) {
            $query->where('semestr_id', $request->semestr_id);
        }

        $zajecia = $query->with(['wykladowca', 'sala', 'semestr'])->orderBy('dzien')->orderBy('od')->get();
        $semestr = $request->filled('semestr_id') ? Semestr::find($request->semestr_id) : null;

        $pdf = Pdf::loadView('pdf.plan', [
            'tytul' => 'Plan Zajęć Grupy',
            'podtytul' => 'Grupa: ' . $grupa->nazwa . ($grupa->kierunek ? ' (' . $grupa->kierunek->nazwa . ')' : ''),
            'zajecia' => $zajecia,
            'semestr' => $semestr,
            'dodatkoweInfo' => 'Kierunek: ' . ($grupa->kierunek ? $grupa->kierunek->nazwa : '—'),
        ]);

        return $pdf->download('plan-grupa-' . str_replace(' ', '_', $grupa->nazwa) . '.pdf');
    }

    public function exportIcs(Request $request, $id)
    {
        $grupa = Grupa::findOrFail($id);
        $query = Przedmiot::where('grupa_id', $id);
        $aktywnySemestr = Semestr::getAktywny();

        if ($request->has('semestr_id')) {
            if ($request->semestr_id !== 'all' && $request->filled('semestr_id')) {
                $query->where('semestr_id', $request->semestr_id);
            }
        } elseif ($aktywnySemestr) {
            $query->where('semestr_id', $aktywnySemestr->id);
        }

        $zajecia = $query->with(['wykladowca', 'zastepca', 'sala', 'grupa', 'semestr'])->get();
        $ics = IcsGenerator::generate($zajecia, 'Plan grupy – ' . $grupa->nazwa);

        return response($ics, 200, [
            'Content-Type' => 'text/calendar; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="plan-grupa-' . str_replace(' ', '_', $grupa->nazwa) . '.ics"',
        ]);
    }
}
