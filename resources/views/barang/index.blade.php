@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Daftar Inventori Gudang</h5>
            <a href="{{ route('inventory.create') }}" class="btn btn-light btn-sm font-weight-bold">Tambah Barang Baru</a>
        </div>

        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="table-responsive">
                <table class="table table-striped table-bordered text-center align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Kode Barang</th>
                            <th>Nama Barang</th>
                            <th>Jumlah Stok</th>
                            <th>Lokasi Rak</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $item)
                        <tr>
                            <td class="font-weight-bold text-secondary">{{ $item->kode_barang }}</td>
                            <td>{{ $item->nama_barang }}</td>
                            <td>
                                <span class="badge {{ $item->stok > 5 ? 'bg-success' : 'bg-danger' }}">
                                    {{ $item->stok }} Pcs
                                </span>
                            </td>
                            <!-- Menggunakan kolom lokasi_rak -->
                            <td>{{ $item->lokasi_rak }}</td>
                            <td>
                                <a href="{{ route('inventory.edit', $item->id) }}" class="btn btn-sm btn-warning">Ubah</a>

                                @if(auth()->user() && auth()->user()->role === 'admin')
                                    <form action="{{ route('inventory.destroy', $item->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus barang ini?')">Hapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-muted py-3">Belum ada data barang di dalam basis data gudang.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="mt-3 d-flex justify-content-center">
                {{ $items->links() }}
            </div>
        </div>
    </div>
</div>
@endsection