@extends('layout.index_admin')

@section('content')
@php
  $sapi = [
    'id'=>'SP-001',
    'kandang'=>'Kandang A',
    'tgl_masuk'=>'2026-01-05',
    'harga_beli'=>18500000,
    'status'=>'Tersedia',
    'foto'=>'https://picsum.photos/seed/sapi1/900/500',
  ];

  $riwayatBerat = [
    ['tgl'=>'2026-01-05','berat'=>210,'ket'=>'Berat awal saat masuk'],
    ['tgl'=>'2026-01-12','berat'=>218,'ket'=>null],
    ['tgl'=>'2026-01-19','berat'=>226,'ket'=>'Kondisi sehat'],
  ];

  $beratTerkini = collect($riwayatBerat)->last()['berat'];
@endphp

<div class="container-fluid">
  <div class="d-flex align-items-center justify-content-between mb-3">
    <div>
      <h4 class="mb-1">Detail Sapi: {{ $sapi['id'] }}</h4>
      <div class="text-muted">Informasi umum dan monitoring berat sapi.</div>
    </div>
    <a href="{{ url('/sapi') }}" class="btn btn-light">Kembali</a>
  </div>

  <div class="row g-3">
    <div class="col-lg-5">
      <div class="card">
        <img src="{{ $sapi['foto'] }}" class="card-img-top" alt="foto sapi">
        <div class="card-body">
          <div class="d-flex align-items-center justify-content-between">
            <div>
              <div class="text-muted">Status</div>
              @if($sapi['status']==='Tersedia')
                <span class="badge bg-success">Tersedia</span>
              @else
                <span class="badge bg-secondary">Terjual</span>
              @endif
            </div>
            <div class="text-end">
              <div class="text-muted">Berat Terkini</div>
              <div class="fs-4 fw-semibold">{{ number_format($beratTerkini) }} kg</div>
            </div>
          </div>

          <hr>

          <div class="row g-2">
            <div class="col-6">
              <div class="text-muted">Kandang</div>
              <div class="fw-semibold">{{ $sapi['kandang'] }}</div>
            </div>
            <div class="col-6">
              <div class="text-muted">Tanggal Masuk</div>
              <div class="fw-semibold">{{ $sapi['tgl_masuk'] }}</div>
            </div>
            <div class="col-12">
              <div class="text-muted">Harga Beli</div>
              <div class="fw-semibold">Rp {{ number_format($sapi['harga_beli'], 0, ',', '.') }}</div>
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
              <h5 class="mb-0">Monitoring Berat Sapi</h5>
              <div class="text-muted">Data historis (MVP: tidak bisa edit/hapus, kecuali admin).</div>
            </div>
            <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#modalTambahBerat">
              + Tambah Data Berat
            </button>
          </div>

          <div class="table-responsive">
            <table class="table table-striped align-middle mb-0">
              <thead>
                <tr>
                  <th style="width: 160px;">Tanggal Timbang</th>
                  <th style="width: 140px;">Berat (kg)</th>
                  <th>Keterangan</th>
                </tr>
              </thead>
              <tbody>
                @foreach($riwayatBerat as $r)
                  <tr>
                    <td class="fw-semibold">{{ $r['tgl'] }}</td>
                    <td>{{ number_format($r['berat']) }}</td>
                    <td class="text-muted">{{ $r['ket'] ?? '-' }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>

          <div class="alert alert-success mt-3 mb-0">
            <div class="fw-semibold">Nilai bisnis</div>
            <div>Owner dapat memantau pertumbuhan sapi dan mempertimbangkan harga jual secara lebih rasional.</div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Tambah Berat -->
  <div class="modal fade" id="modalTambahBerat" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Tambah Data Berat</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form>
            <div class="mb-3">
              <label class="form-label">Tanggal Timbang</label>
              <input type="date" class="form-control" value="2026-01-22">
            </div>
            <div class="mb-3">
              <label class="form-label">Berat (kg)</label>
              <input type="number" class="form-control" placeholder="Contoh: 230">
            </div>
            <div class="mb-0">
              <label class="form-label">Catatan (opsional)</label>
              <textarea class="form-control" rows="3" placeholder="Keterangan tambahan"></textarea>
            </div>
          </form>
          <div class="text-muted mt-2">
            Prototype: tombol simpan belum menambah data ke tabel.
          </div>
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
