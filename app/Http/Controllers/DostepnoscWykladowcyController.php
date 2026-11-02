<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wykladowca;
use App\Models\DostepnoscWykladowcy;

class DostepnoscWykladowcyController extends Controller
{
    public function create($id)
    {
        $wykladowca = Wykladowca::findOrFail($id);

        return view('dostepnosc.create', compact('wykladowca'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'wykladowca_id' => 'required',
            'dzien' => 'required',
            'od' => 'required',
            'do' => 'required'
        ]);

        DostepnoscWykladowcy::create($request->all());

        return redirect()->route('wykladowcy.index');
    }
    public function index($id)
{
    $wykladowca = Wykladowca::findOrFail($id);

    $dostepnosci = DostepnoscWykladowcy::where(
        'wykladowca_id',
        $id
    )->get();

    return view(
        'dostepnosc.index',
        compact('wykladowca', 'dostepnosci')
    );
}
public function edit($id)
{
    $dostepnosc = DostepnoscWykladowcy::findOrFail($id);

    return view(
        'dostepnosc.edit',
        compact('dostepnosc')
    );
}

public function update(Request $request, $id)
{
    $dostepnosc = DostepnoscWykladowcy::findOrFail($id);

    $dostepnosc->update([
        'dzien' => $request->dzien,
        'od' => $request->od,
        'do' => $request->do,
    ]);

    return redirect()->route(
        'dostepnosc.index',
        $dostepnosc->wykladowca_id
    );
}

public function destroy($id)
{
    $dostepnosc = DostepnoscWykladowcy::findOrFail($id);

    $wykladowca_id = $dostepnosc->wykladowca_id;

    $dostepnosc->delete();

    return redirect()->route(
        'dostepnosc.index',
        $wykladowca_id
    );
}
}