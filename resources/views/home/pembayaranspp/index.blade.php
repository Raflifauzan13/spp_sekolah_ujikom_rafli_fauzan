@extends('layouts.main')
@section('content')

<div class="container-fluid">
    <div class="card my-4">

        <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
            <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3">
                <h6 class="text-white text-capitalize ps-3">Data Pembayaran SPP</h6>
            </div>
        </div>

        <div class="card-body px-3 pb-2">

            <div class="d-flex justify-content-between mb-3">
                <a href="{{ route('pembayaranspp.create') }}" class="btn btn-primary">
                    <img src="{{ asset('assets/icon/plus-solid-full.svg') }}" width="20" alt=""> Tambah Pembayaran
                </a>
            </div>
            <div class="table-responsive p-0">
                <table id="datatable" class="table align-items-center mb-0 table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>nama petugas</th>
                            <th>Nama Siswa</th>
                            <th>SPP</th>
                            <th>Bulan</th>
                            <th>Tanggal Bayar</th>
                            <th>Nominal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($pembayaranspp as $p)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $p->user->name }}</td>
                                <td>{{ $p->siswa->nama_siswa }} - {{ $p->siswa->nis }}</td>
                                <td>{{ $p->spp->tahun_ajaran }} - {{ $p->spp->nominal_bulanan }}</td>

                                <td>{{ $p->bulan }}</td>
                                <td>{{ \Carbon\Carbon::parse($p->order_date)->format('d-m-Y') }}</td>

                                <td>Rp {{ number_format($p->jumlah_bayar, 0, ',', '.') }}</td>

                                <td>
                                    @if($p->status == 'Lunas')
                                        <span class="badge bg-success">Lunas</span>
                                    @else
                                        <span class="badge bg-warning">Pending</span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('pembayaranspp.edit', $p->id) }}" class="btn btn-warning btn-sm">
                                        <img src="{{ asset('assets/icon/pen-to-square-solid-full.svg') }}" width="20" alt="">Edit
                                    </a>
                                    <a href="{{ route('pembayaranspp.cetak', $p->id) }}" class="btn btn-sm btn-info" target="_blank"><img src="{{ asset('assets/icon/print-solid-full.svg') }}" width="20" alt="">print</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>
@endsection
