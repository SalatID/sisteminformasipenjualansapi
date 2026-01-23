@extends('layout.index_admin')

@section('content')
@php
  $rows = [
    ['trx'=>'TRX-0001','tgl'=>'2026-01-15','pelanggan'=>'Pak Budi','sapi'=>'SP-003','harga'=>22500000],
    ['trx'=>'TRX-0002','tgl'=>'2026-01-18','pelanggan'=>'Bu Rina','sapi'=>'SP-002','harga'=>21000000],
  ];
  $totalTrx = count($rows);
  $totalNilai = collect($rows)->sum('harga');
@endphp

<div class="container-fluid">
  <div class="mb-3">
    <h4 class="mb-1">Laporan Penjualan</h4>
    <div class="text-muted">Ringkasan transaksi penjualan berdasarkan periode.</div>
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

  <div class="row g-3 mb-3">
    <div class="col-md-6">
      <div class="card">
        <div class="card-body">
          <div class="text-muted">Total Transaksi</div>
          <div class="fs-3 fw-semibold">{{ $totalTrx }}</div>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card">
        <div class="card-body">
          <div class="text-muted">Total Nilai Penjualan</div>
          <div class="fs-3 fw-semibold">Rp {{ number_format($totalNilai,0,',','.') }}</div>
        </div>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-striped align-middle mb-0">
          <thead>
            <tr>
              <th style="width: 140px;">Transaksi</th>
              <th style="width: 140px;">Tanggal</th>
              <th>Pelanggan</th>
              <th style="width: 120px;">Sapi</th>
              <th style="width: 200px;">Harga Jual</th>
            </tr>
          </thead>
          <tbody>
            @foreach($rows as $r)
              <tr>
                <td class="fw-semibold">{{ $r['trx'] }}</td>
                <td>{{ $r['tgl'] }}</td>
                <td>{{ $r['pelanggan'] }}</td>
                <td>{{ $r['sapi'] }}</td>
                <td>Rp {{ number_format($r['harga'],0,',','.') }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection
