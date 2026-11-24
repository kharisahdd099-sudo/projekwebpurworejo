<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Subkategori;

class Kategori extends Model
{
    protected $table = 'kategori';

    protected $fillable = [
        'nama_kategori',
        'aplikasi',
        'status',
        'order',
        'icon',
    ];

    public function subkategori()
    {
        return $this->hasMany(Subkategori::class, 'kategori_id');
    }
}