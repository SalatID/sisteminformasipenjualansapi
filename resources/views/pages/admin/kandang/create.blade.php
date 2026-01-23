@extends('layout.index_admin')

@section('content')
<div class="container-fluid">
  <div class="mb-3">
    <h4 class="mb-1">Tambah Kandang</h4>
    <div class="text-muted">Form prototype (belum menyimpan ke database).</div>
  </div>

  <div class="card">
    <div class="card-body">
      <form action="#" method="post">
        @csrf

        <div class="mb-3">
          <label class="form-label">Nama Kandang</label>
          <input type="text" class="form-control" placeholder="Contoh: Kandang A">
        </div>

        <div class="mb-3">
          <label class="form-label">Keterangan (opsional)</label>
          <textarea class="form-control" rows="3" placeholder="Contoh: penggemukan / karantina / dll"></textarea>
        </div>

        <div class="mb-3">
          <label class="form-label">Status</label>
          <select class="form-control">
            <option selected>Aktif</option>
            <option>Nonaktif</option>
          </select>
        </div>

        <div class="d-flex gap-2">
          <a href="{{ url('/kandang') }}" class="btn btn-light">Kembali</a>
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
                Form ini masih statik. Pada tahap implementasi, tombol ini akan menyimpan data ke database.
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
