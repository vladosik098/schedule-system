<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Semestr;

class SemestrController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $zakladka = $request->get('zakladka', 'biezace');

        $query = Semestr::withCount('przedmioty')
            ->orderBy('data_rozpoczecia', 'desc')
            ->orderBy('id', 'desc');

        if ($zakladka === 'archiwum') {
            $query->where('czy_zarchiwizowany', true);
        } else {
            $query->where('czy_zarchiwizowany', false);
        }

        $semestry = $query->get();

        $licznikBiezace = Semestr::where('czy_zarchiwizowany', false)->count();
        $licznikArchiwum = Semestr::where('czy_zarchiwizowany', true)->count();

        return view('semestry.index', compact('semestry', 'zakladka', 'licznikBiezace', 'licznikArchiwum'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('semestry.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nazwa' => 'required|string|max:255',
            'rok_akademicki' => 'nullable|string|max:50',
            'data_rozpoczecia' => 'nullable|date',
            'data_zakonczenia' => 'nullable|date|after_or_equal:data_rozpoczecia',
        ]);

        $czyAktywny = $request->has('czy_aktywny');

        if ($czyAktywny) {
            Semestr::query()->update(['czy_aktywny' => false]);
        }

        Semestr::create([
            'nazwa' => $request->nazwa,
            'rok_akademicki' => $request->rok_akademicki,
            'data_rozpoczecia' => $request->data_rozpoczecia,
            'data_zakonczenia' => $request->data_zakonczenia,
            'czy_aktywny' => $czyAktywny,
            'czy_zarchiwizowany' => false,
        ]);

        return redirect()->route('semestry.index')->with('success', 'Semestr został pomyślnie dodany.');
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
        $semestr = Semestr::findOrFail($id);
        return view('semestry.edit', compact('semestr'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $semestr = Semestr::findOrFail($id);

        $request->validate([
            'nazwa' => 'required|string|max:255',
            'rok_akademicki' => 'nullable|string|max:50',
            'data_rozpoczecia' => 'nullable|date',
            'data_zakonczenia' => 'nullable|date|after_or_equal:data_rozpoczecia',
        ]);

        $czyAktywny = $request->has('czy_aktywny');

        if ($czyAktywny) {
            Semestr::where('id', '!=', $semestr->id)->update(['czy_aktywny' => false]);
        }

        $semestr->update([
            'nazwa' => $request->nazwa,
            'rok_akademicki' => $request->rok_akademicki,
            'data_rozpoczecia' => $request->data_rozpoczecia,
            'data_zakonczenia' => $request->data_zakonczenia,
            'czy_aktywny' => $czyAktywny,
            'czy_zarchiwizowany' => $request->has('czy_zarchiwizowany'),
        ]);

        return redirect()->route('semestry.index')->with('success', 'Semestr został zaktualizowany.');
    }

    /**
     * Set the specified semester as active.
     */
    public function ustawAktywny(string $id)
    {
        $semestr = Semestr::findOrFail($id);
        $semestr->ustawJakoAktywny();

        return redirect()->route('semestry.index')
            ->with('success', 'Semestr "' . $semestr->nazwa . '" został pomyślnie ustawiony jako aktywny.');
    }

    /**
     * Archive the specified semester.
     */
    public function archiwizuj(string $id)
    {
        $semestr = Semestr::findOrFail($id);
        $semestr->archiwizuj();

        return redirect()->back()
            ->with('success', 'Semestr "' . $semestr->nazwa . '" został zarchiwizowany.');
    }

    /**
     * Restore the specified semester from archive.
     */
    public function przywroc(string $id)
    {
        $semestr = Semestr::findOrFail($id);
        $semestr->przywroc();

        return redirect()->back()
            ->with('success', 'Semestr "' . $semestr->nazwa . '" został przywrócony z archiwum.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $semestr = Semestr::findOrFail($id);
        $semestr->delete();

        return redirect()->route('semestry.index')->with('success', 'Semestr został usunięty.');
    }
}
