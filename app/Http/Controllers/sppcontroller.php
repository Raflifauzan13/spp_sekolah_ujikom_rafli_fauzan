<?php

namespace App\Http\Controllers;
use App\Models\spp;
use Illuminate\Http\Request;

class sppcontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $spp = spp::all();
        return view('home.spp.index', compact('spp'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('home.spp.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tahun_ajaran' => 'required',
            'nominal_bulanan' => 'required|max:8',
        ]);

        spp::create([
            'tahun_ajaran' => $request->tahun_ajaran,
            'nominal_bulanan' => $request->nominal_bulanan,
        ]);
        return redirect('/spp')->with('success', 'data spp berhasil di tambahkan');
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
        $spp = spp::find($id);
        return view('home.spp.edit', compact('spp'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'tahun_ajaran' => 'required',
            'nominal_bulanan' => 'required',
        ]);
        $spp = spp::find($id);
        $spp->update($request->all());
        return redirect('/spp')->with('success', 'data berhasil di ubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
