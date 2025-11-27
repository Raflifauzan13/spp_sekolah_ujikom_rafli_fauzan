@extends('layouts.main')

@section('content')
<div class="container-fluid">
    <div class="card my-4">
        <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
            <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3">
                <h6 class="text-white text-capitalize ps-3">Tambah Pembayaran PPDB</h6>
            </div>
        </div>

        <div class="card-body px-4 pb-4">
            <form action="{{ route('pembayaranppdb.store') }}" method="POST">
                @csrf

                <div class="input-group input-group-outline my-3">
                    <select name="id_siswa" id="id_siswa" class="form-control select2" required>
                        <option value="">-- Pilih Siswa --</option>
                        @foreach($siswa as $s)
                            <option value="{{ $s->id }}">{{ $s->nama_siswa }} ({{ $s->nis }})</option>
                        @endforeach
                    </select>
                    <label class="form-label"></label>
                </div>

                {{-- PPDB --}}
                <div class="input-group input-group-outline my-3">
                    <select name="id_ppdb" id="id_ppdb" class="form-control select2" required>
                        <option value="">-- Pilih PPDB --</option>
                        @foreach($ppdb as $p)
                            <option value="{{ $p->id }}">{{ $p->nama_ppdb }} - Rp {{ number_format($p->nominal, 0, ',', '.') }}</option>
                        @endforeach
                    </select>
                    <label class="form-label"></label>
                </div>

                <div class="input-group input-group-outline my-3">
                    <input type="number" name="nominal" id="nominal" class="form-control" placeholder="Nominal Pembayaran" required>
                    <label class="form-label"></label>
                </div>
                <div class="input-group input-group-outline my-3">
                    <select name="status" id="status" class="form-control" required>
                        <option value="">-- Pilih Status --</option>
                        <option value="pending">belum lunas</option>
                        <option value="paid">lunas</option>
                    </select>
                    <label class="form-label"></label>
                </div>

                <button class="btn btn-primary" type="submit">Simpan</button>
                <a href="{{ route('pembayaranppdb') }}" class="btn btn-info">Kembali</a>
            </form>
        </div>
    </div>
</div>
@endsection
