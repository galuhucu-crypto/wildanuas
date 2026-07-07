<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Gudang</title>
    <style>
        body { font-family: sans-serif; background-color: #f4f6f9; padding: 30px; }
        .dashboard-container { background: white; padding: 30px; border-radius: 8px; max-width: 800px; margin: 0 auto; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .role-badge { display: inline-block; padding: 5px 12px; border-radius: 20px; font-weight: bold; font-size: 14px; text-transform: uppercase; margin-top: 5px; }
        .admin-badge { background-color: #d4edda; color: #155724; }
        .staff-badge { background-color: #cce5ff; color: #004085; }
        .menu-section { margin-top: 30px; display: flex; gap: 15px; }
        .btn { padding: 12px 20px; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; display: inline-block; font-size: 15px; font-weight: bold; }
        .btn-primary { background: #007bff; color: white; }
        .btn-danger { background: #dc3545; color: white; }
    </style>
</head>
<body>

<div class="dashboard-container">
    <h2>Sistem Informasi Gudang</h2>
    <hr>
    
    <h3>Halo, {{ Auth::user()->name }}!</h3>
    
    @if(Auth::user()->role === 'admin')
        <div class="role-badge admin-badge">Role: Admin</div>
    @else
        <div class="role-badge staff-badge">Role: Staff</div>
    @endif

    <div class="menu-section">
        <a href="{{ route('barang.index') }}" class="btn btn-primary">Buka Data Barang</a>
        
        <form action="{{ route('logout') }}" method="POST" style="display: inline;">
            @csrf
            <button type="submit" class="btn btn-danger">Keluar (Logout)</button>
        </form>
    </div>
</div>

</body>
</html>