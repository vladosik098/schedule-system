<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kierunek;

class KierunekController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kierunki = Kierunek::all();
        return view('kierunki.index', compact('kierunki'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('kierunki.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Kierunek::create($request->all());
        return redirect('/kierunki');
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
        $kierunek = Kierunek::findOrFail($id);
        return view('kierunki.edit', compact('kierunek'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $kierunek = Kierunek::findOrFail($id);
        $kierunek->update($request->all());

        return redirect('/kierunki');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
    $kierunek = Kierunek::findOrFail($id);
    $kierunek->delete();

    return redirect('/kierunki');
    }
}
