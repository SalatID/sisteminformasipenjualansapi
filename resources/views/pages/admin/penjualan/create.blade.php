@extends('layout.index_admin')

@section('content')
@php
  $sapiTersedia = ['SP-001','SP-004']; // hanya status Tersedia
  $pelanggans = ['Pak Budi','Bu Rina','Pak Joko'];
@endphp

<div class="container-fluid">
  <div class="mb-3">
    <h4 class="mb-1">Buat Penjualan</h4>
    <div class="text-muted">Prototype: saat transaksi dibuat, status sapi berubah menjadi Terjual (nanti pada implementasi).</div>
  </div>

  <div class="card">
    <div class="card-body">
      <form action="#" method="post">
        @csrf

        <div class="row g-3">
          <div class="col-md-4">
            <label class="form-label">Pilih Sapi (Tersedia)</label>
            <select class="form-control">
              <option selected disabled>Pilih sapi</option>
              @foreach($sapiTersedia as $s)
                <option>{{ $s }}</option>
              @endforeach
            </select>
          </div>

          <div class="col-md-4">
            <label class="form-label">Pelanggan</label>
            <select class="form-control">
              <option selected disabled>Pilih pelanggan</option>
              @foreach($pelanggans as $p)
                <option>{{ $p }}</option>
              @endforeach
              <option>+ Tambah Pelanggan (Prototype)</option>
            </select>
          </div>

          <div class="col-md-4">
            <label class="form-label">Tanggal Jual</label>
            <input type="date" class="form-control" value="2026-01-22">
          </div>

          <div class="col-md-6">
            <label class="form-label">Harga Jual</label>
            <input type="number" class="form-control" placeholder="Contoh: 22000000">
          </div>

          <div class="col-md-6">
            <label class="form-label">Jumlah Cicilan (1–5)</label>
            <select class="form-control">
              <option>1</option>
              <option selected>2</option>
              <option>3</option>
              <option>4</option>
              <option>5</option>
            </select>
          </div>
        </div>

        <div class="d-flex gap-2 mt-3">
          <a href="{{ url('/penjualan') }}" class="btn btn-light">Kembali</a>
          <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
            Buat Transaksi (Prototype)
          </button>
        </div>

        <div class="modal fade" id="createModal" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">Prototype</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                Transaksi belum tersimpan (konten statik). Pada implementasi:
                <ul class="mt-2 mb-0">
                  <li>Membuat transaksi penjualan.</li>
                  <li>Menghasilkan nomor transaksi.</li>
                  <li>Mengubah status sapi menjadi <span class="fw-semibold">Terjual</span>.</li>
                </ul>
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
