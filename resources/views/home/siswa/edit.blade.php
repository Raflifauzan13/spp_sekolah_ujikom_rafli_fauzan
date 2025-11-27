@extends('layouts.main')
@section('content')
<div class="container-fluid">
    <div class="card my-4">
        <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
            <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3">
                <h6 class="text-white text-capitalize ps-3">Edit Data Siswa</h6>
            </div>
        </div>

        <div class="card-body px-0 pb-2">
            <div class="container">
                <form action="{{ route('siswa.update', $siswa->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <div class="input-group input-group-outline my-3">
                        <label class="form-label"></label>
                        <input type="text"
                               name="nama_siswa"
                               id="nama_siswa"
                               class="form-control"
                               placeholder="nama_siswa"
                               value="{{ old('nama_siswa', $siswa->nama_siswa) }}"
                               required>
                    </div>
                    <div class="input-group input-group-outline my-3">
                        <label class="form-label"></label>
                        <input type="text"
                               name="nis"
                               id="nis"
                               class="form-control"
                               placeholder="nis"
                               value="{{ old('nis', $siswa->nis) }}"
                               required>
                    </div>

                    <div class="input-group input-group-outline my-3">
                        <select name="id_kelas" id="id_kelas" class="form-control" required>
                            <option value="">-- Pilih Kelas --</option>

                            @foreach ($kelas as $k)
                                <option value="{{ $k->id }}"
                                    {{ old('id_kelas', $siswa->id_kelas) == $k->id ? 'selected' : '' }}>
                                    {{ $k->tingkat }} - {{ $k->jurusan->nama_jurusan }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="input-group input-group-outline my-3">
                        <select name="jenis_kelamin" id="jenis_kelamin" class="form-control" required>
                            <option value="">-- Pilih Jenis Kelamin --</option>
                            <option value="Laki-laki"
                                {{ old('jenis_kelamin', $siswa->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>
                                Laki-laki
                            </option>
                            <option value="Perempuan"
                                {{ old('jenis_kelamin', $siswa->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>
                                Perempuan
                            </option>
                        </select>
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <button type="submit" class="btn btn-success"><img src="{{ asset('assets/icon/floppy-disk-solid-full.svg') }}" alt="" width="20">Update</button>
                        <a href="{{ route('siswa') }}" class="btn btn-info"><img src="{{ asset('assets/icon/arrow-left-solid-full.svg') }}" width="20" alt="">Kembali</a>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>
@endsection
