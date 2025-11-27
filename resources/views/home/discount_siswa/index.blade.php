@extends('layouts.main')
@section('content')

<div class="card my-4">
    <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
        <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3 w-100 d-flex justify-content-between align-items-center px-3">
            <h6 class="text-white text-capitalize mb-0">Data Discount Siswa</h6>
            <a href="{{ route('discount_siswa.create') }}" class="btn btn-light btn-sm font-weight-bold"><img src="{{ asset('assets/icon/plus-solid-full.svg') }}" alt="" width="20">Tambah Discount</a>
        </div>
    </div>
    <div class="card-body px-0 pb-2">
        <div class="table-responsive p-0">
            <table id="datatable" class="table align-items-center mb-0">
                <thead>
                    <tr>
                        <th class="text-uppercase text-xxs font-weight-bolder opacity-7">No</th>
                        <th class="text-uppercase text-xxs font-weight-bolder opacity-7 ps-2">Nama Siswa</th>
                        <th class="text-uppercase text-xxs font-weight-bolder opacity-7 ps-2">Prestasi</th>
                        <th class="text-uppercase text-xxs font-weight-bolder opacity-7 ps-2">Tipe</th>
                        <th class="text-uppercase text-xxs font-weight-bolder opacity-7 ps-2">Total Discount</th>
                        <th class="text-uppercase text-xxs font-weight-bolder opacity-7 ps-2">Semester</th>
                        <th class="text-uppercase text-xxs font-weight-bolder opacity-7 ps-2 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($discounts as $discount)
                        <tr>
                            <td>
                                <div class="d-flex px-2 py-1 align-items-center">
                                    <div class="d-flex flex-column justify-content-center">
                                        <h6 class="mb-0 text-sm">{{ $loop->iteration }}</h6>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <p class="text-xs font-weight-bold mb-0">{{ $discount->siswa->nama_siswa ?? '-' }}</p>
                            </td>
                            <td>
                                <p class="text-xs font-weight-bold mb-0">{{ $discount->prestasi }}</p>
                            </td>
                            <td>
                                <p class="text-xs font-weight-bold mb-0">{{ ucfirst($discount->tipe) }}</p>
                            </td>
                            <td>
                                <p class="text-xs font-weight-bold mb-0">
                                    {{ $discount->tipe == 'nominal' ? $discount->total_discount . '%' : '-' }}
                                </p>
                            </td>
                            <td>
                                <p class="text-xs font-weight-bold mb-0">
                                    {{ $discount->tipe == 'semester' ? $discount->semester : '-' }}
                                </p>
                            </td>
                            <td class="align-middle text-center">
                                <a href="{{ route('discount_siswa.edit', $discount->id) }}" class="btn btn-info font-weight-bold text-xs btn-sm"><img src="{{ asset('assets/icon/pen-to-square-solid-full.svg') }}" width="20" alt="">Edit</a>
                                <form action="{{ route('discount_siswa.destroy', $discount->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger font-weight-bold text-xs btn-delete btn-sm"> <img src="{{ asset('assets/icon/delete-left-solid-full.svg') }}" width="20" alt=""> Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    @if($discounts->isEmpty())
                        <tr>
                            <td colspan="7" class="text-center py-3">Tidak ada data discount siswa.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
