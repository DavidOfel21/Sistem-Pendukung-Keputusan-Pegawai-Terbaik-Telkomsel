<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>SPK Pegawai Terbaik - Data Pegawai</title>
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

    /* Asymmetric Header */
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

    /* Card Styling */
    .card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
      overflow: hidden;
      border-left: 5px solid var(--primary-color);
      transition: all 0.3s ease;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
    }

    .card-header {
      background-color: var(--card-bg);
      border-bottom: 1px solid #e9ecef;
      padding: 1.5rem 2rem;
    }

    .card-header h4 {
        font-weight: 600;
        border-left: 4px solid var(--accent-color);
        padding-left: 1rem;
    }

    /* Table Styling */
    .table-hover tbody tr:hover {
      background-color: #f1f3f5;
      transform: none; /* Override card hover */
      box-shadow: none;
    }
    
    .table th, .table td {
        padding: 1rem;
    }

    /* Details Styling */
    details summary {
      cursor: pointer;
      list-style: none;
      font-weight: 500;
      color: var(--primary-color);
      position: relative;
    }

    details summary::after {
      content: '▾';
      font-size: 1.5rem;
      position: absolute;
      right: 0;
      top: 50%;
      transform: translateY(-50%);
      transition: transform 0.2s ease;
    }

    details[open] summary::after {
      transform: translateY(-50%) rotate(180deg);
    }

    .sub-table {
      background-color: #fcfcfc;
      border: 1px solid var(--secondary-color);
    }
    
    .sub-table th {
        font-weight: 500;
        color: var(--text-dark);
    }

    /* Button Styling */
    .btn {
      font-weight: 500;
      border-radius: 8px;
      padding: 0.6rem 1.5rem;
      transition: all 0.3s ease;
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

    .btn-sm {
        border-radius: 6px;
    }

    /* Utility Classes */
    .me-3 { margin-right: 1rem!important; }
  </style>
</head>
<body>
<div class="container-fluid p-0">
  
  <div class="header-section">
    <div class="header-content">
      <h1 class="display-4">SPK Pegawai Terbaik</h1>
      <p class="lead">Dashboard Data Pegawai</p>
    </div>
  </div>
  
  <div class="container py-4">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Daftar Pegawai</h4>
        <div>
          <a href="{{ route('dashboard') }}" class="btn btn-secondary me-2">← Kembali</a>
          <a href="{{ route('pegawai.create') }}" class="btn btn-primary">Tambah Pegawai</a>
        </div>
      </div>

      <div class="card-body p-4">
        @if(session('success'))
          <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if($pegawais->count())
        <div class="table-responsive">
          <table class="table table-hover align-middle">
            <thead>
              <tr>
                <th style="width: 25%;">Nama</th>
                <th style="width: 20%;">Departemen</th>
                <th style="width: 35%;">Nilai Kriteria</th>
                <th class="text-center" style="width: 20%;">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @foreach($pegawais as $p)
              <tr>
                <td class="fw-semibold">{{ $p->nama }}</td>
                <td>{{ $p->departemen }}</td>
                <td>
                  <details>
                    <summary>Tampilkan Nilai Kriteria</summary>
                    <div class="mt-3">
                      <table class="table table-sm sub-table">
                        <thead>
                          <tr>
                            <th>Kriteria</th>
                            <th class="text-end">Transaksi</th>
                            <th class="text-end">Score</th>
                          </tr>
                        </thead>
                        <tbody>
                          @foreach($p->nilais as $n)
                            <tr>
                              <td>{{ $n->kriteria }}</td>
                              <td class="text-end">{{ $n->transaksi }}</td>
                              <td class="text-end">{{ $n->score }}</td>
                            </tr>
                          @endforeach
                        </tbody>
                      </table>
                    </div>
                  </details>
                </td>
                <td class="text-center">
                  <a href="{{ route('pegawai.edit', $p->id) }}" class="btn btn-sm btn-warning">Edit</a>
                  <form action="{{ route('pegawai.destroy', $p->id) }}" method="POST" class="d-inline"
                        onsubmit="return confirm('Yakin ingin menghapus pegawai ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                  </form>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
        @else
          <div class="alert alert-info text-center mb-0">Belum ada data pegawai.</div>
        @endif
      </div>
    </div>
  </div>
</div>
</body>
</html>