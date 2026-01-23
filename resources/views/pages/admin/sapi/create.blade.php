@extends('layout.index_admin')

@section('content')
@php
  $kandangs = [
    ['nama'=>'Kandang A','status'=>'Aktif'],
    ['nama'=>'Kandang B','status'=>'Aktif'],
    ['nama'=>'Kandang C','status'=>'Nonaktif'],
    ['nama'=>'Kandang D','status'=>'Aktif'],
  ];
@endphp

<div class="container-fluid">
  <div class="mb-3">
    <h4 class="mb-1">Tambah Sapi</h4>
    <div class="text-muted">Form input data sapi masuk (prototype). Kandang nonaktif tidak bisa dipilih.</div>
  </div>

  <div class="card">
    <div class="card-body">
      <form action="#" method="post" enctype="multipart/form-data">
        @csrf

        <div class="row g-3">
          <div class="col-md-4">
            <label class="form-label">Kandang</label>
            <select class="form-control">
              <option selected disabled>Pilih kandang</option>
              @foreach($kandangs as $k)
                <option {{ $k['status']!=='Aktif' ? 'disabled' : '' }}>
                  {{ $k['nama'] }} {{ $k['status']!=='Aktif' ? '(Nonaktif)' : '' }}
                </option>
              @endforeach
            </select>
          </div>

          <div class="col-md-4">
            <label class="form-label">Tanggal Masuk</label>
            <input type="date" class="form-control" value="2026-01-22">
          </div>

          <div class="col-md-4">
            <label class="form-label">Berat Awal (kg)</label>
            <input type="number" class="form-control" placeholder="Contoh: 200">
          </div>

          <div class="col-md-6">
            <label class="form-label">Harga Beli</label>
            <input type="number" class="form-control" placeholder="Contoh: 18000000">
          </div>

          <div class="col-md-6">
            <label class="form-label">Foto (1 file)</label>
            <input type="file" class="form-control">
          </div>

          <div class="col-12">
            <label class="form-label">Catatan (opsional)</label>
            <textarea class="form-control" rows="3" placeholder="Catatan tambahan"></textarea>
          </div>
        </div>

        <div class="d-flex gap-2 mt-3">
          <a href="{{ url('/sapi') }}" class="btn btn-light">Kembali</a>
          <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#savedModal">
            Simpan (Prototype)
          </button>
        </div>

        <div class="modal fade" id="savedModal" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">Prototype</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                Form ini masih statik. Pada tahap implementasi, data sapi akan disimpan dan menghasilkan ID sapi otomatis.
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">OK</button>
              </div>
            </div>
          </div>
        </div>

      </form>
    </div>
  </div>
</div>
@endsection
