<?php

namespace App\Http\Controllers;
use App\Models\jurusan;
use Illuminate\Http\Request;

class jurusancontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $jurusan = jurusan::all();
        return view('home.jurusan.index', compact('jurusan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('home.jurusan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_jurusan' => 'required',
        ]);

        jurusan::create([
            'nama_jurusan' => $request->nama_jurusan,
        ]);
        return redirect('/jurusan')->with('success', 'data jurusan berhasil di tambahkan');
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
        $jurusan = jurusan::find($id);
        return view('home.jurusan.edit', compact('jurusan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_jurusan',
        ]);
        $jurusan = jurusan::find($id);

        $jurusan->update([
            'nama_jurusan' => $request->nama_jurusan,
        ]);
        return redirect('/jurusan')->with('success', 'jurusan berhasil di simpan');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
