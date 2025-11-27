@extends('layouts.main')
@section('content')
<div class="container-fluid py-4">

      <div class="row">

        <!-- Total Siswa -->
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <div class="card-header p-3 pt-2">
              <div class="icon icon-lg icon-shape bg-gradient-dark shadow-dark text-center border-radius-xl mt-n4 position-absolute">
                <i class="material-icons opacity-10">siswa</i>
              </div>
              <div class="text-end pt-1">
                <p class="text-sm mb-0 text-capitalize">Total Siswa</p>
                <h4 class="mb-0">{{ $totalSiswa }}</h4>
              </div>
            </div>
            <hr class="dark horizontal my-0">
            <div class="card-footer p-3">
                <p class="mb-0 text-sm text-secondary">Jumlah seluruh siswa terdaftar</p>
            </div>
          </div>
        </div>

        <!-- Total Kelas -->
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <div class="card-header p-3 pt-2">
              <div class="icon icon-lg icon-shape bg-gradient-primary shadow-primary text-center border-radius-xl mt-n4 position-absolute">
                <i class="material-icons opacity-10">kelas</i>
              </div>
              <div class="text-end pt-1">
                <p class="text-sm mb-0 text-capitalize">Total Kelas</p>
                <h4 class="mb-0">{{ $totalKelas }}</h4>
              </div>
            </div>
            <hr class="dark horizontal my-0">
            <div class="card-footer p-3">
              <p class="mb-0 text-sm text-secondary">Jumlah kelas aktif</p>
            </div>
          </div>
        </div>

        <!-- Total Jurusan -->
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <div class="card-header p-3 pt-2">
              <div class="icon icon-lg icon-shape bg-gradient-success shadow-success text-center border-radius-xl mt-n4 position-absolute">
                <i class="material-icons opacity-10">layers</i>
              </div>
              <div class="text-end pt-1">
                <p class="text-sm mb-0 text-capitalize">Total discount siswa</p>
                <h4 class="mb-0">{{ $totaldiscountsiswa }}</h4>
              </div>
            </div>
            <hr class="dark horizontal my-0">
            <div class="card-footer p-3">
              <p class="mb-0 text-sm text-secondary">Daftar jurusan yang tersedia</p>
            </div>
          </div>
        </div>

        <!-- Total Pembayaran Hari Ini -->
        <div class="col-xl-3 col-sm-6">
          <div class="card">
            <div class="card-header p-3 pt-2">
              <div class="icon icon-lg icon-shape bg-gradient-info shadow-info text-center border-radius-xl mt-n4 position-absolute">
                <i class="material-icons opacity-10">paid</i>
              </div>
              <div class="text-end pt-1">
                <p class="text-sm mb-0 text-capitalize">Pembayaran Hari Ini</p>
                <h4 class="mb-0">Rp {{ number_format($totalPembayaransppHariIni) }}</h4>
              </div>
            </div>
            <hr class="dark horizontal my-0">
            <div class="card-footer p-3">
              <p class="mb-0 text-sm text-secondary">Total transaksi SPP & PPDB hari ini</p>
            </div>
          </div>
        </div>

      </div>

      <div class="row mt-4"></div>
      <div class="row mb-4"></div>
      <!-- Chart Donut -->
<div class="row">
    <div class="col-lg-6 col-md-8 mx-auto">
        <div class="card">
            <div class="card-header p-3">
                <h6 class="text-capitalize">Statistik Siswa</h6>
            </div>
            <div class="card-body text-center">
                <div style="max-width: 250px; margin: 0 auto;">
                    <canvas id="chartSiswa"></canvas>
                </div>

            </div>
        </div>
    </div>
</div>

<script src="{{ asset('assets/chartjs/chart.umd.js') }}"></script>
<script>
var ctx = document.getElementById('chartSiswa').getContext('2d');
var chartSiswa = new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: ['Sudah Membayar', 'Belum Membayar',],
        datasets: [{
            data: [
                {{ $sudahBayar }},
                {{ $belumBayar }},
            ],
            backgroundColor: [
                '#4caf50',
                '#f44336',
                '#2196f3'
            ]
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});
</script>
@endsection
