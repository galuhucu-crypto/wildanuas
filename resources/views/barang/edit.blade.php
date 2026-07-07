@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-dark font-weight-bold">Ubah Data Barang</div>

                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('inventory.update', $item->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group mb-3">
                            <label class="form-label font-weight-bold text-muted">Kode Barang</label>
                            <input type="text" class="form-control bg-light" value="{{ $item->kode_barang }}" disabled>
                            <small class="text-muted">*Kode barang bersifat permanen dan tidak bisa diganti.</small>
                        </div>

                        <div class="form-group mb-3">
                            <label for="nama_barang" class="form-label font-weight-bold">Nama Barang</label>
                            <input type="text" class="form-control @error('nama_barang') is-invalid @enderror" id="nama_barang" name="nama_barang" value="{{ old('nama_barang', $item->nama_barang) }}" required>
                        </div>

                        <div class="form-group mb-3">
                            <label for="stok" class="form-label font-weight-bold">Jumlah Stok</label>
                            <input type="number" class="form-control @error('stok') is-invalid @enderror" id="stok" name="stok" min="0" value="{{ old('stok', $item->stok) }}" required>
                        </div>

                        <div class="form-group mb-4">
                            <label for="lokasi" class="form-label font-weight-bold">Lokasi Rak / Gudang</label>
                            <input type="text" class="form-control @error('lokasi') is-invalid @enderror" id="lokasi" name="lokasi" value="{{ old('lokasi', $item->lokasi_rak) }}" required>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('inventory.index') }}" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection