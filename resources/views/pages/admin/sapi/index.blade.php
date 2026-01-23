@extends('layout.index_admin')

@section('content')
@php
  $kandangs = ['Kandang A','Kandang B','Kandang C','Kandang D'];
  $sapis = [
    ['id'=>'SP-001','foto'=>'https://picsum.photos/seed/sapi1/80/60','kandang'=>'Kandang A','berat_awal'=>210,'harga_beli'=>18500000,'tgl_masuk'=>'2026-01-05','status'=>'Tersedia'],
    ['id'=>'SP-002','foto'=>'https://picsum.photos/seed/sapi2/80/60','kandang'=>'Kandang B','berat_awal'=>195,'harga_beli'=>17200000,'tgl_masuk'=>'2026-01-07','status'=>'Tersedia'],
    ['id'=>'SP-003','foto'=>'https://picsum.photos/seed/sapi3/80/60','kandang'=>'Kandang C','berat_awal'=>225,'harga_beli'=>19000000,'tgl_masuk'=>'2026-01-10','status'=>'Terjual'],
    ['id'=>'SP-004','foto'=>'https://picsum.photos/seed/sapi4/80/60','kandang'=>'Kandang D','berat_awal'=>180,'harga_beli'=>16000000,'tgl_masuk'=>'2026-01-12','status'=>'Tersedia'],
  ];
@endphp

<div class="container-fluid">
  <div class="d-flex align-items-center justify-content-between mb-3">
    <div>
      <h4 class="mb-1">Data Sapi</h4>
      <div class="text-muted">Daftar sapi masuk beserta status ketersediaan.</div>
    </div>
    <a href="{{ url('/sapi/create') }}" class="btn btn-primary">+ Tambah Sapi</a>
  </div>

  <div class="card mb-3">
    <div class="card-body">
      <form class="row g-2">
        <div class="col-md-3">
          <label class="form-label">Filter Kandang</label>
          <select class="form-control">
            <option selected>Semua</option>
            @foreach($kandangs as $k)
              <option>{{ $k }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label">Filter Status</label>
          <select class="form-control">
            <option selected>Semua</option>
            <option>Tersedia</option>
            <option>Terjual</option>
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label">Periode Tanggal Masuk (Mulai)</label>
          <input type="date" class="form-control" value="2026-01-01">
        </div>
        <div class="col-md-3">
          <label class="form-label">Periode Tanggal Masuk (Sampai)</label>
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
              <th style="width: 90px;">Foto</th>
              <th style="width: 120px;">ID Sapi</th>
              <th>Kandang</th>
              <th style="width: 140px;">Berat Awal</th>
              <th style="width: 160px;">Harga Beli</th>
              <th style="width: 150px;">Tanggal Masuk</th>
              <th style="width: 120px;">Status</th>
              <th style="width: 180px;">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @foreach($sapis as $s)
              <tr>
                <td>
                  <img src="{{ $s['foto'] }}" class="rounded" alt="foto" width="80" height="60">
                </td>
                <td class="fw-semibold">{{ $s['id'] }}</td>
                <td>{{ $s['kandang'] }}</td>
                <td>{{ number_format($s['berat_awal']) }} kg</td>
                <td>Rp {{ number_format($s['harga_beli'], 0, ',', '.') }}</td>
                <td>{{ $s['tgl_masuk'] }}</td>
                <td>
                  @if($s['status']==='Tersedia')
                    <span class="badge bg-success">Tersedia</span>
                  @else
                    <span class="badge bg-secondary">Terjual</span>
                  @endif
                </td>
                <td>
                  <a href="{{ url('/sapi/'.$s['id']) }}" class="btn btn-sm btn-outline-primary">Lihat Detail</a>
                  <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#modalInfo{{ $loop->index }}">
                    Info
                  </button>

                  <div class="modal fade" id="modalInfo{{ $loop->index }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h5 class="modal-title">Prototype</h5>
                          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                          Tombol ini placeholder untuk aksi tambahan (mis. edit sapi / pindah kandang di fase lanjutan).
                        </div>
                        <div class="modal-footer">
                          <button type="button" class="btn btn-primary" data-bs-dismiss="modal">OK</button>
                        </div>
                      </div>
                    </div>
                  </div>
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
