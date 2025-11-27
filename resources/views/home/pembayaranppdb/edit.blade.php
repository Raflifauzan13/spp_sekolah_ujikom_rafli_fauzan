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
                <form action="{{ route('pembayaranppdb.update', $pembayaranppdb->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="input-group input-group-outline my-3">
                    <select name="id_siswa" id="id_siswa" class="form-control select2" required>
                        <option value="">-- Pilih Siswa --</option>
                        @foreach($siswa as $s)
                            <option value="{{ $s->id }}"
                                {{ $pembayaranppdb->id_siswa == $s->id ? 'selected' : '' }}>
                                {{ $s->nama_siswa }}
                                {{ $s->kelas->tingkat }}
                                {{ $s->kelas->jurusan->nama_jurusan }}
                                {{ $s->kelas->rombel }}
                                ({{ $s->nis }})
                            </option>
                        @endforeach
                    </select>
                </div>
                    <div class="input-group input-group-outline my-3">
                        <label class="form-label"></label>
                        <select name="ppdb" id="ppdb" class="form-control">
                            @foreach ($ppdb as $p)
                                <option value="{{ $p->nama_ppdb }} {{ $p->nominal }}">{{ $p->nama_ppdb }} {{ $p->nominal }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="input-group input-group-outline my-3">
                        <label for="form-label"></label>
                        <input type="number" name="nominal" id="nominal" class="form-control" placeholder="nominal" value="{{ old('nominal', $pembayaranppdb->nominal) }}">
                    </div>

                    <div class="input-group input-group-outline my-3">
                        <label for="status" class="form-label"></label>
                        <select name="status" id="status" class="form-control">
                            <option value="belum lunas" {{ old('status', $pembayaranppdb->status) }}>pending</option>
                            <option value="lunas" {{ old('status', $pembayaranppdb->status) }}>paid</option>
                        </select>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <button type="submit" class="btn btn-success">Update</button>
                        <a href="{{ route('pembayaranppdb') }}" class="btn btn-info">Kembali</a>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>
@endsection
