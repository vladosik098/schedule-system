<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wykladowca;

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
    public function plan($id)
{
    $wykladowca = Wykladowca::findOrFail($id);

    $zajecia = $wykladowca->przedmioty;

    return view('wykladowcy.plan', compact('wykladowca', 'zajecia'));
}
}
