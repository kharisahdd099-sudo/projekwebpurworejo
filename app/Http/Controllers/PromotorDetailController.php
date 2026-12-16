<?php

namespace App\Http\Controllers;

use App\Models\Promotor;
use App\Models\PromotorDetail;
use Illuminate\Http\Request;

class PromotorDetailController extends Controller
{
    public function store(Request $request, Promotor $promotor)
    {
        $validated = $request->validate([
            'order' => 'required|integer|min:1',
            'tipe' => 'required|string|max:100',
            'height' => 'nullable|integer|min:50',
            'url' => 'required|string|max:2000',
            'col' => 'required|integer|min:1|max:12',
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:Active,Disable',
        ]);

        $promotor->details()->create([
            'urutan' => $validated['order'],
            'tipe' => $validated['tipe'],
            'height' => $validated['height'] ?? null,
            'url' => $validated['url'],
            'col' => $validated['col'],
            'nama' => $validated['nama'],
            'deskripsi' => $validated['deskripsi'] ?? '',
            'status' => $validated['status'],
        ]);

        return response()->json([
            'message' => 'Data berhasil ditambahkan.'
        ]);
    }

    public function update(Request $request, Promotor $promotor, PromotorDetail $detail)
    {
        abort_unless((int) $detail->promotor_id === (int) $promotor->id, 404);

        $validated = $request->validate([
            'order' => 'required|integer|min:1',
            'tipe' => 'required|string|max:100',
            'height' => 'nullable|integer|min:50',
            'url' => 'required|string|max:2000',
            'col' => 'required|integer|min:1|max:12',
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:Active,Disable',
        ]);

        $detail->update([
            'urutan' => $validated['order'],
            'tipe' => $validated['tipe'],
            'height' => $validated['height'] ?? null,
            'url' => $validated['url'],
            'col' => $validated['col'],
            'nama' => $validated['nama'],
            'deskripsi' => $validated['deskripsi'] ?? '',
            'status' => $validated['status'],
        ]);

        return response()->json([
            'message' => 'Data berhasil diperbarui.'
        ]);
    }

    public function destroy(Promotor $promotor, PromotorDetail $detail)
    {
        abort_unless((int) $detail->promotor_id === (int) $promotor->id, 404);

        $detail->delete();

        return response()->json([
            'message' => 'Data berhasil dihapus.'
        ]);
    }
}
