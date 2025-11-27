@extends('layouts.main')
@section('content')
         <div class="container-fluid">
         <div class="card my-4">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
              <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3">
                <h6 class="text-white text-capitalize ps-3">tambah data jurusan</h6>
              </div>
            </div>
            <div class="card-body px-0 pb-2">
              <div class="container">
                <form action="{{ route('spp.store') }}" method="post">
                    @csrf
                <div class="row">
                    <div class="col-md-12">
                        <div class="input-group input-group-outline my-3">
                        <label class="form-label"></label>
                        <select name="tahun_ajaran" id="tahun_ajaran" class="form-control" required>
</select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="input-group input-group-outline my-3">
                        <label class="form-label"></label>
                        <input type="number" name="nominal_bulanan" id="nominal_bulanan" class="form-control" placeholder="nominal_bulanan" >
                        </div>
                    </div>
                </div>
                <div class="justify-content-between align-item-center">
                <button type="submit" class="btn btn-primary"><img src="{{ asset('assets/icon/floppy-disk-solid-full.svg') }}" width="20" alt="">Submit</button>
                <a href="/spp" class="btn btn-info"><img src="{{ asset('assets/icon/arrow-left-solid-full.svg') }}" width="20" alt="">kembali</a>
                </div>
                </form>

              </div>
            </div>
          </div>
        </div>
    </div>

<script>
          let select = document.getElementById('tahun_ajaran');
let tahunSekarang = new Date().getFullYear();
let tahunAkhir = tahunSekarang + 20;

for (let t = tahunSekarang; t <= tahunAkhir; t++) {
    let ta = `${t}-${t+1}`;
    let option = document.createElement('option');
    option.value = ta;
    option.text = ta;
    select.add(option);
}
</script>

@endsection
