<?php

namespace App\Http\Controllers;
use App\Models\Siswa;
use App\Models\DiscountSiswa;
use Illuminate\Http\Request;

class DiscountSiswacontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $discounts = DiscountSiswa::all();
        $siswa = siswa::all();
        return view('home.discount_siswa.index', compact('discounts', 'siswa'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $siswa = Siswa::all();
        return view('home.discount_siswa.create', compact('siswa'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_siswa'       => 'required|integer',
            'prestasi'       => 'required|string|max:255',
            'tipe'           => 'required|in:nominal,semester',
            'total_discount' => 'nullable|numeric|min:0',
            'semester'       => 'nullable|string|max:20',
        ]);

        // Pastikan tipe semester harus memiliki semester
        if($request->tipe == 'semester' && !$request->semester){
            return back()->withErrors(['semester' => 'Semester harus diisi jika tipe diskon semester']);
        }

        DiscountSiswa::create($request->all());

        return redirect()->route('discountsiswa')
                         ->with('success', 'Diskon siswa berhasil ditambahkan!');
    }


    public function edit(string $id)
    {
        $discount = DiscountSiswa::findOrFail($id);
        $siswa    = Siswa::all();

        return view('home.discount_siswa.edit', compact('discount', 'siswa'));
    }


    public function update(Request $request, string $id)
    {
        $request->validate([
            'id_siswa'       => 'required|integer',
            'prestasi'       => 'required|string|max:255',
            'tipe'           => 'required|in:nominal,semester',
            'total_discount' => 'nullable|numeric|min:0',
            'semester'       => 'nullable|string|max:20',
        ]);

        if($request->tipe == 'semester' && !$request->semester){
            return back()->withErrors(['semester' => 'Semester harus diisi jika tipe diskon semester']);
        }

        $discount = DiscountSiswa::findOrFail($id);
        $discount->update($request->all());

        return redirect()->route('discountsiswa')
                         ->with('success', 'Diskon siswa berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $discount = DiscountSiswa::findOrFail($id);
        $discount->delete();
        return redirect()->route('discountsiswa')
                         ->with('success', 'Diskon siswa berhasil dihapus!');
    }
}
