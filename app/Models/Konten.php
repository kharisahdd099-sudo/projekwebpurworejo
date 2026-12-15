<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Pengguna;

class Konten extends Model
{
    use HasFactory;

    protected $table = 'kontens';

    protected $fillable = [
        'pengguna_id',
        'kategori_id',
        'subkategori_id',
        'order',
        'nama_konten',
        'konten',
        'deskripsi',
        'hit',
        'status',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id', 'id');
    }

    public function subkategori()
    {
        return $this->belongsTo(Subkategori::class, 'subkategori_id', 'id');
    }

    
    public function datapengguna()
    {
        return $this->belongsTo(Pengguna::class, 'pengguna_id', 'id');
    }
}
