<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PromotorDetail extends Model
{
    protected $table = 'promotor_details';

    protected $fillable = [
        'promotor_id',
        'urutan',
        'tipe',
        'height',
        'url',
        'col',
        'nama',
        'deskripsi',
        'status',
    ];

    public function promotor()
    {
        return $this->belongsTo(Promotor::class);
    }
}
