<?php

namespace App\Http\Controllers;
use App\Models\pembayaranppdb;
use App\Models\user;
use App\Models\ppdb;
use App\Models\siswa;
use Illuminate\Http\Request;

class pembayaranppdbcontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pembayaranppdb = pembayaranppdb::all();
        $user = user::all();
        $ppdb = ppdb::all();
        $siswa = siswa::all();
        return view('home.pembayaranppdb.index', compact('pembayaranppdb', 'user', 'ppdb', 'siswa'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = user::all();
        $siswa = siswa::all();
        $ppdb = ppdb::all();
        return view('home.pembayaranppdb.create', compact('user', 'siswa', 'ppdb'));
    }

    public function cetak($id)
    {
        $pembayaran = Pembayaranppdb::with('siswa', 'ppdb' )->findOrFail($id);
        return view('home.pembayaranppdb.struk', compact('pembayaran'));
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_siswa' => 'required',
            'id_ppdb' => 'required',
            'nominal' => 'required',
            'status' => 'required',
        ]);
    $nominalPpdb = max(0, $nominalPpdb);
    $status = ($request->jumlah_bayar = $nominalPpdb) ? 'Lunas' : 'Belum Lunas';
        pembayaranppdb::create([
            'id_user' => auth()->id(),
            'id_ppdb' => $request->id_ppdb,
            'id_siswa' => $request->id_siswa,
            'nominal' => $request->nominal,
            'status' => $status,
            'order_date' => now(),
        ]);
        return redirect('/pembayaranppdb')->with('success', 'data berhasil di tambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $pembayaranppdb = pembayaranppdb::find($id);
        $ppdb = ppdb::all();
        $siswa = siswa::all();
        return view('home.pembayaranppdb.edit', compact('pembayaranppdb', 'ppdb', 'siswa'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'id_siswa' => 'required',
            'id_ppdb' => 'required',
            'nominal' => 'required|min:7',
            'status' => 'required',
        ]);
        $pembayaranppdb = pembayaranppdb::find($id);
        $pembayaranppdb->update([
            'id_siswa' => $request->id_siswa,
            'id_ppdb' => $request->id_ppdb,
            'nominal' => $request->nominal,
            'status' => $request->status,
            'order_date' => now(),
        ]);
        return redirect('/pembayaranppdb')->with('success', 'data berhasil di ubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
