<?php

namespace App\Http\Controllers;

use App\Models\PembayaranSpp;
use App\Models\User;
use App\Models\Siswa;
use App\Models\Spp;
use App\Models\DiscountSiswa;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class PembayaranSppController extends Controller
{
    public function index()
    {
        $pembayaranspp = PembayaranSpp::with(['siswa', 'spp', 'discount', 'user'])->get();
        return view('home.pembayaranspp.index', compact('pembayaranspp'));
    }

    public function create()
    {
        $siswa = Siswa::all();
        $spp = Spp::all();
        $discounts = DiscountSiswa::all();
        return view('home.pembayaranspp.create', compact('siswa','spp','discounts'));
    }

    public function cetakStruk($id)
    {
        $pembayaran = PembayaranSpp::with('siswa', 'spp', 'discount')->findOrFail($id);
        return view('home.pembayaranspp.struk', compact('pembayaran'));
    }

    public function store(Request $request)
{
    $request->validate([
        'id_siswa' => 'required|exists:siswa,id',
        'id_spp' => 'required|exists:spps,id',
        'bulan' => 'required|array|min:1',
        'bulan.*' => 'string',
        'jumlah_bayar' => 'required|numeric|min:0',
        'id_discount_siswa' => 'nullable|exists:discount_siswa,id',
    ]);

    $spp = Spp::findOrFail($request->id_spp);
    $nominalPerBulan = $spp->nominal_bulanan;

    if ($request->id_discount_siswa) {
        $discount = DiscountSiswa::find($request->id_discount_siswa);
        if ($discount) {
            if ($discount->tipe === 'nominal') {
                $nominalPerBulan = $nominalPerBulan * (1 - ($discount->total_discount / 100));
            }
            elseif ($discount->tipe === 'semester') {
                $nominalPerBulan = 0;
            }
        }
    }

    $sudahdibayar = pembayaranspp::where('id_user', $request->id_user)
                    ->where('id_spp', $request->id_spp)
                    ->where('id_siswa', $request->id_siswa)
                    ->where('status', 'lunas')
                    ->whereIn('bulan', $request->bulan)
                    ->exists();
    if($sudahdibayar)
    {
        return back()->withInput()->with('error', 'bulan ini sudah di bayar');
    }

    $nominalPerBulan = max(0, $nominalPerBulan);
    $totalNominal = $nominalPerBulan * count($request->bulan);
    $status = ($request->jumlah_bayar >= $totalNominal) ? 'Lunas' : 'Belum Lunas';
    $jumlahBayarPerBulan = count($request->bulan) > 0
        ? $request->jumlah_bayar / count($request->bulan)
        : 0;
        if ( $jumlahBayarPerBulan > $nominalPerBulan)
        {
            return back()->withInput()->with('error', 'jumlah bayar melebihi nominal yg harus di bayar');
        }


    foreach ($request->bulan as $bulan) {
        PembayaranSpp::create([
            'id_user' => auth()->id(),
            'id_siswa' => $request->id_siswa,
            'id_spp' => $request->id_spp,
            'id_discount_siswa' => $request->id_discount_siswa,
            'bulan' => $bulan,
            'final_nominal' => $nominalPerBulan,
            'jumlah_bayar' => $jumlahBayarPerBulan,
            'status' => $status,
            'order_date' => now(),
        ]);
    }

    return redirect()->route('pembayaranspp')->with('success', 'Pembayaran berhasil disimpan!');
}



    public function edit($id)
    {
        $pembayaran = PembayaranSpp::findOrFail($id);
        $siswa = Siswa::all();
        $spp = Spp::all();
        $discounts = DiscountSiswa::all();
        return view('home.pembayaranspp.edit', compact('pembayaran', 'siswa', 'spp', 'discounts'));
    }

    public function update(Request $request, $id)
{
    $request->validate([
        'id_siswa' => 'required|exists:siswa,id',
        'id_spp' => 'required|exists:spps,id',
        'bulan' => 'required|array|min:1',
        'bulan.*' => 'string',
        'jumlah_bayar' => 'required|numeric|min:0',
        'id_discount_siswa' => 'nullable|exists:discount_siswa,id',
    ]);

    $pembayaran = PembayaranSpp::findOrFail($id);

    $spp = Spp::findOrFail($request->id_spp);
    $nominalPerBulan = $spp->nominal_bulanan;

    if ($request->id_discount_siswa) {
        $discount = DiscountSiswa::find($request->id_discount_siswa);

        if ($discount) {
            if ($discount->tipe === 'nominal') {
                $nominalPerBulan -= $discount->total_discount;
            } elseif ($discount->tipe === 'persentase') {
                $nominalPerBulan -= ($nominalPerBulan * ($discount->total_discount / 100));
            } elseif ($discount->tipe === 'semester') {
                $nominalPerBulan = 0;
            }
        }
    }

    $nominalPerBulan = max(0, $nominalPerBulan);
       $totalNominal = $nominalPerBulan * count($request->bulan);
    $status = ($request->jumlah_bayar >= $totalNominal) ? 'Lunas' : 'Belum Lunas';
    $jumlahBayarPerBulan = count($request->bulan) > 0
        ? $request->jumlah_bayar / count($request->bulan)
        : 0;

    $pembayaran->update([
        'id_siswa' => $request->id_siswa,
        'id_spp' => $request->id_spp,
        'id_discount_siswa' => $request->id_discount_siswa,
        'bulan' => $request->bulan,
        'final_nominal' => $nominalPerBulan,
        'jumlah_bayar' => $jumlahBayarPerBulan,
        'status' => $status,
    ]);

    return redirect()->route('pembayaranspp')->with('success', 'Data pembayaran berhasil diperbarui!');
}


    public function destroy($id)
    {
        $pembayaran = PembayaranSpp::findOrFail($id);
        $pembayaran->delete();
        return redirect()->route('pembayaranspp')->with('success', 'Pembayaran berhasil dihapus!');
    }
}



