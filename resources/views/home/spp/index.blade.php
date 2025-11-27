@extends('layouts.main')
@section('content')
<div class="card my-4">
    <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
        <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3 w-100 d-flex justify-content-between align-items-center px-3">
            <h6 class="text-white text-capitalize mb-0">Data spp</h6>
            <a href="{{ route('spp.create') }}" class="btn btn-light btn-sm font-weight-bold"><img src="{{ asset('assets/icon/plus-solid-full.svg') }}" alt="" width="20"> tambah data spp</a>
        </div>
    </div>
    <div class="card-body px-0 pb-2">
        <div class="table-responsive p-0">
            <table id="datatable"  class="table align-items-center mb-0">
                <thead>
                    <tr>
                        <th class="text-uppercase text-xxs font-weight-bolder opacity-7">No</th>
                        <th class="text-uppercase text-xxs font-weight-bolder opacity-7 ps-2">tahun ajaran</th>
                        <th class="text-uppercase text-xxs font-weight-bolder opacity-7 ps-2">nominal_bulanan</th>
                        <th class="text-uppercase text-xxs font-weight-bolder opacity-7 ps-2">aksi</th>
                </thead>
                <tbody>
                    @foreach ($spp as $p)
                        <tr>
                            <td>
                                <div class="d-flex px-2 py-1 align-items-center">

                                    <div class="d-flex flex-column justify-content-center">
                                        <h6 class="mb-0 text-sm">{{ $loop->iteration }}</h6>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <p class="text-xs font-weight-bold mb-0">{{ $p->tahun_ajaran }}</p>
                            </td>
                            <td>
                                <p class="text-xs font-weight-bold mb-0">{{ $p->nominal_bulanan }}</p>
                            </td>
                            <td class="align-middle">
                                <a href="/spp/{{ $p->id }}/edit" class="btn btn-info font-weight-bold text-xs"><img src="{{ asset('assets/icon/pen-to-square-solid-full.svg') }}" alt="" width="20">edit</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection


