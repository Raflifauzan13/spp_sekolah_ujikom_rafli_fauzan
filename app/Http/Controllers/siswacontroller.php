<?php

namespace App\Http\Controllers;
use App\Models\siswa;
use App\Models\kelas;
use Illuminate\Http\Request;

class siswacontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $siswa = siswa::all();
        $kelas = kelas::all();
        return view('home.siswa.index', compact('siswa', 'kelas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $siswa = siswa::all();
        $kelas = kelas::all();
        return view('home.siswa.create', compact('siswa', 'kelas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'nama_siswa' => 'required',
        'nis' => 'required|digits:8|unique:siswa,nis',
        'id_kelas' => 'required|exists:kelas,id',
        'jenis_kelamin' => 'required',

    ]);

    siswa::create([
        'nama_siswa' => $request->nama_siswa,
        'nis' => $request->nis,
        'id_kelas' => $request->id_kelas,
        'jenis_kelamin' => $request->jenis_kelamin,

    ]);

    return redirect('/siswa')->with('success', 'data siswa berhasil di tambahkan');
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
    // SiswaController.php

    public function edit($id)
    {
        $siswa = Siswa::findOrFail($id);
        $kelas = Kelas::all();
        return view('home.siswa.edit', compact('siswa', 'kelas'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_siswa' => 'required',
            'nis' => 'required|unique:siswa,nis,' . $id,
            'jenis_kelamin' => 'required',
            'id_kelas' => 'required'
        ]);

        $siswa = Siswa::findOrFail($id);
        $siswa->update($request->all());

        return redirect()->route('siswa')->with('success', 'Data siswa berhasil diupdate');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $siswa = siswa::find($id);
        $siswa->delete();
        return redirect()->route('siswa')->with('success', 'data berhasil di hapus');
    }
}
