<?php
namespace App\Http\Controllers;
use App\Models\Grupa;
use App\Models\Kierunek;
use App\Models\Przedmiot;
use App\Models\Semestr;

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

        if ($request->filled('semestr_id')) {
            $query->where('semestr_id', $request->semestr_id);
        }

        $zajecia = $query->with(['wykladowca', 'sala', 'semestr'])->get();
        $semestry = Semestr::orderBy('data_rozpoczecia', 'desc')->get();

        return view('grupy.plan', compact('grupa', 'zajecia', 'semestry'));
    }
}
