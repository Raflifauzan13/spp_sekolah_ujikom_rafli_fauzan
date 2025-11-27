@extends('layouts.main')
@section('content')
<div class="container-fluid py-4">
    <div class="card my-4">
        <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
            <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3">
                <h6 class="text-white text-capitalize ps-3">Tambah Discount Siswa</h6>
            </div>
        </div>
        <div class="card-body px-0 pb-2">
            <div class="container">
                <form action="{{ route('discount_siswa.store') }}" method="POST">
                    @csrf

                    <div class="row">
                        <div class="col-md-12">
                            <div class="input-group input-group-outline my-3">
                                <label class="form-label"></label>
                                <select name="id_siswa" class="form-control select2">
                                    <option value="">-- Pilih Siswa --</option>
                                    @foreach($siswa as $s)
                                        <option value="{{ $s->id }}" {{ old('id_siswa') == $s->id ? 'selected' : '' }}>
                                            {{ $s->nama_siswa }} - {{ $s->kelas->tingkat }} - {{ $s->kelas->jurusan->nama_jurusan }} - {{ $s->kelas->rombel }} - {{ $s->nis }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @error('id_siswa')
                                <span class="text-danger text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-md-12">
                            <div class="input-group input-group-outline my-3">
                                <label class="form-label"></label>
                                <input type="text" name="prestasi" class="form-control" value="{{ old('prestasi') }}">
                            </div>
                            @error('prestasi')
                                <span class="text-danger text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-md-12">
                            <div class="input-group input-group-outline my-3">
                                <label class="form-label"></label>
                                <select name="tipe" class="form-control" id="tipe_diskon">
                                    <option value="nominal" {{ old('tipe') == 'nominal' ? 'selected' : '' }}>Nominal</option>
                                    <option value="semester" {{ old('tipe') == 'semester' ? 'selected' : '' }}>Semester</option>
                                </select>
                            </div>
                            @error('tipe')
                                <span class="text-danger text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-md-12" id="div_nominal" style="{{ old('tipe') == 'semester' ? 'display:none' : '' }}">
                            <div class="input-group input-group-outline my-3">
                                <label class="form-label"></label>
                                <input type="number" name="total_discount" class="form-control" value="{{ old('total_discount') }}" placeholder="discount">
                            </div>
                            @error('total_discount')
                                <span class="text-danger text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-md-12" id="div_semester" style="{{ old('tipe') == 'semester' ? '' : 'display:none' }}">
                            <div class="input-group input-group-outline my-3">
                                <label class="form-label"></label>
                                <input type="text" name="semester" class="form-control" value="{{ old('semester') }}">
                            </div>
                            @error('semester')
                                <span class="text-danger text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>
                    <div class="justify-content-between d-flex align-item-center">
                    <button type="submit" class="btn btn-primary btn-sm"> <img src="{{ asset('assets/icon/floppy-disk-solid-full.svg') }}" width="20" alt="">Simpan</button>
                    <a href="{{ route('discountsiswa') }}" class="btn btn-secondary btn-sm"><img src="{{ asset('assets/icon/arrow-left-solid-full.svg') }}" width="20" alt="">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Tampilkan/hilangkan input sesuai tipe diskon
    document.getElementById('tipe_diskon').addEventListener('change', function() {
        const tipe = this.value;
        document.getElementById('div_nominal').style.display = tipe === 'nominal' ? '' : 'none';
        document.getElementById('div_semester').style.display = tipe === 'semester' ? '' : 'none';
    });
</script>
@endsection
