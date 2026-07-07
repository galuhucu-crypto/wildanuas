<?php

namespace App\Http\Controllers;

use App\Models\Barang;

class DashboardController extends Controller
{
    public function index()
    {
        // Mengambil jumlah data barang dari database untuk ditampilkan di dashboard
        $totalBarang = Barang::count();

        return view('dashboard', compact('totalBarang'));
    }
}