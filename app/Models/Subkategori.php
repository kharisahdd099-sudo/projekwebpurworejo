<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subkategori extends Model
{
    protected $table = 'subkategoris';

    protected $fillable = [
        'pengguna',
        'kategori_id',
        'order',
        'nama_subkategori',
        'status',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id','id');
    }
}
