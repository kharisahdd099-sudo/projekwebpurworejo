<?php

namespace App\Http\Controllers\Webpromotor;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class RealisasiAnggaranController extends Controller
{
    public function index(): View
    {
        return view('webpromotor.realisasi-anggaran');
    }
}
