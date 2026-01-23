@extends('layout.index_admin')

@section('content')
@php
  $penjualans = [
    ['no'=>'TRX-0001','tgl'=>'2026-01-15','pelanggan'=>'Pak Budi','sapi'=>'SP-003','harga'=>22500000,'dibayar'=>15000000,'sisa'=>7500000,'status'=>'Belum Lunas'],
    ['no'=>'TRX-0002','tgl'=>'2026-01-18','pelanggan'=>'Bu Rina','sapi'=>'SP-002','harga'=>21000000,'dibayar'=>21000000,'sisa'=>0,'status'=>'Lunas'],
  ];
@endphp

<div class="container-fluid">
  <div class="d-flex align-items-center justify-content-between mb-3">
    <div>
      <h4 class="mb-1">Penjualan</h4>
      <div class="text-muted">Daftar transaksi penjualan sapi.</div>
    </div>
    <a href="{{ url('/penjualan/create') }}" class="btn btn-primary">+ Buat Penjualan</a>
  </div>

  <div class="card mb-3">
    <div class="card-body">
      <form class="row g-2">
        <div class="col-md-4">
          <label class="form-label">Periode (Mulai)</label>
          <input type="date" class="form-control" value="2026-01-01">
        </div>
        <div class="col-md-4">
          <label class="form-label">Periode (Sampai)</label>
          <input type="date" class="form-control" value="2026-01-31">
        </div>
        <div class="col-md-4">
          <label class="form-label">Status</label>
          <select class="form-control">
            <option selected>Semua</option>
            <option>Lunas</option>
            <option>Belum Lunas</option>
          </select>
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
              <th style="width: 140px;">No Transaksi</th>
              <th style="width: 140px;">Tanggal</th>
              <th>Pelanggan</th>
              <th style="width: 120px;">Sapi</th>
              <th style="width: 160px;">Harga Jual</th>
              <th style="width: 160px;">Dibayar</th>
              <th style="width: 140px;">Sisa</th>
              <th style="width: 140px;">Status</th>
              <th style="width: 140px;">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @foreach($penjualans as $p)
              <tr>
                <td class="fw-semibold">{{ $p['no'] }}</td>
                <td>{{ $p['tgl'] }}</td>
                <td>{{ $p['pelanggan'] }}</td>
                <td>{{ $p['sapi'] }}</td>
                <td>Rp {{ number_format($p['harga'], 0, ',', '.') }}</td>
                <td>Rp {{ number_format($p['dibayar'], 0, ',', '.') }}</td>
                <td>Rp {{ number_format($p['sisa'], 0, ',', '.') }}</td>
                <td>
                  @if($p['status']==='Lunas')
                    <span class="badge bg-success">Lunas</span>
                  @else
                    <span class="badge bg-warning text-dark">Belum Lunas</span>
                  @endif
                </td>
                <td>
                  <a href="{{ url('/penjualan/'.$p['no']) }}" class="btn btn-sm btn-outline-primary">Detail</a>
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
