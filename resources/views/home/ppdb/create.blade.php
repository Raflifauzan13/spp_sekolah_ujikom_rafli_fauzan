@extends('layouts.main')
@section('content')
         <div class="container-fluid">
         <div class="card my-4">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
              <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3">
                <h6 class="text-white text-capitalize ps-3">tambah data ppdb</h6>
              </div>
            </div>
            <div class="card-body px-0 pb-2">
              <div class="container">
                <form action="{{ route('ppdb.store') }}" method="post">
                    @csrf
                <div class="row">
                    <div class="col-md-12">
                        <div class="input-group input-group-outline my-3">
                        <label class="form-label"></label>
                        <input type="text" name="nama_ppdb" id="nama_ppdb" class="form-control" placeholder="nama_ppdb" required>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="input-group input-group-outline my-3">
                        <label class="form-label"></label>
                        <input type="number" name="nominal" id="nominal" class="form-control" placeholder="nominal" required>
                        </div>
                    </div>
                </div>
                <div class="justify-content-between align-item-center">
                <button type="submit" class="btn btn-primary"> <img src="{{ asset('assets/icon/floppy-disk-solid-full.svg') }}" width="20" alt="">Submit</button>
                <a href="/ppdb" class="btn btn-info"><img src="{{ asset('assets/icon/arrow-left-solid-full.svg') }}" width="20" alt="">kembali</a>
                </div>
                </form>

              </div>
            </div>
          </div>
        </div>
         </div>
          <!-- end of form -->

@endsection
