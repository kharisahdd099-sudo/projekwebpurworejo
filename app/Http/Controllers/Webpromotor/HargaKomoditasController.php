<?php

namespace App\Http\Controllers\Webpromotor;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class HargaKomoditasController extends Controller
{
    public function index(): View
    {
        return view('webpromotor.harga-komoditas');
    }
}
