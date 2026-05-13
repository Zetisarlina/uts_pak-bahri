<?php

namespace App\Http\Controllers;

use App\Models\Lansia;

class DashboardController extends Controller
{
    public function index()
    {
        $total = Lansia::count();

        // ambil data secukupnya + kolom penting saja
        $data = Lansia::select('nama','latitude','longitude')
                      ->whereNotNull('latitude')
                      ->whereNotNull('longitude')
                      ->limit(100)
                      ->get();

        return view('dashboard', compact('total','data'));
    }
}