<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Dashboard SPK - Ranking Pegawai</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
    
    .dashboard-header {
      background: var(--primary-color);
      color: white;
      padding: 4rem 0;
      margin-bottom: 2.5rem;
      position: relative;
      overflow: hidden;
    }
    .dashboard-header::before {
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
    .header-content a.btn {
        background-color: var(--accent-color);
        border-color: var(--accent-color);
        color: #fff;
        font-weight: 500;
        border-radius: 8px;
        transition: all 0.3s ease;
    }
    .header-content a.btn:hover {
        background-color: #e64a4a;
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(255, 82, 82, 0.25);
    }

    .stats-card {
      background: white;
      border-radius: 12px;
      padding: 1.5rem;
      box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
      border: none;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .stats-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
    }
    .stats-card h5 {
        font-weight: 500;
        color: #6c757d;
    }
    .stats-card h3 {
        font-family: 'Playfair Display', serif;
        font-weight: 600;
    }
    .stats-icon {
      width: 50px;
      height: 50px;
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.5rem;
      background: rgba(63, 81, 181, 0.1);
      color: var(--primary-color);
    }
    
    .chart-container {
      background: white;
      border-radius: 12px;
      padding: 1.5rem;
      box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
      height: 300px;
      margin-bottom: 1.5rem;
    }
    .chart-container h5 {
        font-family: 'Playfair Display', serif;
        font-weight: 600;
        color: var(--text-dark);
    }

    .ranking-badge {
      width: 35px;
      height: 35px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: bold;
      color: white;
      transition: all 0.3s ease;
    }
    
    .rank-1 { background: linear-gradient(45deg, #FFD700, #FFA500); }
    .rank-2 { background: linear-gradient(45deg, #C0C0C0, #A9A9A9); }
    .rank-3 { background: linear-gradient(45deg, #CD7F32, #8C6B46); }
    .rank-other { background: #6c757d; }

    .card {
      border: none;
      box-shadow: 0 8px 30px rgba(0,0,0,0.1);
      border-radius: 12px;
    }
    .card-title {
        font-family: 'Playfair Display', serif;
        font-weight: 600;
        border-left: 4px solid var(--accent-color);
        padding-left: 1rem;
    }
    
    /* Animation and Styling for Ranking Table Rows */
    .ranking-table tbody tr {
      background-color: #fff;
      transition: transform 0.3s ease, box-shadow 0.3s ease, background-color 0.3s ease;
      border-left: 5px solid transparent;
    }

    .ranking-table tbody tr:hover {
      background-color: #f0f2f5;
      transform: scale(1.01);
      box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }
    .ranking-table tbody tr:first-child:hover {
        transform: scale(1.01) translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    .ranking-table tbody tr:nth-child(2):hover {
        transform: scale(1.01) translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    .ranking-table tbody tr:nth-child(3):hover {
        transform: scale(1.01) translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }

    .table-responsive {
        padding: 0 1rem;
    }
    .ranking-table td, .ranking-table th {
        padding: 1.2rem;
        border-top: 1px solid #e9ecef;
    }
    .ranking-table th {
        background-color: #f8f9fa;
        font-weight: 500;
        color: var(--text-dark);
    }
  </style>
</head>
<body>
  <div class="dashboard-header">
    <div class="header-content">
      <div class="d-flex justify-content-between align-items-center">
        <h1 class="mb-0">SPK Pegawai Terbaik</h1>
        <a href="{{ route('pegawai.index') }}" class="btn btn-light"><i class="fas fa-users me-2"></i>Data Pegawai</a>
      </div>
      <p class="lead">Ranking Pegawai Berdasarkan Metode Weighted Sum Model (WSM)</p>
    </div>
  </div>

  <div class="container">
    <div class="row">
      <div class="col-md-4">
        <div class="stats-card">
          <div class="stats-icon">
            <i class="fas fa-users"></i>
          </div>
          <h5>Total Pegawai</h5>
          <h3>{{ $pegawais->count() }}</h3>
        </div>
      </div>
      <div class="col-md-4">
        <div class="stats-card">
          <div class="stats-icon">
            <i class="fas fa-trophy"></i>
          </div>
          <h5>Peringkat Tertinggi</h5>
          <h3>{{ $pegawais->count() ? $pegawais->first()->nama : '-' }}</h3>
        </div>
      </div>
      <div class="col-md-4">
        <div class="stats-card">
          <div class="stats-icon">
            <i class="fas fa-chart-line"></i>
          </div>
          <h5>Rata-rata Skor</h5>
          <h3>{{ $pegawais->count() ? number_format($pegawais->avg(function($p) { return $p->totalScore(); }), 4) : '0.0000' }}</h3>
        </div>
      </div>
    </div>

    <div class="row mb-4">
      <div class="col-md-6">
        <div class="chart-container">
          <h5 class="mb-3">Grafik Skor Pegawai</h5>
          <canvas id="scoreChart"></canvas>
        </div>
      </div>
      <div class="col-md-6">
        <div class="chart-container">
          <h5 class="mb-3">Distribusi Departemen</h5>
          <canvas id="deptChart"></canvas>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-body">
        <h5 class="card-title mb-4">Daftar Ranking Pegawai</h5>
        
        @if($pegawais->count())
        <div class="table-responsive">
          <table class="table ranking-table align-middle">
            <thead class="table-light">
              <tr>
                <th style="width: 80px;">Rank</th>
                <th>Nama</th>
                <th>Departemen</th>
                <th class="text-end" style="width: 180px;">Total Skor (WSM)</th>
                <th class="text-end" style="width: 180px;">Total Score (%)</th>
              </tr>
            </thead>
            <tbody>
              @foreach($pegawais as $i => $p)
              <tr>
                <td>
                  <div class="d-flex align-items-center justify-content-center">
                    @if($i+1 == 1)
                      <div class="ranking-badge rank-1">{{ $i+1 }}</div>
                    @elseif($i+1 == 2)
                      <div class="ranking-badge rank-2">{{ $i+1 }}</div>
                    @elseif($i+1 == 3)
                      <div class="ranking-badge rank-3">{{ $i+1 }}</div>
                    @else
                      <div class="ranking-badge rank-other">{{ $i+1 }}</div>
                    @endif
                  </div>
                </td>
                <td>
                  <div class="d-flex align-items-center">
                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                      <i class="fas fa-user text-primary-color" style="color:var(--primary-color);"></i>
                    </div>
                    <div>
                      <p class="fw-bold mb-0">{{ $p->nama }}</p>
                    </div>
                  </div>
                </td>
                <td><span class="badge bg-light text-dark">{{ $p->departemen }}</span></td>
                <td class="text-end fw-bold">{{ number_format($p->totalScore(), 4) }}</td>
                <td class="text-end fw-bold">{{ number_format($p->totalScorePercent(), 2) }}%</td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
        @else
          <div class="text-center py-5">
            <i class="fas fa-users fa-4x text-muted mb-3"></i>
            <h4 class="text-muted">Belum ada data pegawai</h4>
            <p class="text-muted">Silakan tambahkan data pegawai terlebih dahulu</p>
            <a href="{{ route('pegawai.index') }}" class="btn btn-primary mt-2"><i class="fas fa-plus me-2"></i>Tambah Pegawai</a>
          </div>
        @endif
      </div>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const pegawaiData = [
        @foreach($pegawais as $p)
        { 
          nama: '{{ $p->nama }}', 
          departemen: '{{ $p->departemen }}', 
          score: {{ $p->totalScore() }} 
        },
        @endforeach
      ];

      const scoreCtx = document.getElementById('scoreChart').getContext('2d');
      const scoreChart = new Chart(scoreCtx, {
        type: 'bar',
        data: {
          labels: pegawaiData.map(p => p.nama),
          datasets: [{
            label: 'Total Skor WSM',
            data: pegawaiData.map(p => p.score),
            backgroundColor: 'rgba(63, 81, 181, 0.7)',
            borderColor: 'rgba(63, 81, 181, 1)',
            borderWidth: 1
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          scales: {
            y: {
              beginAtZero: true,
              title: {
                display: true,
                text: 'Skor'
              }
            },
            x: {
              ticks: {
                maxRotation: 45,
                minRotation: 45
              }
            }
          }
        }
      });

      const deptCounts = {};
      pegawaiData.forEach(p => {
        deptCounts[p.departemen] = (deptCounts[p.departemen] || 0) + 1;
      });

      const deptCtx = document.getElementById('deptChart').getContext('2d');
      const deptChart = new Chart(deptCtx, {
        type: 'pie',
        data: {
          labels: Object.keys(deptCounts),
          datasets: [{
            data: Object.values(deptCounts),
            backgroundColor: [
              'rgba(63, 81, 181, 0.7)',
              'rgba(255, 82, 82, 0.7)',
              'rgba(76, 201, 240, 0.7)',
              'rgba(58, 12, 163, 0.7)',
              'rgba(114, 9, 183, 0.7)'
            ],
            borderWidth: 1
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              position: 'bottom'
            }
          }
        }
      });
    });
  </script>
</body>
</html>