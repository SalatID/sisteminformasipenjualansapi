@extends('layout.index_admin')

@section('content')
@php
  $rows = [
    ['tgl'=>'2026-01-15','trx'=>'TRX-0001','pelanggan'=>'Pak Budi','nominal'=>10000000],
    ['tgl'=>'2026-01-20','trx'=>'TRX-0001','pelanggan'=>'Pak Budi','nominal'=>5000000],
    ['tgl'=>'2026-01-18','trx'=>'TRX-0002','pelanggan'=>'Bu Rina','nominal'=>21000000],
  ];
  $totalMasuk = collect($rows)->sum('nominal');
@endphp

<div class="container-fluid">
  <div class="mb-3">
    <h4 class="mb-1">Laporan Pembayaran</h4>
    <div class="text-muted">Total pembayaran masuk berdasarkan periode.</div>
  </div>

  <div class="card mb-3">
    <div class="card-body">
      <form class="row g-2">
        <div class="col-md-6">
          <label class="form-label">Periode (Mulai)</label>
          <input type="date" class="form-control" value="2026-01-01">
        </div>
        <div class="col-md-6">
          <label class="form-label">Periode (Sampai)</label>
          <input type="date" class="form-control" value="2026-01-31">
        </div>
        <div class="col-12 d-flex gap-2 mt-2">
          <button type="button" class="btn btn-outline-primary">Terapkan (Prototype)</button>
          <button type="reset" class="btn btn-light">Reset</button>
        </div>
      </form>
    </div>
  </div>

  <div class="card mb-3">
    <div class="card-body">
      <div class="text-muted">Total Pembayaran Masuk</div>
      <div class="fs-3 fw-semibold">Rp {{ number_format($totalMasuk,0,',','.') }}</div>
    </div>
  </div>

  <div class="card">
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-striped align-middle mb-0">
          <thead>
            <tr>
              <th style="width: 140px;">Tanggal</th>
              <th style="width: 140px;">Transaksi</th>
              <th>Pelanggan</th>
              <th style="width: 220px;">Nominal</th>
            </tr>
          </thead>
          <tbody>
            @foreach($rows as $r)
              <tr>
                <td class="fw-semibold">{{ $r['tgl'] }}</td>
                <td>{{ $r['trx'] }}</td>
                <td>{{ $r['pelanggan'] }}</td>
                <td>Rp {{ number_format($r['nominal'],0,',','.') }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection
