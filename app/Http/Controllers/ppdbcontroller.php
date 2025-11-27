<?php

namespace App\Http\Controllers;
use App\Models\ppdb;
use Illuminate\Http\Request;

class ppdbcontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ppdb = ppdb::all();
        return view('home.ppdb.index', compact('ppdb'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('home.ppdb.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_ppdb' => 'required|min:5',
            'nominal' => 'required',
        ]);

        ppdb::create([
            'nama_ppdb' => $request->nama_ppdb,
            'nominal' => $request->nominal,
        ]);
        return redirect('/ppdb')->with('success', 'data ppdb berhasil di tambahkan');
    }


    public function show(string $id)
    {

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $ppdb = ppdb::find($id);
        return view('home.ppdb.edit', compact('ppdb'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_ppdb' => 'required',
            'nominal' => 'required',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $ppdb = ppdb::find($id);
        $ppdb->delete();
        return redirect()->route('ppdb')->with('success', 'data berhasil di hapus');
    }
}
