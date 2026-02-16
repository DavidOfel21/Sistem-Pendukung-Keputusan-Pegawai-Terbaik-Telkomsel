<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Tambah Pegawai - SPK Pegawai Terbaik</title>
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

    /* Header Section - Consistent with Daftar Pegawai */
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

    /* Card Styling - Consistent with Daftar Pegawai */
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
    
    .table-kriteria .col-kriteria {
        width: 30%; /* Slightly wider for kriteria name */
    }
    .table-kriteria .col-transaksi {
        width: 35%; /* Wider for transactions */
    }
    .table-kriteria .col-score {
        width: 35%; /* Wider for automatic score */
    }

    /* Button Styling - Consistent with Daftar Pegawai */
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
    .alert-danger { border-color: #dc3545; }

    /* Heading for Kriteria */
    .h5-custom {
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
      <h1 class="display-4">Tambah Data Pegawai</h1>
      <p class="lead">Isi informasi dan kriteria untuk pegawai baru.</p>
    </div>
  </div>
  
  <div class="container py-4">
    <div class="card">
      <div class="card-header">
        <h4 class="mb-0">Form Tambah Pegawai</h4>
        <a href="{{ route('pegawai.index') }}" class="btn btn-secondary">← Kembali</a>
      </div>

      <div class="card-body p-4">
        @if ($errors->any())
          <div class="alert alert-danger mb-4">
            <ul class="mb-0">
              @foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach
            </ul>
          </div>
        @endif

        <form action="{{ route('pegawai.store') }}" method="POST">
          @csrf
          <div class="mb-4">
            <label for="nama" class="form-label">Nama Pegawai</label>
            <input type="text" name="nama" id="nama" class="form-control" value="{{ old('nama') }}" required placeholder="Masukkan nama lengkap pegawai">
          </div>
          <div class="mb-4">
            <label for="departemen" class="form-label">Departemen</label>
            <input type="text" name="departemen" id="departemen" class="form-control" value="{{ old('departemen') }}" required placeholder="Contoh: Pemasaran, Keuangan">
          </div>

          @php $kriteria = \App\Models\Nilai::daftarKriteria(); @endphp
          <h5 class="h5-custom mt-5">Nilai Kriteria Pegawai</h5>
          <div class="table-responsive mb-4">
            <table class="table table-bordered align-middle table-kriteria">
              <thead class="bg-light">
                <tr>
                  <th class="col-kriteria">Kriteria</th>
                  <th class="col-transaksi">Transaksi</th>
                  <th class="col-score">Score (Otomatis)</th>
                </tr>
              </thead>
              <tbody>
                @foreach($kriteria as $k)
                  <tr>
                    <td>{{ $k }}</td>
                    <td>
                        <input type="number" name="transaksi[{{ $k }}]" class="form-control" step="0.01" min="0" 
                               value="{{ old('transaksi.' . $k) }}" placeholder="Isi nilai">
                    </td>
                    <td>
                        <input type="text" class="form-control" value="Akan dihitung otomatis" disabled>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>

          <button type="submit" class="btn btn-primary w-100 mt-3">Simpan Data Pegawai</button>
        </form>
      </div>
    </div>
  </div>
</div>
</body>
</html>