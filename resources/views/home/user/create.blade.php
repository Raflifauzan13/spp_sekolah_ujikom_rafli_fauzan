@extends('layouts.main')
@section('content')
         <div class="container-fluid">
         <div class="card my-4">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
              <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3">
                <h6 class="text-white text-capitalize ps-3">tambah data user</h6>
              </div>
            </div>
            <div class="card-body px-0 pb-2">
              <div class="container">
                <form action="/user/simpan" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-12">
                        <div class="input-group input-group-outline my-3">
                        <label class="form-label"></label>
                        <input type="text" name="name" id="name" class="form-control" placeholder="name" >
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="input-group input-group-outline my-3">
                        <label class="form-label"></label>
                        <input type="email" name="email" id="email" class="form-control" placeholder="email">
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="input-group input-group-outline my-3">
                        <label class="form-label"></label>
                        <input type="password" name="password"  id="password" class="form-control" placeholder="masukan password">
                        </div>
                    </div>
                    <div class="col-md-12">
                    <label class="form-label">usertype</label>
                        <div class="input-group input-group-outline mb-3">
                        <select name="usertype" id="usertype" class="form-control">
                            <option value="admin">admin</option>
                            <option value="kasir">kasir</option>
                        </select>
                        </div>
                    </div>

                </div>
                <div class="justify-content-between align-item-center">
                <button type="submit" class="btn btn-primary"><img src="{{ asset('assets/icon/floppy-disk-solid-full.svg') }}" alt="" width="20">Submit</button>
                <a href="/user" class="btn btn-info"><img src="{{ asset('assets/icon/arrow-left-solid-full.svg') }}" alt="" width="20">  kembali</a>
                </div>
                </form>

              </div>
            </div>
          </div>
        </div>
    </div>
>


@endsection
