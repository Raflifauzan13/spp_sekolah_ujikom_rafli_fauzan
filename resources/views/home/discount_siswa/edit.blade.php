@extends('layouts.main')
@section('content')
<div class="container-fluid py-4">
    <div class="card my-4">
        <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
            <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3">
                <h6 class="text-white text-capitalize ps-3">Edit Discount Siswa</h6>
            </div>
        </div>
        <div class="card-body px-0 pb-2">
            <div class="container">
                <form action="{{ route('discount_siswa.update', $discount->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <!-- Pilih Siswa -->
                        <div class="col-md-12">
                            <div class="input-group input-group-outline my-3">
                                <label class="form-label"></label>
                                <select name="id_siswa" class="form-control">
                                    <option value="">-- Pilih Siswa --</option>
                                    @foreach($siswa as $s)
                                        <option value="{{ $s->id }}"
                                            {{ $discount->id_siswa == $s->id ? 'selected' : '' }}>
                                            {{ $s->nama_siswa }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @error('id_siswa')
                                <span class="text-danger text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Prestasi -->
                        <div class="col-md-12">
                            <div class="input-group input-group-outline my-3">
                                <label class="form-label"></label>
                                <input type="text" name="prestasi" class="form-control"
                                       value="{{ old('prestasi', $discount->prestasi) }}">
                            </div>
                            @error('prestasi')
                                <span class="text-danger text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Tipe Diskon -->
                        <div class="col-md-12">
                            <div class="input-group input-group-outline my-3">
                                <label class="form-label"></label>
                                <select name="tipe" class="form-control" id="tipe_diskon">
                                    <option value="nominal" {{ $discount->tipe == 'nominal' ? 'selected' : '' }}>Nominal</option>
                                    <option value="semester" {{ $discount->tipe == 'semester' ? 'selected' : '' }}>Semester</option>
                                </select>
                            </div>
                            @error('tipe')
                                <span class="text-danger text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Total Discount -->
                        <div class="col-md-12" id="div_nominal" style="{{ $discount->tipe == 'nominal' ? '' : 'display:none' }}">
                            <div class="input-group input-group-outline my-3">
                                <label class="form-label"></label>
                                <input type="number" name="total_discount" class="form-control"
                                       value="{{ old('total_discount', $discount->total_discount) }}">
                            </div>
                            @error('total_discount')
                                <span class="text-danger text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Semester -->
                        <div class="col-md-12" id="div_semester" style="{{ $discount->tipe == 'semester' ? '' : 'display:none' }}">
                            <div class="input-group input-group-outline my-3">
                                <label class="form-label"></label>
                                <input type="text" name="semester" class="form-control"
                                       value="{{ old('semester', $discount->semester) }}">
                            </div>
                            @error('semester')
                                <span class="text-danger text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>

                    <button type="submit" class="btn btn-primary"> <img src="{{ asset('assets/icon/floppy-disk-solid-full.svg') }}" width="20" alt="">Update</button>
                    <a href="{{ route('discountsiswa') }}" class="btn btn-secondary"> <img src="{{ asset('assets/icon/arrow-left-solid-full.svg') }}" width="20" alt="">Batal</a>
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
