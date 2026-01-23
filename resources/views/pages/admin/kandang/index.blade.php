@extends('layout.index_admin')

@section('content')
@php
  $kandangs = [
    ['id'=>1,'nama'=>'Kandang A','ket'=>'Sapi bakalan','status'=>'Aktif'],
    ['id'=>2,'nama'=>'Kandang B','ket'=>'Penggemukan','status'=>'Aktif'],
    ['id'=>3,'nama'=>'Kandang C','ket'=>null,'status'=>'Nonaktif'],
    ['id'=>4,'nama'=>'Kandang D','ket'=>'Karantina','status'=>'Aktif'],
  ];
@endphp

<div class="container-fluid">
  <div class="d-flex align-items-center justify-content-between mb-3">
    <div>
      <h4 class="mb-1">Manajemen Kandang</h4>
      <div class="text-muted">Master data kandang. Kandang nonaktif tidak bisa dipilih saat input sapi baru.</div>
    </div>
    <a href="{{ url('/kandang/create') }}" class="btn btn-primary">
      + Tambah Kandang
    </a>
  </div>

  <div class="card">
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-striped align-middle mb-0">
          <thead>
            <tr>
              <th style="width: 220px;">Nama Kandang</th>
              <th>Keterangan</th>
              <th style="width: 140px;">Status</th>
              <th style="width: 220px;">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @foreach($kandangs as $k)
              <tr>
                <td class="fw-semibold">{{ $k['nama'] }}</td>
                <td class="text-muted">{{ $k['ket'] ?? '-' }}</td>
                <td>
                  @if($k['status'] === 'Aktif')
                    <span class="badge bg-success">Aktif</span>
                  @else
                    <span class="badge bg-secondary">Nonaktif</span>
                  @endif
                </td>
                <td>
                  <a class="btn btn-sm btn-outline-secondary" href="{{ url('/kandang/'.$k['id'].'/edit') }}">Edit</a>
                  @if($k['status'] === 'Aktif')
                    <button class="btn btn-sm btn-outline-danger" type="button" data-bs-toggle="modal" data-bs-target="#modalNonaktif{{ $k['id'] }}">
                      Nonaktifkan
                    </button>

                    <!-- Modal Konfirmasi -->
                    <div class="modal fade" id="modalNonaktif{{ $k['id'] }}" tabindex="-1" aria-hidden="true">
                      <div class="modal-dialog">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title">Nonaktifkan Kandang</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                          </div>
                          <div class="modal-body">
                            Anda yakin ingin menonaktifkan <span class="fw-semibold">{{ $k['nama'] }}</span>?
                            <div class="text-muted mt-2">Catatan: data sapi tidak dihapus. Kandang nonaktif tidak akan muncul saat input sapi baru.</div>
                          </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Ya, Nonaktifkan (Prototype)</button>
                          </div>
                        </div>
                      </div>
                    </div>
                  @else
                    <button class="btn btn-sm btn-outline-success" type="button" data-bs-dismiss="modal">
                      Aktifkan (Prototype)
                    </button>
                  @endif
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="alert alert-info mt-3 mb-0">
    <div class="fw-semibold">Catatan MVP</div>
    <div>Belum ada fitur mutasi sapi antar kandang (dapat ditambahkan pada fase lanjutan).</div>
  </div>
</div>
@endsection
