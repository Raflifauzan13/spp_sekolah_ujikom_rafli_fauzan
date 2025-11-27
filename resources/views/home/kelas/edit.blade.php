@extends('layouts.main')
@section('content')
<div class="container-fluid">
    <div class="card my-4">
        <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
            <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3">
                <h6 class="text-white text-capitalize ps-3">Edit Data Kelas</h6>
            </div>
        </div>

        <div class="card-body px-0 pb-2">
            <div class="container">
                <form action="/kelas/{{ $kelas->id }}/update" method="post">
                    @csrf
                    @method('PUT')

                    {{-- Tingkatan --}}
                    <div class="row">
                        <div class="col-md-12">
                            <div class="input-group input-group-outline my-3">
                                <label class="form-label"></label>
                                <select name="tingkat" class="form-control">
                                    <option value="X"  {{ $kelas->tingkat == 'X' ? 'selected' : '' }}>X</option>
                                    <option value="XI" {{ $kelas->tingkat == 'XI' ? 'selected' : '' }}>XI</option>
                                    <option value="XII" {{ $kelas->tingkat == 'XII' ? 'selected' : '' }}>XII</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    {{-- Jurusan --}}
                    <div class="col-md-12">
                        <div class="input-group input-group-outline my-3">
                            <label class="form-label"></label>
                            <select name="id_jurusan" class="form-control">
                                @foreach ($jurusan as $j)
                                    <option value="{{ $j->id }}"
                                        {{ $kelas->id_jurusan == $j->id ? 'selected' : '' }}>
                                        {{ $j->nama_jurusan }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="input-group input-group-outline my-3">
                                <label class="form-label"></label>
                                <select name="rombel" class="form-control">
                                    <option value="{{ $kelas->rombel }}">1</option>
                                    <option value="{{ $kelas->rombel }}">2</option>
                                    <option value="{{ $kelas->rombel }}">3</option>
                                    <option value="{{ $kelas->rombel }}">4</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    {{-- Tombol --}}
                    <div class="d-flex justify-content-between align-items-center">
                        <button type="submit" class="btn btn-primary"><img src="{{ asset('assets/icon/floppy-disk-solid-full.svg') }}" width="20" alt="">Submit</button>
                        <a href="{{ route('kelas') }}" class="btn btn-info"><img src="{{ asset('assets/icon/arrow-left-solid-full.svg') }}" width="20" alt="">Kembali</a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection
