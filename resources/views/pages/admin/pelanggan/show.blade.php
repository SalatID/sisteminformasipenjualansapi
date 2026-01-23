@extends('layout.index_admin')

@section('content')
@php
  $pelanggan = ['id'=>1,'nama'=>'Pak Budi','kontak'=>'0812-0000-1111','alamat'=>'Desa Sukamaju'];
  $riwayat = [
    ['trx'=>'TRX-0001','tgl'=>'2026-01-15','sapi'=>'SP-003','harga'=>22500000,'status'=>'Belum Lunas'],
    ['trx'=>'TRX-0003','tgl'=>'2026-01-21','sapi'=>'SP-001','harga'=>23000000,'status'=>'Lunas'],
  ];
@endphp

<div class="container-fluid">
  <div class="d-flex align-items-center justify-content-between mb-3">
    <div>
      <h4 class="mb-1">Detail Pelanggan</h4>
      <div class="text-muted">Profil pelanggan dan riwayat transaksi.</div>
    </div>
    <a href="{{ url('/pelanggan') }}" class="btn btn-light">Kembali</a>
  </div>

  <div class="row g-3">
    <div class="col-lg-4">
      <div class="card">
        <div class="card-body">
          <h5 class="mb-3">Profil</h5>
          <div class="mb-2">
            <div class="text-muted">Nama</div>
            <div class="fw-semibold">{{ $pelanggan['nama'] }}</div>
          </div>
          <div class="mb-2">
            <div class="text-muted">Kontak</div>
            <div class="fw-semibold">{{ $pelanggan['kontak'] }}</div>
          </div>
          <div class="mb-0">
            <div class="text-muted">Alamat</div>
            <div class="fw-semibold">{{ $pelanggan['alamat'] }}</div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-8">
      <div class="card">
        <div class="card-body">
          <h5 class="mb-2">Riwayat Transaksi</h5>
          <div class="table-responsive">
            <table class="table table-striped align-middle mb-0">
              <thead>
                <tr>
                  <th style="width: 140px;">Transaksi</th>
                  <th style="width: 140px;">Tanggal</th>
                  <th style="width: 120px;">Sapi</th>
                  <th style="width: 200px;">Harga</th>
                  <th style="width: 140px;">Status</th>
                  <th style="width: 120px;">Aksi</th>
                </tr>
              </thead>
              <tbody>
                @foreach($riwayat as $r)
                  <tr>
                    <td class="fw-semibold">{{ $r['trx'] }}</td>
                    <td>{{ $r['tgl'] }}</td>
                    <td>{{ $r['sapi'] }}</td>
                    <td>Rp {{ number_format($r['harga'],0,',','.') }}</td>
                    <td>
                      @if($r['status']==='Lunas')
                        <span class="badge bg-success">Lunas</span>
                      @else
                        <span class="badge bg-warning text-dark">Belum Lunas</span>
                      @endif
                    </td>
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
  </div>
</div>
@endsection
