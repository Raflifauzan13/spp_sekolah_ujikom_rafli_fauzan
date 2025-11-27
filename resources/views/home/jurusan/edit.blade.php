@extends('layouts.main')
@section('content')
<div class="container-fluid py-4">
    <div class="card my-4">
        <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
            <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3">
                <h6 class="text-white text-capitalize ps-3">Edit Jurusan</h6>
            </div>
        </div>
        <div class="card-body px-0 pb-2">
            <div class="container">
                <form action="{{ route('jurusan.update', $jurusan->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-12">
                            <div class="input-group input-group-outline my-3">
                                <label class="form-label"></label>
                                <input type="text" name="nama_jurusan" class="form-control" value="{{ old('nama_jurusan', $jurusan->nama_jurusan) }}">
                            </div>
                            @error('nama_jurusan')
                                <span class="text-danger text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary"><img src="{{ asset('assets/icon/floppy-disk-solid-full.svg') }}" width="20" alt="">Update</button>
                    <a href="{{ route('jurusan') }}" class="btn btn-secondary"><img src="{{ asset('assets/icon/arrow-left-solid-full.svg') }}" width="20" alt=""> kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
