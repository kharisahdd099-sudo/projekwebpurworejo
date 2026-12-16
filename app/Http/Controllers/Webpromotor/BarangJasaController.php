<?php

namespace App\Http\Controllers\Webpromotor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BarangJasaController extends Controller
{
    public function index(Request $request): View
    {
        $rupData = [
            'labels' => ['Penyedia', 'Swakelola', 'Penyedia dalam Swakelola'],
            'y2025'  => [1850, 620, 210],
            'y2026'  => [1960, 690, 245],
        ];

        $lpseData = [
            'labels' => ['Tender', 'Seleksi', 'Pengadaan Langsung', 'E-Purchasing', 'Penunjukan Langsung'],
            'y2025'  => [145, 12, 980, 420, 38],
            'y2026'  => [158, 15, 1050, 510, 41],
        ];

        return view('webpromotor.barang-jasa.index', compact('rupData', 'lpseData'));
    }
}