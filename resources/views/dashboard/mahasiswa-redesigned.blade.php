@extends('layouts.app')

@section('content')
<style>
  :root {
    --primary: #0F766E;
    --primary-light: #14B8A6;
    --primary-dark: #0D5C52;
    --secondary: #06B6D4;
    --accent: #F59E0B;
    --success: #10B981;
    --danger: #EF4444;
    --info: #3B82F6;
    --bg-light: #F8FAFC;
    --bg-lighter: #FFFFFF;
    --text-dark: #1E293B;
    --text-muted: #64748B;
    --border: #E2E8F0;
    --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
    --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
  }

  .dashboard-container {
    display: grid;
    grid-template-columns: 280px 1fr;
    gap: 0;
    min-height: 100vh;
    background: var(--bg-light);
  }

  /* ==================== SIDEBAR ==================== */
  .sidebar {
    background: var(--bg-lighter);
    border-right: 1px solid var(--border);
    padding: 2rem 0;
    position: fixed;
    left: 0;
    top: 0;
    height: 100vh;
    width: 280px;
    overflow-y: auto;
    box-shadow: var(--shadow-sm);
  }

  .sidebar-logo {
    padding: 1.5rem;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 2rem;
    font-weight: 700;
    color: var(--primary);
    font-size: 1.25rem;
  }

  .sidebar-menu {
    list-style: none;
  }

  .sidebar-menu li {
    margin-bottom: 0.5rem;
  }

  .sidebar-menu a {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.875rem 1.5rem;
    color: var(--text-dark);
    text-decoration: none;
    transition: all 200ms ease;
    font-weight: 500;
  }

  .sidebar-menu a:hover,
  .sidebar-menu a.active {
    background: var(--primary-light);
    color: white;
    border-left: 3px solid var(--primary);
  }

  .sidebar-divider {
    height: 1px;
    background: var(--border);
    margin: 1.5rem 0;
  }

  .sidebar-footer {
    padding: 1.5rem;
    border-top: 1px solid var(--border);
    margin-top: auto;
  }

  /* ==================== MAIN CONTENT ==================== */
  .main-content {
    margin-left: 280px;
    padding: 2rem;
  }

  .page-header {
    margin-bottom: 2rem;
  }

  .page-title {
    font-size: 2rem;
    font-weight: 700;
    color: var(--text-dark);
    margin-bottom: 0.5rem;
    display: flex;
    align-items: center;
    gap: 0.75rem;
  }

  .page-subtitle {
    color: var(--text-muted);
    font-size: 0.95rem;
  }

  /* ==================== BUTTONS ==================== */
  .btn {
    padding: 0.75rem 1.5rem;
    border-radius: 0.375rem;
    font-weight: 600;
    font-size: 1rem;
    border: none;
    cursor: pointer;
    transition: all 200ms ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
  }

  .btn-primary {
    background: var(--primary);
    color: white;
  }

  .btn-primary:hover {
    background: var(--primary-dark);
    transform: translateY(-2px);
    box-shadow: var(--shadow-lg);
  }

  .btn-secondary {
    background: var(--bg-light);
    color: var(--text-dark);
    border: 1px solid var(--border);
  }

  .btn-secondary:hover {
    background: white;
    border-color: var(--primary);
  }

  .btn-sm {
    padding: 0.5rem 1rem;
    font-size: 0.875rem;
  }

  /* ==================== STATS GRID ==================== */
  .stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
  }

  .stat-card {
    background: var(--bg-lighter);
    border: 1px solid var(--border);
    border-radius: 0.75rem;
    padding: 1.5rem;
    transition: all 200ms ease;
  }

  .stat-card:hover {
    border-color: var(--primary);
    box-shadow: var(--shadow-lg);
    transform: translateY(-2px);
  }

  .stat-icon {
    width: 3rem;
    height: 3rem;
    border-radius: 0.5rem;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    margin-bottom: 0.75rem;
  }

  .stat-icon.primary {
    background: linear-gradient(135deg, var(--primary), var(--primary-light));
    color: white;
  }

  .stat-icon.warning {
    background: linear-gradient(135deg, var(--accent), #FBBF24);
    color: white;
  }

  .stat-icon.success {
    background: linear-gradient(135deg, var(--success), #34D399);
    color: white;
  }

  .stat-icon.danger {
    background: linear-gradient(135deg, var(--danger), #F87171);
    color: white;
  }

  .stat-value {
    font-size: 1.75rem;
    font-weight: 700;
    color: var(--text-dark);
    margin-bottom: 0.25rem;
  }

  .stat-label {
    font-size: 0.875rem;
    color: var(--text-muted);
    font-weight: 600;
  }

  /* ==================== CARDS ==================== */
  .card {
    background: var(--bg-lighter);
    border: 1px solid var(--border);
    border-radius: 0.75rem;
    overflow: hidden;
    box-shadow: var(--shadow-sm);
  }

  .card-header {
    background: linear-gradient(135deg, var(--primary), var(--primary-light));
    color: white;
    padding: 1.5rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }

  .card-header h3 {
    margin: 0;
    font-size: 1.25rem;
  }

  .card-body {
    padding: 1.5rem;
  }

  .card-footer {
    padding: 1.5rem;
    border-top: 1px solid var(--border);
    background: var(--bg-light);
  }

  /* ==================== FILTER SECTION ==================== */
  .filter-section {
    background: var(--bg-lighter);
    padding: 1.5rem;
    border: 1px solid var(--border);
    border-radius: 0.75rem;
    margin-bottom: 2rem;
  }

  .filter-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 1rem;
    align-items: end;
  }

  .form-group {
    display: flex;
    flex-direction: column;
  }

  .form-label {
    font-weight: 600;
    font-size: 0.875rem;
    color: var(--text-dark);
    margin-bottom: 0.5rem;
  }

  .form-control {
    padding: 0.75rem;
    border: 1px solid var(--border);
    border-radius: 0.375rem;
    font-size: 0.95rem;
    font-family: inherit;
  }

  .form-control:focus {
    outline: none;
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.1);
  }

  /* ==================== TABLE ==================== */
  .table-responsive {
    overflow-x: auto;
    margin-bottom: 0;
  }

  table {
    width: 100%;
    border-collapse: collapse;
  }

  thead {
    background: var(--bg-light);
    border-bottom: 2px solid var(--border);
  }

  th {
    padding: 1rem;
    text-align: left;
    font-weight: 600;
    font-size: 0.875rem;
    color: var(--text-dark);
    text-transform: uppercase;
    letter-spacing: 0.05em;
  }

  td {
    padding: 1rem;
    border-bottom: 1px solid var(--border);
    color: var(--text-dark);
  }

  tbody tr:hover {
    background: var(--bg-light);
  }

  /* ==================== BADGES ==================== */
  .badge {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.375rem 0.75rem;
    border-radius: 9999px;
    font-size: 0.8rem;
    font-weight: 600;
  }

  .badge-pending {
    background: #FEF3C7;
    color: #92400E;
  }

  .badge-approved {
    background: #DCFCE7;
    color: #166534;
  }

  .badge-rejected {
    background: #FEE2E2;
    color: #991B1B;
  }

  .badge-returned {
    background: #E0E7FF;
    color: #3730A3;
  }

  /* ==================== EMPTY STATE ==================== */
  .empty-state {
    text-align: center;
    padding: 3rem 1.5rem;
    color: var(--text-muted);
  }

  .empty-state-icon {
    font-size: 3rem;
    margin-bottom: 1rem;
    opacity: 0.5;
  }

  .empty-state-title {
    font-size: 1.25rem;
    font-weight: 600;
    color: var(--text-dark);
    margin-bottom: 0.5rem;
  }

  .empty-state-message {
    margin-bottom: 1.5rem;
  }

  /* ==================== RESPONSIVE ==================== */
  @media (max-width: 768px) {
    .dashboard-container {
      grid-template-columns: 1fr;
    }

    .sidebar {
      position: fixed;
      left: -280px;
      transition: left 300ms ease;
    }

    .sidebar.active {
      left: 0;
    }

    .main-content {
      margin-left: 0;
      padding: 1rem;
    }

    .page-title {
      font-size: 1.5rem;
    }

    .stats-grid {
      grid-template-columns: repeat(2, 1fr);
    }

    .filter-grid {
      grid-template-columns: 1fr;
    }

    .table-responsive {
      font-size: 0.875rem;
    }

    th, td {
      padding: 0.75rem;
    }
  }
</style>

<div class="dashboard-container">
  <!-- ==================== SIDEBAR ==================== -->
  <aside class="sidebar">
    <div class="sidebar-logo">
      <span>📦</span>
      <span>SIMPEL</span>
    </div>

    <ul class="sidebar-menu">
      <li>
        <a href="{{ route('mahasiswa.dashboard') }}" class="active">
          <span>🏠</span>
          <span>Dashboard</span>
        </a>
      </li>
      <li>
        <a href="{{ route('mahasiswa.peminjaman.create') }}">
          <span>➕</span>
          <span>Ajukan Peminjaman</span>
        </a>
      </li>
      <li>
        <a href="{{ route('mahasiswa.peminjaman.index') }}">
          <span>📋</span>
          <span>Riwayat Peminjaman</span>
        </a>
      </li>
    </ul>

    <div class="sidebar-divider"></div>

    <div class="sidebar-footer">
      <div style="margin-bottom: 1rem;">
        <p style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase; margin-bottom: 0.5rem;">Akun</p>
        <p style="font-weight: 600; color: var(--text-dark); margin: 0;">{{ auth()->user()->name }}</p>
        <p style="font-size: 0.875rem; color: var(--text-muted); margin: 0;">{{ auth()->user()->email }}</p>
      </div>
      <form action="{{ route('auth.logout') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-secondary" style="width: 100%; justify-content: center;">
          🚪 Logout
        </button>
      </form>
    </div>
  </aside>

  <!-- ==================== MAIN CONTENT ==================== -->
  <main class="main-content">
    <!-- Page Header -->
    <div class="page-header">
      <h1 class="page-title">
        <span>👋</span>
        Selamat Datang, {{ auth()->user()->name }}!
      </h1>
      <p class="page-subtitle">Kelola peminjaman barang Anda dengan mudah dan efisien</p>
    </div>

    <!-- Messages -->
    @if(session('success'))
      <div style="background: #DCFCE7; border: 1px solid #86EFAC; color: #166534; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem;">
        ✓ {{ session('success') }}
      </div>
    @endif

    <!-- Stats Grid -->
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-icon primary">📦</div>
        <div class="stat-value">{{ $total_peminjaman }}</div>
        <div class="stat-label">Total Peminjaman</div>
      </div>

      <div class="stat-card">
        <div class="stat-icon warning">⏳</div>
        <div class="stat-value">{{ $peminjaman_pending }}</div>
        <div class="stat-label">Menunggu Verifikasi</div>
      </div>

      <div class="stat-card">
        <div class="stat-icon success">✓</div>
        <div class="stat-value">{{ $peminjaman_approved }}</div>
        <div class="stat-label">Disetujui</div>
      </div>

      <div class="stat-card">
        <div class="stat-icon danger">✗</div>
        <div class="stat-value">{{ $peminjaman_rejected }}</div>
        <div class="stat-label">Ditolak</div>
      </div>
    </div>

    <!-- Quick Action -->
    <div style="margin-bottom: 2rem;">
      <a href="{{ route('mahasiswa.peminjaman.create') }}" class="btn btn-primary" style="padding: 1rem 2rem;">
        <span>➕</span>
        <span>Ajukan Peminjaman Baru</span>
      </a>
    </div>

    <!-- Riwayat Peminjaman Section -->
    <div class="card">
      <div class="card-header">
        <h3>📋 Riwayat Peminjaman Saya</h3>
      </div>

      @if($peminjaman->isEmpty())
        <div class="card-body">
          <div class="empty-state">
            <div class="empty-state-icon">📭</div>
            <div class="empty-state-title">Belum Ada Peminjaman</div>
            <div class="empty-state-message">Anda belum melakukan peminjaman barang apapun.</div>
            <a href="{{ route('mahasiswa.peminjaman.create') }}" class="btn btn-primary">Ajukan Sekarang</a>
          </div>
        </div>
      @else
        <div class="table-responsive">
          <table>
            <thead>
              <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 25%;">Nama Barang</th>
                <th style="width: 10%;">Qty</th>
                <th style="width: 15%;">Tanggal Pinjam</th>
                <th style="width: 15%;">Estimasi Kembali</th>
                <th style="width: 12%;">Status</th>
                <th style="width: 18%;">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @foreach($peminjaman as $item)
                <tr>
                  <td>{{ $loop->iteration }}</td>
                  <td>
                    <strong>{{ $item->barang->nama_barang }}</strong>
                  </td>
                  <td>
                    <span style="background: var(--info); color: white; padding: 0.25rem 0.75rem; border-radius: 0.25rem; font-weight: 600;">
                      {{ $item->jumlah }}
                    </span>
                  </td>
                  <td>{{ $item->tanggal_pinjam?->format('d M Y') ?? '-' }}</td>
                  <td>{{ $item->tanggal_kembali_estimasi?->format('d M Y') ?? '-' }}</td>
                  <td>
                    @switch($item->status)
                      @case('pending')
                        <span class="badge badge-pending">⏳ Menunggu</span>
                        @break
                      @case('approved')
                        <span class="badge badge-approved">✓ Disetujui</span>
                        @break
                      @case('rejected')
                        <span class="badge badge-rejected">✗ Ditolak</span>
                        @break
                      @case('returned')
                        <span class="badge badge-returned">↩️ Dikembalikan</span>
                        @break
                    @endswitch
                  </td>
                  <td>
                    <div style="display: flex; gap: 0.5rem;">
                      <a href="{{ route('mahasiswa.peminjaman.show', $item->id) }}" class="btn btn-sm btn-primary">
                        👁️ Detail
                      </a>
                      @if($item->status === 'approved' || $item->status === 'pending')
                        <a href="{{ route('mahasiswa.peminjaman.print', $item->id) }}" class="btn btn-sm btn-secondary" target="_blank">
                          🖨️ Cetak
                        </a>
                      @endif
                    </div>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @endif
    </div>
  </main>
</div>

@endsection
