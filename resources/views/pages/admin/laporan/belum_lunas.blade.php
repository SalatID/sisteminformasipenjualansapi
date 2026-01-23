@extends('layout.index_admin')

@section('content')
@php
  $rows = [
    ['trx'=>'TRX-0001','tgl'=>'2026-01-15','pelanggan'=>'Pak Budi','harga'=>22500000,'dibayar'=>15000000,'sisa'=>7500000],
    ['trx'=>'TRX-0004','tgl'=>'2026-01-22','pelanggan'=>'Pak Joko','harga'=>24000000,'dibayar'=>0,'sisa'=>24000000],
  ];
@endphp

<div class="container-fluid">
  <div class="mb-3">
    <h4 class="mb-1">Laporan Belum Lunas</h4>
    <div class="text-muted">Daftar transaksi piutang yang masih memiliki sisa pembayaran.</div>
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

  <div class="card">
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-striped align-middle mb-0">
          <thead>
            <tr>
              <th style="width: 140px;">Transaksi</th>
              <th style="width: 140px;">Tanggal</th>
              <th>Pelanggan</th>
              <th style="width: 200px;">Harga Jual</th>
              <th style="width: 200px;">Dibayar</th>
              <th style="width: 200px;">Sisa</th>
              <th style="width: 120px;">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @foreach($rows as $r)
              <tr>
                <td class="fw-semibold">{{ $r['trx'] }}</td>
                <td>{{ $r['tgl'] }}</td>
                <td>{{ $r['pelanggan'] }}</td>
                <td>Rp {{ number_format($r['harga'],0,',','.') }}</td>
                <td>Rp {{ number_format($r['dibayar'],0,',','.') }}</td>
                <td class="fw-semibold">Rp {{ number_format($r['sisa'],0,',','.') }}</td>
                <td>
                  <a href="{{ url('/penjualan/'.$r['trx']) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection
