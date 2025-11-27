<?php

namespace App\Http\Controllers;
use App\Models\jurusan;
use App\Models\kelas;
use Illuminate\Http\Request;

class kelascontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $jurusan = jurusan::all();
        $kelas = kelas::all();
        return view('home.kelas.index', compact('jurusan', 'kelas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $jurusan = jurusan::all();
        return view('home.kelas.create', compact('jurusan'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tingkat' => 'required',
            'id_jurusan' => 'required',
            'rombel' => 'required',
        ]);

        kelas::create([
            'tingkat' => $request->tingkat,
            'id_jurusan' => $request->id_jurusan,
            'rombel' => $request->rombel,
        ]);
        return redirect('/kelas')->with('success', 'data kelas berhasil di tambahkan');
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
        $jurusan = jurusan::all();
        $kelas = kelas::find($id);
        return view('home.kelas.edit', compact('jurusan', 'kelas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'tingkat' => 'required',
            'id_jurusan' => 'required',
            'rombel' => 'required',
        ]);

        $kelas = kelas::find($id);

        $kelas->update([
            'tingkat' => $request->tingkat,
            'id_jurusan' => $request->id_jurusan,
            'rombel' => $request->rombel,
        ]);
        return redirect('/kelas')->with('success', 'data berhasil di ubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
