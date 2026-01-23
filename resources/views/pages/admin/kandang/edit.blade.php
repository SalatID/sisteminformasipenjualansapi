@extends('layout.index_admin')

@section('content')
@php
  $kandang = ['id'=>1,'nama'=>'Kandang A','ket'=>'Sapi bakalan','status'=>'Aktif'];
@endphp

<div class="container-fluid">
  <div class="mb-3">
    <h4 class="mb-1">Edit Kandang</h4>
    <div class="text-muted">Form prototype (data statik).</div>
  </div>

  <div class="card">
    <div class="card-body">
      <form action="#" method="post">
        @csrf
        @method('PUT')

        <div class="mb-3">
          <label class="form-label">Nama Kandang</label>
          <input type="text" class="form-control" value="{{ $kandang['nama'] }}">
        </div>

        <div class="mb-3">
          <label class="form-label">Keterangan (opsional)</label>
          <textarea class="form-control" rows="3">{{ $kandang['ket'] }}</textarea>
        </div>

        <div class="mb-3">
          <label class="form-label">Status</label>
          <select class="form-control">
            <option {{ $kandang['status']==='Aktif'?'selected':'' }}>Aktif</option>
            <option {{ $kandang['status']==='Nonaktif'?'selected':'' }}>Nonaktif</option>
          </select>
        </div>

        <div class="d-flex gap-2">
          <a href="{{ url('/kandang') }}" class="btn btn-light">Kembali</a>
          <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#updatedModal">
            Update (Prototype)
          </button>
        </div>

        <div class="modal fade" id="updatedModal" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">Prototype</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                Perubahan belum disimpan (konten masih statik). Nanti di tahap implementasi akan mengupdate data di database.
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
