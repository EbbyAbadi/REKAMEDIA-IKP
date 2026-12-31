<?php
namespace App\Http\Controllers;

use App\Models\{Platform, Publikasi};

class DashboardController extends Controller
{
    public function index()
    {
        $bulanIni = fn ($q) => $q->whereYear('tanggal_tayang', now()->year)
                                 ->whereMonth('tanggal_tayang', now()->month);

        return view('dashboard', [
            'total'     => Publikasi::where($bulanIni)->count(),
            'platforms' => Platform::withCount(['publikasis' => $bulanIni])->get(),
        ]);
    }
}