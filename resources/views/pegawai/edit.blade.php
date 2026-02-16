<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Edit Pegawai - SPK Pegawai Terbaik</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet">
  <style>
    :root {
      --primary-color: #3f51b5; /* Indigo */
      --secondary-color: #f5f7fa; /* Light Gray */
      --accent-color: #ff5252; /* Red-Orange */
      --text-dark: #212529;
      --card-bg: #fff;
    }

    body {
      font-family: 'Roboto', sans-serif;
      background-color: var(--secondary-color);
      color: var(--text-dark);
    }

    /* Header Section - Consistent with other pages */
    .header-section {
      background: var(--primary-color);
      color: #fff;
      padding: 4rem 0;
      margin-bottom: 2.5rem;
      position: relative;
      overflow: hidden;
    }
    .header-section::before {
      content: '';
      position: absolute;
      top: 0;
      right: -100px;
      width: 300px;
      height: 300px;
      background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
      transform: rotate(45deg);
    }
    .header-content {
      position: relative;
      z-index: 10;
      max-width: 1200px;
      margin: auto;
      padding: 0 15px;
    }
    .header-content h1 {
      font-family: 'Playfair Display', serif;
      font-weight: 600;
      letter-spacing: 2px;
      margin-bottom: 0.5rem;
    }
    .header-content p {
      color: rgba(255, 255, 255, 0.8);
      font-weight: 300;
    }

    /* Card Styling - Consistent with other pages */
    .card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
      overflow: hidden;
      border-left: 5px solid var(--primary-color);
    }

    .card-header {
      background-color: var(--card-bg);
      border-bottom: 1px solid #e9ecef;
      padding: 1.5rem 2rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .card-header h4 {
        font-weight: 600;
        border-left: 4px solid var(--accent-color);
        padding-left: 1rem;
        margin-bottom: 0;
    }

    /* Form Elements */
    .form-label {
        font-weight: 500;
        color: var(--text-dark);
        margin-bottom: 0.5rem;
    }
    .form-control {
      border-radius: 8px;
      padding: 0.75rem 1rem;
      border: 1px solid #ced4da;
      transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }
    .form-control:focus {
      border-color: var(--primary-color);
      box-shadow: 0 0 0 0.25rem rgba(63, 81, 181, 0.25);
    }
    .form-control[disabled] {
        background-color: #e9ecef;
        cursor: not-allowed;
    }
    
    /* Table Styling for Kriteria */
    .table-kriteria th, .table-kriteria td {
        padding: 0.8rem 1rem;
        vertical-align: middle;
    }
    .table-kriteria thead th {
        background-color: #f1f3f5;
        color: var(--text-dark);
        font-weight: 500;
        border-bottom: 1px solid #dee2e6;
    }
    .table-kriteria tbody tr:last-child td {
        border-bottom: none;
    }
    
    /* Button Styling - Consistent with other pages */
    .btn {
      font-weight: 500;
      border-radius: 8px;
      padding: 0.6rem 1.5rem;
      transition: all 0.3s ease;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }
    .btn-primary {
      background-color: var(--accent-color);
      border-color: var(--accent-color);
    }
    .btn-primary:hover {
      background-color: #e64a4a;
      border-color: #e64a4a;
      transform: translateY(-2px);
      box-shadow: 0 6px 15px rgba(255, 82, 82, 0.25);
    }
    .btn-success {
      background-color: #28a745;
      border-color: #28a745;
    }
    .btn-success:hover {
      background-color: #218838;
      border-color: #1e7e34;
      transform: translateY(-2px);
      box-shadow: 0 6px 15px rgba(40, 167, 69, 0.25);
    }
    .btn-secondary {
        background-color: var(--primary-color);
        border-color: var(--primary-color);
    }
    .btn-secondary:hover {
        background-color: #303f9f;
        border-color: #303f9f;
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(63, 81, 181, 0.25);
    }
    .alert {
        border-radius: 8px;
        border-left: 5px solid;
    }
    .alert-success { border-color: #28a745; }

    /* Heading for sections */
    .section-heading {
      font-family: 'Playfair Display', serif;
      font-weight: 600;
      color: var(--text-dark);
      margin-top: 2.5rem;
      margin-bottom: 1.5rem;
      font-size: 1.5rem;
    }
  </style>
</head>
<body>
<div class="container-fluid p-0">
  
  <div class="header-section">
    <div class="header-content">
      <h1 class="display-4">Edit Data Pegawai</h1>
      <p class="lead">Ubah informasi profil dan kriteria pegawai.</p>
    </div>
  </div>
  
  <div class="container py-4">
    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card mb-4">
      <div class="card-header">
        <h4 class="mb-0">Ubah Profil Pegawai</h4>
        <a href="{{ route('pegawai.index') }}" class="btn btn-secondary">← Kembali</a>
      </div>
      <div class="card-body p-4">
        <form action="{{ route('pegawai.update', $pegawai->id) }}" method="POST">
          @csrf @method('PUT')
          <div class="row g-4">
            <div class="col-md-6">
              <label for="nama" class="form-label">Nama Pegawai</label>
              <input type="text" name="nama" id="nama" value="{{ $pegawai->nama }}" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label for="departemen" class="form-label">Departemen</label>
              <input type="text" name="departemen" id="departemen" value="{{ $pegawai->departemen }}" class="form-control" required>
            </div>
          </div>
          <div class="mt-4 text-end">
            <button class="btn btn-primary">Simpan Perubahan</button>
          </div>
        </form>
      </div>
    </div>
    
    <div class="card">
      <div class="card-header">
        <h4 class="mb-0">Ubah Nilai Kriteria</h4>
      </div>
      <div class="card-body p-4">
        <form action="{{ route('nilai.updateTransaksi', $pegawai->id) }}" method="POST">
          @csrf
          <div class="table-responsive">
            <table class="table table-bordered align-middle table-kriteria">
              <thead class="bg-light">
                <tr>
                  <th class="col-kriteria">Kriteria</th>
                  <th class="col-transaksi">Transaksi</th>
                  <th class="col-score">Score (Otomatis)</th>
                </tr>
              </thead>
              <tbody>
                @foreach($pegawai->nilais as $n)
                  <tr>
                    <td>{{ $n->kriteria }}</td>
                    <td>
                      <input type="number" name="transaksi[{{ $n->id }}]" value="{{ $n->transaksi }}" class="form-control" step="0.01" min="0">
                    </td>
                    <td>
                      <input type="text" class="form-control" value="{{ $n->score }}" disabled>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
          <div class="text-end">
            <button class="btn btn-success">Simpan & Hitung Ulang Score</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
</body>
</html>