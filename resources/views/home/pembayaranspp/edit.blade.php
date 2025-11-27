@extends('layouts.main')

@section('content')
<div class="container-fluid">
    <div class="card my-4">

        <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
            <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3">
                <h6 class="text-white text-capitalize ps-3">Edit Pembayaran SPP</h6>
            </div>
        </div>

        <div class="card-body px-4 pb-4">
            <form action="/pembayaranspp/{{ $pembayaran->id }}/update" method="POST">
                @csrf
                @method('PUT')

                <div class="input-group input-group-outline my-3">
                    <select name="id_siswa" id="id_siswa" class="form-control select2" required>
                        <option value="">-- Pilih Siswa --</option>
                        @foreach($siswa as $s)
                            <option value="{{ $s->id }}"
                                {{ $pembayaran->id_siswa == $s->id ? 'selected' : '' }}>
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
                    <select name="id_spp" id="id_spp" class="form-control" required>
                        <option value="">-- Pilih Tahun Ajaran SPP --</option>
                        @foreach($spp as $sp)
                            <option value="{{ $sp->id }}"
                                data-nominal="{{ $sp->nominal_bulanan }}"
                                {{ $pembayaran->id_spp == $sp->id ? 'selected' : '' }}>
                                {{ $sp->tahun_ajaran }} - Rp {{ number_format($sp->nominal_bulanan, 0, ',', '.') }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="input-group input-group-outline my-3">
                    <select name="id_discount_siswa" id="id_discount_siswa" class="form-control">
                        <option value="">-- Pilih Diskon Siswa (Opsional) --</option>
                        @foreach($discounts as $d)
                            <option value="{{ $d->id }}"
                                data-siswa="{{ $d->id_siswa }}"
                                data-type="{{ $d->tipe }}"
                                data-total="{{ $d->total_discount }}"
                                {{ $pembayaran->id_discount_siswa == $d->id ? 'selected' : '' }}>
                                {{ $d->prestasi }}
                                ({{ $d->tipe == 'nominal' ? $d->total_discount.'%' : 'Semester penuh' }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="my-3">
                    <label for="bulan" class="form-label">bulan:</label><br>
                @php
                    $bulanList = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
                    $raw = $pembayaran->bulan ?? '';
                    $bulanDipilih = [];
                    if ($raw !== null && $raw !== '') {
                        $decoded = json_decode($raw, true);

                        if (is_array($decoded)) {
                            $bulanDipilih = $decoded;
                        } else {
                            $parts = array_filter(array_map('trim', explode(',', $raw)));
                            if (!empty($parts)) {
                                $bulanDipilih = $parts;
                            }
                        }
                    }
                @endphp

                @foreach($bulanList as $b)
                    <div class="form-check form-check-inline">
                        <input class="form-check-input bulan-checkbox"
                            type="checkbox"
                            name="bulan[]"
                            value="{{ $b }}"
                            id="bulan_{{ $b }}"
                            {{ in_array($b, $bulanDipilih) ? 'checked' : '' }}>
                        <label class="form-check-label" for="bulan_{{ $b }}">{{ $b }}</label>
                    </div>
                @endforeach
                     </div>

                <div class="input-group input-group-outline my-3">
                    <input type="text" id="final_nominal_display" class="form-control"
                        placeholder="Nominal Akhir Pembayaran (Rp)" readonly>
                    <input type="hidden" name="final_nominal" id="final_nominal" value="{{ $pembayaran->final_nominal }}">
                </div>

                <div class="input-group input-group-outline my-3">
                    <input type="number" name="jumlah_bayar" id="jumlah_bayar" class="form-control"
                        placeholder="Uang yang dibayarkan (Rp)" required
                        value="{{ $pembayaran->jumlah_bayar }}" min="0">
                </div>

                <div class="input-group input-group-outline my-3">
                    <input type="text" name="status" id="status"
                        class="form-control" readonly
                        value="{{ $pembayaran->status }}">
                </div>

                <button class="btn btn-primary" type="submit">Update</button>
                <a href="{{ route('pembayaranspp') }}" class="btn btn-info">Kembali</a>

            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const siswa = document.getElementById('id_siswa');
    const spp = document.getElementById('id_spp');
    const diskon = document.getElementById('id_discount_siswa');
    const bulanCheckboxes = document.querySelectorAll('.bulan-checkbox');
    const disp = document.getElementById('final_nominal_display');
    const hidden = document.getElementById('final_nominal');
    const bayar = document.getElementById('jumlah_bayar');
    const status = document.getElementById('status');

    siswa.addEventListener('change', () => {
        const siswaId = siswa.value;

        diskon.querySelectorAll("option").forEach(opt => {
            if (opt.value === "") return;
            opt.style.display = (opt.dataset.siswa === siswaId) ? 'block' : 'none';
        });

        diskon.value = "";
        hitungNominal();
    });

    function hitungNominal() {
        if (!spp.value) {
            disp.value = "0";
            hidden.value = 0;
            status.value = "";
            return;
        }

        let nominalBulanan = parseFloat(spp.selectedOptions[0].dataset.nominal || 0);

        const d = diskon.selectedOptions[0];
        if (d && d.value !== "") {
            const type = d.dataset.type;
            const total = parseFloat(d.dataset.total);

            if (type === "nominal") {
                nominalBulanan = nominalBulanan * (1 - (total / 100));
            } else if (type === "semester") {
                nominalBulanan = 0;
            }
        }

        // Hitung berapa bulan
        const jmlBulan = Array.from(bulanCheckboxes).filter(b => b.checked).length;
        let total = nominalBulanan * jmlBulan;

        disp.value = total.toLocaleString("id-ID");
        hidden.value = total;

        status.value = "";
    }

    function hitungStatus() {
        const nominal = parseFloat(hidden.value || 0);
        const jml = parseFloat(bayar.value || 0);

        if (nominal <= 0) {
            status.value = "";
            return;
        }

        if (jml >= nominal) status.value = "Lunas";
        else if (jml > 0) status.value = "Belum Lunas";
        else status.value = "";
    }

    spp.addEventListener('change', hitungNominal);
    diskon.addEventListener('change', hitungNominal);
    bulanCheckboxes.forEach(cb => cb.addEventListener('change', hitungNominal));

    bayar.addEventListener('input', hitungStatus);

    hitungNominal();
});
</script>

@endsection
