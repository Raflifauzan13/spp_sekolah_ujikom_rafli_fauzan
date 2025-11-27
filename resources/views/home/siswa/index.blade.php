@extends('layouts.main')
@section('content')
<div class="card my-4">
    <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
        <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3 w-100 d-flex justify-content-between align-items-center px-3">
            <h6 class="text-white text-capitalize mb-0">Data Siswa</h6>
            <a href="{{ route('siswa.create') }}" class="btn btn-light btn-sm font-weight-bold"><img src="{{ asset('assets/icon/plus-solid-full.svg') }}" alt="" width="20">Tambah Data Siswa</a>
        </div>
    </div>
    <div class="card-body px-0 pb-2">
        <div class="table-responsive p-0">
            <table class="table align-items-center mb-0">
                <thead>
                    <tr>
                        <th class="text-uppercase text-xxs font-weight-bolder opacity-7">No</th>
                        <th class="text-uppercase text-xxs font-weight-bolder opacity-7">Nama Siswa</th>
                        <th class="text-uppercase text-xxs font-weight-bolder opacity-7 ps-2">NIS</th>
                        <th class="text-uppercase text-xxs font-weight-bolder opacity-7">Jenis Kelamin</th>
                        <th class="text-center text-uppercase text-xxs font-weight-bolder opacity-7">Kelas & Jurusan</th>
                        <th class="text-uppercase text-xxs font-weight-bolder opacity-7 text-center">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($siswa as $s)
                        <tr>
                            <td class="text-center">
                                <h6 class="mb-0 text-sm ">{{ $loop->iteration }}</h6>
                            </td>
                            <td>
                                <p class="text font-weight-bold mb-0">{{ $s->nama_siswa }}</p>
                            </td>
                            <td>
                                <p class="text font-weight-bold mb-0">{{ $s->nis }}</p>
                            </td>
                            <td>
                                <p class="text font-weight-bold mb-0">{{ $s->jenis_kelamin }}</p>
                            </td>
                            <td class="text-center">
                                <p class="text font-weight-bold mb-0">
                                    {{ $s->kelas->tingkat ?? '-' }} - {{ $s->kelas->jurusan->nama_jurusan ?? '-' }} - {{ $s->kelas->rombel }}
                                </p>
                            </td>
                            <td class="text-center">


                                <a href="{{ route('siswa.edit', $s->id) }}" class="btn btn-info btn-sm font-weight-bold text-xs">
                                    <img src="{{ asset('assets/icon/pen-to-square-solid-full.svg') }}" width="20" alt="">Edit
                                </a>

                                {{-- Button Hapus --}}
                                <form action="/siswa/{{ $s->id }}/delete" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        type="submit"
                                        class="btn btn-danger btn-sm font-weight-bold text-xs btn-delete"
                                        >
                                        <img src="{{ asset('assets/icon/delete-left-solid-full.svg') }}" width="20" alt="">
                                        Delete
                                    </button>
                                </form>

                            </td>

                        </tr>
                    @endforeach
                </tbody>

            </table>

            @if($siswa->isEmpty())
                <p class="text-center py-3">Tidak ada data siswa.</p>
            @endif
        </div>
    </div>
</div>
@endsection

<script>
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            timer: 3000,
            showConfirmButton: false
        });
    @endif
</script>
