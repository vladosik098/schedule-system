<?php

namespace App\Http\Controllers;
use App\Models\Sala;
use App\Models\Przedmiot;
use App\Models\Semestr;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class SalaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
            $sale = Sala::all();
    return view('sale.index', compact('sale'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return view('sale.create');
    }

    /**
     * Store a newly created resource in storage.
     */
public function store(Request $request)
{
    $request->validate([
        'nazwa' => 'required',
        'budynek' => 'required',
        'pojemnosc' => 'required|integer|min:1'
    ]);

    Sala::create($request->all());

    return redirect()->route('sale.index');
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
         $sala = Sala::findOrFail($id);
    return view('sale.edit', compact('sala'));
    }

    /**
     * Update the specified resource in storage.
     */
   public function update(Request $request, $id)
{
    $request->validate([
        'nazwa' => 'required',
        'budynek' => 'required',
        'pojemnosc' => 'required|integer|min:1'
    ]);

    $sala = Sala::findOrFail($id);
    $sala->update($request->all());

    return redirect()->route('sale.index');
}

    /**
     * Remove the specified resource from storage.
     */
public function destroy($id)
{
    $sala = Sala::findOrFail($id);
    $sala->delete();

    return redirect()->route('sale.index');
}

    public function plan(Request $request, $id)
    {
        $sala = Sala::findOrFail($id);

        $query = Przedmiot::where('sala_id', $id);
        $aktywnySemestr = Semestr::getAktywny();

        if ($request->has('semestr_id')) {
            if ($request->semestr_id !== 'all' && $request->filled('semestr_id')) {
                $query->where('semestr_id', $request->semestr_id);
            }
        } elseif ($aktywnySemestr) {
            $query->where('semestr_id', $aktywnySemestr->id);
        }

        $zajecia = $query->with(['wykladowca', 'zastepca', 'grupa', 'semestr'])->get();
        $semestry = Semestr::orderBy('data_rozpoczecia', 'desc')->get();

        return view('sale.plan', compact('sala', 'zajecia', 'semestry', 'aktywnySemestr'));
    }

    public function exportPdf(Request $request, $id)
    {
        $sala = Sala::findOrFail($id);
        $query = Przedmiot::where('sala_id', $id);

        if ($request->filled('semestr_id')) {
            $query->where('semestr_id', $request->semestr_id);
        }

        $zajecia = $query->with(['wykladowca', 'grupa', 'semestr'])->orderBy('dzien')->orderBy('od')->get();
        $semestr = $request->filled('semestr_id') ? Semestr::find($request->semestr_id) : null;

        $pdf = Pdf::loadView('pdf.plan', [
            'tytul' => 'Plan Zajęć Sali',
            'podtytul' => 'Sala: ' . $sala->nazwa . ($sala->pojemnosc ? ' (Pojemność: ' . $sala->pojemnosc . ')' : ''),
            'zajecia' => $zajecia,
            'semestr' => $semestr,
        ]);

        return $pdf->download('plan-sala-' . str_replace(' ', '_', $sala->nazwa) . '.pdf');
    }
}
