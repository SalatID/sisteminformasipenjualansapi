@extends('layout.index_admin')

@section('content')
@php
  $trx = [
    'no'=>'TRX-0001',
    'tgl'=>'2026-01-15',
    'pelanggan'=>'Pak Budi',
    'sapi'=>'SP-003',
    'harga'=>22500000,
    'status'=>'Belum Lunas'
  ];

  $pembayaran = [
    ['tgl'=>'2026-01-15','nominal'=>10000000,'oleh'=>'Admin'],
    ['tgl'=>'2026-01-20','nominal'=>5000000,'oleh'=>'Admin'],
  ];

  $dibayar = collect($pembayaran)->sum('nominal');
  $sisa = max(0, $trx['harga'] - $dibayar);
@endphp

<div class="container-fluid">
  <div class="d-flex align-items-center justify-content-between mb-3">
    <div>
      <h4 class="mb-1">Detail Penjualan: {{ $trx['no'] }}</h4>
      <div class="text-muted">Ringkasan transaksi dan riwayat pembayaran.</div>
    </div>
    <a href="{{ url('/penjualan') }}" class="btn btn-light">Kembali</a>
  </div>

  <div class="row g-3">
    <div class="col-lg-5">
      <div class="card">
        <div class="card-body">
          <h5 class="mb-3">Ringkasan Transaksi</h5>
          <div class="row g-2">
            <div class="col-6 text-muted">Tanggal</div><div class="col-6 fw-semibold">{{ $trx['tgl'] }}</div>
            <div class="col-6 text-muted">Pelanggan</div><div class="col-6 fw-semibold">{{ $trx['pelanggan'] }}</div>
            <div class="col-6 text-muted">Sapi</div><div class="col-6 fw-semibold">{{ $trx['sapi'] }}</div>
            <div class="col-6 text-muted">Harga Jual</div><div class="col-6 fw-semibold">Rp {{ number_format($trx['harga'],0,',','.') }}</div>
            <div class="col-6 text-muted">Dibayar</div><div class="col-6 fw-semibold">Rp {{ number_format($dibayar,0,',','.') }}</div>
            <div class="col-6 text-muted">Sisa</div><div class="col-6 fw-semibold">Rp {{ number_format($sisa,0,',','.') }}</div>
            <div class="col-6 text-muted">Status</div>
            <div class="col-6">
              @if($sisa === 0)
                <span class="badge bg-success">Lunas</span>
              @else
                <span class="badge bg-warning text-dark">Belum Lunas</span>
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-7">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-center justify-content-between mb-2">
            <div>
              <h5 class="mb-0">Riwayat Pembayaran</h5>
              <div class="text-muted">Tambah pembayaran untuk mencatat cicilan.</div>
            </div>
            <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#modalTambahPembayaran">
              + Tambah Pembayaran
            </button>
          </div>

          <div class="table-responsive">
            <table class="table table-striped align-middle mb-0">
              <thead>
                <tr>
                  <th style="width: 160px;">Tanggal</th>
                  <th style="width: 200px;">Nominal</th>
                  <th>Input oleh</th>
                </tr>
              </thead>
              <tbody>
                @foreach($pembayaran as $pb)
                  <tr>
                    <td class="fw-semibold">{{ $pb['tgl'] }}</td>
                    <td>Rp {{ number_format($pb['nominal'],0,',','.') }}</td>
                    <td class="text-muted">{{ $pb['oleh'] }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>

        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="modalTambahPembayaran" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Tambah Pembayaran</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form>
            <div class="mb-3">
              <label class="form-label">Tanggal</label>
              <input type="date" class="form-control" value="2026-01-22">
            </div>
            <div class="mb-0">
              <label class="form-label">Nominal</label>
              <input type="number" class="form-control" placeholder="Contoh: 2500000">
            </div>
          </form>
          <div class="text-muted mt-2">Prototype: tombol simpan belum menambah data ke tabel.</div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
          <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Simpan (Prototype)</button>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
