@extends('layout.index_admin')

@section('content')
@php
  $pelanggans = [
    ['id'=>1,'nama'=>'Pak Budi','kontak'=>'0812-0000-1111','alamat'=>'Desa Sukamaju'],
    ['id'=>2,'nama'=>'Bu Rina','kontak'=>'0813-2222-3333','alamat'=>'Kec. Sejahtera'],
    ['id'=>3,'nama'=>'Pak Joko','kontak'=>'0821-4444-5555','alamat'=>'Kota Baru'],
  ];
@endphp

<div class="container-fluid">
  <div class="d-flex align-items-center justify-content-between mb-3">
    <div>
      <h4 class="mb-1">Pelanggan</h4>
      <div class="text-muted">Master data pelanggan dan akses ke detail riwayat transaksi.</div>
    </div>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahPelanggan">
      + Tambah Pelanggan
    </button>
  </div>

  <div class="card">
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-striped align-middle mb-0">
          <thead>
            <tr>
              <th style="width: 260px;">Nama</th>
              <th style="width: 200px;">Kontak</th>
              <th>Alamat</th>
              <th style="width: 120px;">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @foreach($pelanggans as $p)
              <tr>
                <td class="fw-semibold">{{ $p['nama'] }}</td>
                <td>{{ $p['kontak'] }}</td>
                <td class="text-muted">{{ $p['alamat'] }}</td>
                <td>
                  <a href="{{ url('/pelanggan/'.$p['id']) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="modal fade" id="modalTambahPelanggan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Tambah Pelanggan</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form>
            <div class="mb-3">
              <label class="form-label">Nama</label>
              <input type="text" class="form-control" placeholder="Nama pelanggan">
            </div>
            <div class="mb-3">
              <label class="form-label">Kontak</label>
              <input type="text" class="form-control" placeholder="No HP / WA">
            </div>
            <div class="mb-0">
              <label class="form-label">Alamat</label>
              <textarea class="form-control" rows="3" placeholder="Alamat"></textarea>
            </div>
          </form>
          <div class="text-muted mt-2">Prototype: tombol simpan belum menambah data.</div>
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
