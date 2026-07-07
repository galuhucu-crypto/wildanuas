<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Barang - Sistem Gudang</title>
    <style>
        body { font-family: sans-serif; background-color: #f4f6f9; padding: 30px; }
        .form-container { background: white; padding: 25px; border-radius: 8px; max-width: 500px; margin: 0 auto; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn { padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; display: inline-block; }
        .btn-primary { background: #007bff; color: white; }
        .btn-secondary { background: #6c757d; color: white; margin-right: 10px; }
        .error-text { color: red; font-size: 12px; margin-top: 5px; }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Edit Data Barang</h2>
    <hr>
    
    <!-- Arahkan form action ke route update dengan membawa id barang, gunakan @method('PUT') -->
    <form action="{{ route('inventory.update', $barang->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label>Kode Barang</label>
            <input type="text" name="kode_barang" value="{{ old('kode_barang', $barang->kode_barang) }}" required>
            @error('kode_barang')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Nama Barang</label>
            <input type="text" name="nama_barang" value="{{ old('nama_barang', $barang->nama_barang) }}" required>
        </div>
        
        <div class="form-group">
            <label>Jumlah Stok</label>
            <input type="number" name="stok" value="{{ old('stok', $barang->stok) }}" required>
        </div>
        
        <div class="form-group">
            <label>Harga Barang (Angka saja)</label>
            <input type="number" name="harga" value="{{ old('harga', $barang->harga) }}" required>
            @error('harga')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>
        
        <div style="text-align: right; margin-top: 20px;">
            <a href="{{ route('barang.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </form>
</div>

</body>
</html>