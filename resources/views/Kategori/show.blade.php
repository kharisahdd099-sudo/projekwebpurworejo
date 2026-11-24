 @extends('layouts.app')

@section('title', 'Detail Kategori - Purworejo Smart City')

@section('content')
<div class="content-header">
    <div>
        <h1>Detail Kategori</h1>
        <div class="breadcrumb">
            Halo / Kategori / Detail
        </div>
    </div>
</div>

<div class="card" style="padding: 24px;">
    <h2 style="margin-bottom: 20px;">Informasi Kategori</h2>

    <div style="margin-bottom: 15px;">
        <strong>ID Kategori:</strong>
        {{ $kategori->id }}
    </div>

    <div style="margin-bottom: 15px;">
        <strong>Aplikasi:</strong>
        {{ $kategori->aplikasi ?? '-' }}
    </div>

    <div style="margin-bottom: 15px;">
        <strong>Urutan:</strong>
        {{ $kategori->order ?? '-' }}
    </div>

    <div style="margin-bottom: 15px;">
        <strong>Nama Kategori:</strong>
        {{ $kategori->nama_kategori }}
    </div>

    <div style="margin-bottom: 20px;">
        <strong>Status:</strong>
        {{ $kategori->status ?? '-' }}
    </div>

    <a href="{{ route('kategori.index') }}"
       class="btn-add"
       style="display: inline-block; text-decoration: none;">
        Kembali
    </a>
</div>
@endsection