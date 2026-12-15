<?php

namespace App\Http\Controllers;

use App\Models\Konten;
use App\Models\Promotor;
use Illuminate\Support\Facades\DB;

class DataController extends Controller
{
    public function konten()
    {
        $kontens = Konten::with(['kategori', 'subkategori'])
            ->where('status', 'Active')
            ->orderBy('order', 'asc')
            ->get()
            ->map(function ($item) {
                $item->konten_datas = DB::table('konten_datas')
                    ->where('konten_id', $item->id)
                    ->where('status', 'Active')
                    ->orderBy('order', 'asc')
                    ->get();
                return $item;
            });

        return response()->json([
            'status' => 'success',
            'data' => $kontens,
        ]);
    }

    public function promotor()
    {
        $promotors = Promotor::with('details')
            ->where('status', 'Active')
            ->orderBy('urutan', 'asc')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $promotors,
        ]);
    }
}