@extends('layouts.main')
@section('content')
<div class="container-fluid py-4">
    <div class="card my-4">
        <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
            <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3">
                <h6 class="text-white text-capitalize ps-3">Edit ppdb</h6>
            </div>
        </div>
        <div class="card-body px-0 pb-2">
            <div class="container">
                <form action="{{ route('ppdb.update', $ppdb->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-12">
                            <div class="input-group input-group-outline my-3">
                                <label class="form-label"></label>
                                <input type="text" name="nama_ppdb" class="form-control" value="{{ old('nama_ppdb', $ppdb->nama_ppdb) }}">
                            </div>
                            @error('nama_ppdb')
                                <span class="text-danger text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="input-group input-group-outline my-3">
                                <label class="form-label"></label>
                                <input type="number" name="nominal" class="form-control" value="{{ old('nominal', $ppdb->nominal) }}">
                            </div>
                            @error('nominal')
                                <span class="text-danger text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary"><img src="{{ asset('assets/icon/floppy-disk-solid-full.svg') }}" width="20" alt="">Update</button>
                    <a href="{{ route('ppdb') }}" class="btn btn-secondary"><img src="{{ asset('assets/icon/arrow-left-solid-full.svg') }}" width="20" alt=""> Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
