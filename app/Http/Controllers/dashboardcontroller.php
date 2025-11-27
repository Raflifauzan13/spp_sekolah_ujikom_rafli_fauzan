<?php

namespace App\Http\Controllers;
use App\Models\siswa;
use App\Models\kelas;
use App\Models\jurusan;
use App\Models\pembayaranspp;
use App\Models\pembayaranppdb;
use App\Models\discountsiswa;
use Illuminate\Http\Request;

class dashboardcontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    $totalSiswa = Siswa::count();
    $totalKelas = Kelas::count();
    $totalJurusan = Jurusan::count();
    $totaldiscountsiswa = discountsiswa::count();
    $totalPembayaransppHariIni = Pembayaranspp::whereDate('created_at', today())->sum('jumlah_bayar');
    $totalPembayaranppdbHariIni = Pembayaranppdb::whereDate('created_at', today())->sum('nominal');

    $sudahBayar = Pembayaranspp::distinct('id_siswa')->count('id_siswa');
    $belumBayar = Siswa::count() - $sudahBayar;

    return view('home.dashboard', compact(
        'totalSiswa',
        'totalKelas',
        'totalJurusan',
        'totaldiscountsiswa',
        'totalPembayaransppHariIni',
        'sudahBayar',
        'belumBayar',
    ));
}


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
