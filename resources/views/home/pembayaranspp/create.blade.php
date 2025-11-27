@extends('layouts.main')

@section('content')
<div class="container-fluid">
    <div class="card my-4">
        <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
            <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3">
                <h6 class="text-white text-capitalize ps-3">
                    {{ isset($pembayaran) ? 'Edit Pembayaran SPP' : 'Tambah Pembayaran SPP' }}
                </h6>
            </div>
        </div>

        <div class="card-body px-4 pb-4">
            <form action="{{ isset($pembayaran) ? route('pembayaranspp.update', $pembayaran->id) : route('pembayaranspp.store') }}" method="POST">
                @csrf
                @if(isset($pembayaran))
                    @method('PUT')
                @endif
                <div class="input-group input-group-outline my-3">
                    <select name="id_siswa" id="id_siswa" class="form-control select2" required>
                        <option value="">-- Pilih Siswa --</option>
                        @foreach($siswa as $s)
                            <option value="{{ $s->id }}"
                                {{ isset($pembayaran) && $pembayaran->id_siswa == $s->id ? 'selected' : '' }}>
                                {{ $s->nama_siswa }} {{ $s->kelas->tingkat }} {{ $s->kelas->jurusan->nama_jurusan }} {{ $s->kelas->rombel }} ({{ $s->nis }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="input-group input-group-outline my-3">
                    <select name="id_spp" id="id_spp" class="form-control" required>
                        <option value="">-- Pilih Tahun Ajaran SPP --</option>
                        @foreach($spp as $sp)
                            <option value="{{ $sp->id }}" data-nominal="{{ $sp->nominal_bulanan }}"
                                {{ isset($pembayaran) && $pembayaran->id_spp == $sp->id ? 'selected' : '' }}>
                                {{ $sp->tahun_ajaran }} - Rp {{ number_format($sp->nominal_bulanan, 0, ',', '.') }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="input-group input-group-outline my-3">
                    <select name="id_discount_siswa" id="id_discount_siswa" class="form-control select2">
                        <option value=""> Pilih Diskon Siswa (Opsional) </option>
                        @foreach($discounts as $d)
                            <option value="{{ $d->id }}"
                                data-siswa="{{ $d->id_siswa }}"
                                data-nama="{{ $d->siswa->nama_siswa }}"
                                data-type="{{ $d->tipe }}"
                                data-total="{{ $d->total_discount }}"
                                {{ isset($pembayaran) && $pembayaran->id_discount_siswa == $d->id ? 'selected' : '' }}>
                                {{ $d->siswa->nama_siswa }} {{ $d->siswa->kelas->tingkat }} {{ $d->siswa->kelas->rombel }} {{ $d->siswa->nis }} {{ $d->prestasi }} ({{ $d->tipe == 'nominal' ? $d->total_discount.'%' : 'Semester penuh' }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="my-3">
                    <label class="form-label">Pilih Bulan:</label><br>
                    @php
                        $bulanList = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
                        $bulanDipilih = isset($pembayaran) ? json_decode($pembayaran->bulan, true) : [];
                        if(!is_array($bulanDipilih)) $bulanDipilih = [];
                    @endphp
                    @foreach($bulanList as $b)
                        <div class="form-check form-check-inline">
                            <input class="form-check-input bulan-checkbox" type="checkbox" name="bulan[]" value="{{ $b }}" id="bulan_{{ $b }}"
                                {{ in_array( $b, $bulanDipilih) ? 'checked' : '' }}>
                            <label class="form-check-label" for="bulan_{{ $b }}">{{ $b }}</label>
                        </div>
                    @endforeach
                </div>
                <div class="input-group input-group-outline my-3">
                    <input type="text" id="final_nominal_display" class="form-control" placeholder="Nominal Akhir Pembayaran (Rp)" readonly>
                    <input type="hidden" name="final_nominal" id="final_nominal" value="{{ $pembayaran->final_nominal ?? 0 }}">
                </div>

                <div class="input-group input-group-outline my-3">
                    <input type="number" name="jumlah_bayar" id="jumlah_bayar" class="form-control" placeholder="Uang yang dibayarkan (Rp)" required min="0" value="{{ $pembayaran->jumlah_bayar ?? '' }}">
                </div>

                <div class="input-group input-group-outline my-3">
                    <input type="text" name="status" id="status" class="form-control" placeholder="Status Pembayaran" readonly value="{{ $pembayaran->status ?? '' }}">
                </div>
                <div class="justify-content-between d-flex align-item-center">
                <button class="btn btn-primary btn-sm" type="submit"><img src="{{ asset('assets/icon/floppy-disk-solid-full.svg') }}" width="20" alt="">{{ isset($pembayaran) ? 'Update' : 'Simpan' }}</button>
                <a href="{{ route('pembayaranspp') }}" class="btn btn-info btn-sm"><img src="{{ asset('assets/icon/arrow-left-solid-full.svg') }}" width="20" alt="">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const siswaSelect = document.getElementById('id_siswa');
    const sppSelect = document.getElementById('id_spp');
    const discountSelect = document.getElementById('id_discount_siswa');
    const bulanCheckboxes = document.querySelectorAll('.bulan-checkbox');
    const nominalDisplay = document.getElementById('final_nominal_display');
    const nominalHidden = document.getElementById('final_nominal');
    const bayarInput = document.getElementById('jumlah_bayar');
    const statusInput = document.getElementById('status');

    siswaSelect.addEventListener('change', function(){
        filterDiskon();
        hitungNominal();
    });

    function hitungNominal() {
        if(!sppSelect.value){
            nominalDisplay.value = "0";
            nominalHidden.value = 0;
            statusInput.value = "";
            return;
        }

        let nominalPerBulan = parseFloat(sppSelect.selectedOptions[0]?.dataset.nominal || 0);

        const optDiskon = discountSelect.selectedOptions[0];
        if(optDiskon && optDiskon.value !== ""){
            const type = optDiskon.dataset.type;
            const total = parseFloat(optDiskon.dataset.total || 0);
            if(type === "nominal"){
                nominalPerBulan = nominalPerBulan * (1 - total/100);
            } else if(type === "semester"){
                nominalPerBulan = 0;
            }
        }

        const jmlBulan = Array.from(bulanCheckboxes).filter(b => b.checked).length;
        let totalNominal = nominalPerBulan * jmlBulan;
        totalNominal = isNaN(totalNominal) ? 0 : totalNominal;

        nominalDisplay.value = totalNominal.toLocaleString("id-ID");
        nominalHidden.value = totalNominal;

        statusInput.value = "";
    }

    function hitungStatus(){
        const nominal = parseFloat(nominalHidden.value || 0);
        const bayar = parseFloat(bayarInput.value || 0);

        if(nominal <= 0){
            statusInput.value = "";
            return;
        }

        if(bayar >= nominal){
            statusInput.value = "Lunas";
        } else if(bayar > 0){
            statusInput.value = "Belum Lunas";
        } else {
            statusInput.value = "";
        }
    }

    sppSelect.addEventListener('change', hitungNominal);
    discountSelect.addEventListener('change', hitungNominal);
    bulanCheckboxes.forEach(cb => cb.addEventListener('change', hitungNominal));
    bayarInput.addEventListener('input', hitungStatus);


    filterDiskon();
    hitungNominal();
});
</script>

@endsection
