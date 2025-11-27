@extends('layouts.main')
@section('content')
<div class="container-fluid py-4">
    <div class="card my-4">
        <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
            <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3">
                <h6 class="text-white text-capitalize ps-3">Edit user</h6>
            </div>
        </div>
        <div class="card-body px-0 pb-2">
            <div class="container">
                <form action="{{ route('user.update', $users->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-12">
                            <div class="input-group input-group-outline my-3">
                                <label class="form-label"></label>
                                <input type="text" name="name" id="email" class="form-control" value="{{ old('name', $users->name ) }}">
                            </div>
                            @error('name')
                                <span class="text-danger text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-12">
                            <div class="input-group input-group-outline my-3">
                                <label class="form-label"></label>
                                <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $users->email ) }}">
                            </div>
                            @error('email')
                                <span class="text-danger text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-12">
                            <div class="input-group input-group-outline my-3">
                                <label class="form-label"></label>
                                <input type="password" name="password" class="form-control" value="{{ old('password', $users->password ) }}">
                            </div>
                            @error('password')
                                <span class="text-danger text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-md-12">
                            <div class="input-group input-group-outline my-3">
                                <label for="usertype" class="form-label"></label>
                                <select name="usertype" id="usertype" class="form-control">
                                <option value="admin" {{ old('usertype', $users->usertype) }}>admin</option>
                                <option value="kasir" {{ old('usertype', $users->usertype) }}>kasir</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary"><img src="{{ asset('assets/icon/floppy-disk-solid-full.svg') }}" width="20" alt="">Update</button>
                    <a href="{{ route('user') }}" class="btn btn-secondary"><img src="{{ asset('assets/icon/arrow-left-solid-full.svg') }}" width="20" alt=""> kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
