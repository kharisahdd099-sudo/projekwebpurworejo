<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Promotor extends Model
{
    protected $table = 'promotors';

    protected $fillable = [
        'urutan',
        'menu',
        'deskripsi',
        'hit',
        'icon',
        'status',
    ];

    // Relasi ke tabel promotor_details
    public function details()
    {
        return $this->hasMany(PromotorDetail::class, 'promotor_id');
    }
}
