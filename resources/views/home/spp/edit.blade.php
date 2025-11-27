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
                <form action="/spp/{{ $spp->id }}/update" method="post">
                    @csrf
                    @method('PUT')

                    <div class="row">
                    <div class="col-md-12">
                        <div class="input-group input-group-outline my-3">
                        <label class="form-label"></label>
                        <select name="tahun_ajaran" id="tahun_ajaran" class="form-control" value="{{ old('tahun_ajaran', $spp->tahun_ajaran) }}">
                        </select>
                        </div>
                    </div>
                </div>
                    <div class="row">
                    <div class="col-md-12">
                        <div class="input-group input-group-outline my-3">
                        <label class="form-label"></label>
                        <input type="number" name="nominal_bulanan" id="nominal_bulanan" class="form-control" placeholder="nominal_bulanan" value="{{ old('nominal_bulanan',$spp->nominal_bulanan) }}" >
                        </div>
                    </div>
                </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <button type="submit" class="btn btn-primary">Submit</button>
                        <a href="{{ route('kelas') }}" class="btn btn-info">Kembali</a>
                    </div>

                </form>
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
