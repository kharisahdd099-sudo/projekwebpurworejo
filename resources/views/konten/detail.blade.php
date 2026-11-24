<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detail Konten - Purworejo Smart City</title>
  <!-- Bootstrap 5 CSS & Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background-color: #f4f6f9;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .card-custom {
      border: none;
      border-top: 3px solid #0d6efd;
      border-radius: 8px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.05);
    }
    .url-truncate {
      max-width: 280px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      display: inline-block;
      vertical-align: middle;
    }
    .table th {
      font-size: 0.85rem;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      color: #495057;
      background-color: #f8f9fa;
    }
  </style>
</head>
<body>

<div class="container-fluid py-4 px-4">
  
  <!-- Header & Breadcrumb -->
  <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
    <div>
      <h4 class="fw-bold mb-1 text-dark">Detail Konten: TNDE</h4>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0 small">
          <li class="breadcrumb-item"><a href="#" class="text-decoration-none">Kepala Daerah</a></li>
          <li class="breadcrumb-item"><a href="#" class="text-decoration-none">DATA KABUPATEN</a></li>
          <li class="breadcrumb-item"><a href="#" class="text-decoration-none">DATA KOMINFO</a></li>
          <li class="breadcrumb-item active fw-semibold text-primary" aria-current="page">TNDE</li>
        </ol>
      </nav>
    </div>
    <div class="mt-3 mt-md-0">
      <a href="/admin/konten" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Konten
      </a>
    </div>
  </div>

  <!-- Card 1: Informasi Utama Konten -->
  <div class="card card-custom mb-4">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
      <h6 class="mb-0 fw-bold text-primary">
        <i class="bi bi-info-circle-fill me-2"></i>Informasi Konten
      </h6>
      <button class="btn btn-sm btn-light border text-primary fw-medium" data-bs-toggle="modal" data-bs-target="#modalEditKonten">
        <i class="bi bi-pencil-square me-1"></i> Ubah Info Konten
      </button>
    </div>
    <div class="card-body">
      <div class="row g-3">
        <div class="col-md-4">
          <label class="form-label text-muted small fw-semibold mb-1">Nama Konten</label>
          <div class="p-2 bg-light rounded border fw-bold text-dark">TNDE</div>
        </div>
        <div class="col-md-4">
          <label class="form-label text-muted small fw-semibold mb-1">Kategori / Subkategori</label>
          <div class="p-2 bg-light rounded border text-dark">DATA KABUPATEN / DATA KOMINFO</div>
        </div>
        <div class="col-md-4">
          <label class="form-label text-muted small fw-semibold mb-1">Status Publikasi</label>
          <div class="p-2 bg-light rounded border">
            <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-1">
              <i class="bi bi-check-circle-fill me-1"></i> Active
            </span>
          </div>
        </div>
        <div class="col-12">
          <label class="form-label text-muted small fw-semibold mb-1">Deskripsi</label>
          <div class="p-2 bg-light rounded border text-muted fst-italic">
            Belum ada deskripsi yang ditambahkan untuk konten TNDE.
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Card 2: Daftar Data / Endpoint Visualisasi -->
  <div class="card card-custom">
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
      <div>
        <h6 class="mb-0 fw-bold text-primary">
          <i class="bi bi-bar-chart-line-fill me-2"></i>Konfigurasi Visualisasi & Endpoint API
        </h6>
        <small class="text-muted">Kelola sumber data API dan tata letak grafik untuk konten ini</small>
      </div>
      <div class="d-flex gap-2">
        <button class="btn btn-primary btn-sm px-3" data-bs-toggle="modal" data-bs-target="#modalTambahData">
          <i class="bi bi-plus-circle me-1"></i> Tambah Data
        </button>
        <button class="btn btn-purple btn-sm px-3 text-white" style="background-color: #8e44ad;">
          <i class="bi bi-eye me-1"></i> Preview Dashboard
        </button>
      </div>
    </div>

    <div class="card-body">
      <!-- Toolbar Export & Pencarian -->
      <div class="row g-2 justify-content-between align-items-center mb-3">
        <div class="col-auto">
          <div class="btn-group btn-group-sm" role="group">
            <button type="button" class="btn btn-outline-secondary"><i class="bi bi-clipboard me-1"></i> Copy</button>
            <button type="button" class="btn btn-outline-secondary"><i class="bi bi-filetype-csv me-1"></i> CSV</button>
            <button type="button" class="btn btn-outline-secondary"><i class="bi bi-printer me-1"></i> Print</button>
          </div>
        </div>
        <div class="col-auto d-flex align-items-center gap-2">
          <div class="input-group input-group-sm">
            <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
            <input type="text" class="form-control" placeholder="Cari nama atau URL...">
          </div>
          <select class="form-select form-select-sm w-auto">
            <option value="10">10</option>
            <option value="20" selected>20</option>
            <option value="50">50</option>
          </select>
        </div>
      </div>

      <!-- Tabel Data -->
      <div class="table-responsive">
        <table class="table table-hover align-middle border">
          <thead>
            <tr>
              <th class="text-center" style="width: 50px;">No</th>
              <th class="text-center" style="width: 130px;">Aksi</th>
              <th class="text-center" style="width: 80px;">Order</th>
              <th style="width: 140px;">Tipe Chart</th>
              <th>Endpoint URL</th>
              <th class="text-center" style="width: 90px;">Lebar Col</th>
              <th>Nama Widget</th>
              <th>Deskripsi</th>
              <th class="text-center" style="width: 100px;">Status</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td class="text-center fw-semibold">1</td>
              <td class="text-center">
                <div class="btn-group btn-group-sm">
                  <button class="btn btn-outline-primary" title="Edit Data"><i class="bi bi-pencil"></i></button>
                  <button class="btn btn-outline-info" title="Test Koneksi API"><i class="bi bi-lightning-charge"></i></button>
                  <button class="btn btn-outline-danger" title="Hapus Data"><i class="bi bi-trash"></i></button>
                </div>
              </td>
              <td class="text-center">
                <span class="badge bg-secondary rounded-pill">1</span>
              </td>
              <td>
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                  <i class="bi bi-graph-up me-1"></i> Chart Line
                </span>
              </td>
              <td>
                <div class="d-flex align-items-center gap-2">
                  <code class="url-truncate text-dark bg-light px-2 py-1 rounded border" title="https://wso2.purworejokab.go.id:8244/totalsurat/v1/suratMasukEksternal/token/f5e8ad15-86e7-34f2-bd69-32885a8bd31d">
                    https://wso2.purworejokab.go.id:8244/totalsurat/v1/suratMasukEksternal/token/...
                  </code>
                  <button class="btn btn-sm btn-light border py-0 px-2" onclick="copyUrl('https://wso2.purworejokab.go.id:8244/totalsurat/v1/suratMasukEksternal/token/f5e8ad15-86e7-34f2-bd69-32885a8bd31d')" title="Salin URL Lengkap">
                    <i class="bi bi-files small"></i>
                  </button>
                </div>
              </td>
              <td class="text-center">
                <span class="badge bg-light text-dark border">Col 1</span>
              </td>
              <td class="fw-semibold text-dark">Total Surat Masuk Eksternal</td>
              <td class="text-muted small">Statistik surat masuk eksternal pada sistem TNDE</td>
              <td class="text-center">
                <span class="badge bg-success">Active</span>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination Footer -->
      <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center mt-3 gap-2">
        <div class="text-muted small">
          Menampilkan <strong>1</strong> sampai <strong>1</strong> dari <strong>1</strong> data
        </div>
        <nav>
          <ul class="pagination pagination-sm mb-0">
            <li class="page-item disabled"><a class="page-link" href="#">Prev</a></li>
            <li class="page-item active"><a class="page-link" href="#">1</a></li>
            <li class="page-item disabled"><a class="page-link" href="#">Next</a></li>
          </ul>
        </nav>
      </div>
    </div>
  </div>

</div>

<!-- Script Sederhana untuk Copy URL -->
<script>
  function copyUrl(url) {
    navigator.clipboard.writeText(url);
    alert('Endpoint URL berhasil disalin ke clipboard!');
  }
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>