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
    --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
  }

  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
  }

  body {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    color: var(--text-dark);
    background-color: var(--bg-light);
  }

  /* ==================== NAVBAR ==================== */
  .navbar {
    background: var(--bg-lighter);
    border-bottom: 1px solid var(--border);
    padding: 1rem 2rem;
    position: sticky;
    top: 0;
    z-index: 1000;
    box-shadow: var(--shadow-md);
  }

  .navbar-container {
    max-width: 1200px;
    margin: 0 auto;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }

  .navbar-brand {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--primary);
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 0.5rem;
  }

  .navbar-brand:hover {
    color: var(--primary-dark);
  }

  .navbar-menu {
    display: flex;
    gap: 2rem;
    align-items: center;
  }

  .navbar-menu a {
    color: var(--text-dark);
    text-decoration: none;
    font-weight: 500;
    transition: color 200ms ease;
  }

  .navbar-menu a:hover {
    color: var(--primary);
  }

  .navbar-cta {
    display: flex;
    gap: 1rem;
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
    display: inline-block;
    text-align: center;
  }

  .btn-primary {
    background-color: var(--primary);
    color: white;
  }

  .btn-primary:hover {
    background-color: var(--primary-dark);
    transform: translateY(-2px);
    box-shadow: var(--shadow-lg);
  }

  .btn-secondary {
    background-color: var(--bg-light);
    color: var(--text-dark);
    border: 1px solid var(--border);
  }

  .btn-secondary:hover {
    background-color: white;
    border-color: var(--primary);
    color: var(--primary);
  }

  .btn-lg {
    padding: 1rem 2rem;
    font-size: 1.125rem;
  }

  /* ==================== HERO SECTION ==================== */
  .hero {
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
    color: white;
    padding: 5rem 2rem;
    text-align: center;
  }

  .hero-container {
    max-width: 800px;
    margin: 0 auto;
  }

  .hero-title {
    font-size: 3rem;
    font-weight: 700;
    margin-bottom: 1.5rem;
    line-height: 1.2;
  }

  .hero-subtitle {
    font-size: 1.25rem;
    margin-bottom: 2rem;
    opacity: 0.95;
    line-height: 1.6;
  }

  .hero-cta {
    display: flex;
    gap: 1rem;
    justify-content: center;
    flex-wrap: wrap;
  }

  .hero .btn {
    font-size: 1rem;
    padding: 0.875rem 2rem;
  }

  .hero .btn-secondary {
    background-color: rgba(255, 255, 255, 0.2);
    border-color: white;
    color: white;
  }

  .hero .btn-secondary:hover {
    background-color: rgba(255, 255, 255, 0.3);
  }

  /* ==================== STATS SECTION ==================== */
  .stats-section {
    background: var(--bg-lighter);
    padding: 3rem 2rem;
    margin-top: -1rem;
    position: relative;
    z-index: 10;
  }

  .stats-container {
    max-width: 1200px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 2rem;
  }

  .stat-card {
    text-align: center;
    padding: 2rem 1.5rem;
    border-radius: 0.75rem;
    background: var(--bg-light);
    border: 1px solid var(--border);
    transition: all 200ms ease;
  }

  .stat-card:hover {
    border-color: var(--primary);
    box-shadow: var(--shadow-lg);
  }

  .stat-number {
    font-size: 2.5rem;
    font-weight: 700;
    color: var(--primary);
    margin-bottom: 0.5rem;
  }

  .stat-label {
    font-size: 0.875rem;
    color: var(--text-muted);
    text-transform: uppercase;
    font-weight: 600;
    letter-spacing: 0.05em;
  }

  /* ==================== FEATURES SECTION ==================== */
  .features-section {
    padding: 4rem 2rem;
    max-width: 1200px;
    margin: 0 auto;
  }

  .section-title {
    font-size: 2rem;
    font-weight: 700;
    text-align: center;
    margin-bottom: 1rem;
    color: var(--text-dark);
  }

  .section-subtitle {
    font-size: 1.125rem;
    text-align: center;
    color: var(--text-muted);
    margin-bottom: 3rem;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
  }

  .features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 2rem;
  }

  .feature-card {
    background: var(--bg-lighter);
    padding: 2rem;
    border-radius: 0.75rem;
    border: 1px solid var(--border);
    transition: all 200ms ease;
  }

  .feature-card:hover {
    border-color: var(--primary);
    box-shadow: var(--shadow-lg);
    transform: translateY(-4px);
  }

  .feature-icon {
    width: 3.5rem;
    height: 3.5rem;
    background: linear-gradient(135deg, var(--primary), var(--primary-light));
    border-radius: 0.5rem;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.75rem;
    margin-bottom: 1.5rem;
    color: white;
  }

  .feature-title {
    font-size: 1.25rem;
    font-weight: 600;
    margin-bottom: 0.75rem;
    color: var(--text-dark);
  }

  .feature-description {
    font-size: 0.95rem;
    color: var(--text-muted);
    line-height: 1.6;
  }

  /* ==================== ROLES SECTION ==================== */
  .roles-section {
    padding: 4rem 2rem;
    background: var(--bg-light);
  }

  .roles-container {
    max-width: 1200px;
    margin: 0 auto;
  }

  .roles-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
    margin-top: 2rem;
  }

  .role-card {
    background: var(--bg-lighter);
    padding: 2.5rem;
    border-radius: 0.75rem;
    border: 2px solid var(--border);
    text-align: center;
    transition: all 200ms ease;
  }

  .role-card:hover {
    border-color: var(--primary);
    box-shadow: var(--shadow-lg);
  }

  .role-icon {
    font-size: 3rem;
    margin-bottom: 1rem;
  }

  .role-title {
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 1rem;
    color: var(--text-dark);
  }

  .role-description {
    color: var(--text-muted);
    line-height: 1.6;
    margin-bottom: 1.5rem;
  }

  .role-features {
    text-align: left;
    margin-bottom: 1.5rem;
  }

  .role-features ul {
    list-style: none;
    font-size: 0.95rem;
    color: var(--text-muted);
  }

  .role-features li {
    padding: 0.5rem 0;
    display: flex;
    align-items: center;
    gap: 0.75rem;
  }

  .role-features li:before {
    content: "✓";
    color: var(--success);
    font-weight: 700;
  }

  .role-card .btn {
    width: 100%;
  }

  /* ==================== CTA SECTION ==================== */
  .cta-section {
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
    color: white;
    padding: 4rem 2rem;
    text-align: center;
  }

  .cta-container {
    max-width: 700px;
    margin: 0 auto;
  }

  .cta-title {
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 1rem;
  }

  .cta-subtitle {
    font-size: 1.125rem;
    opacity: 0.95;
    margin-bottom: 2rem;
  }

  .cta-buttons {
    display: flex;
    gap: 1rem;
    justify-content: center;
    flex-wrap: wrap;
  }

  /* ==================== FOOTER ==================== */
  .footer {
    background: var(--text-dark);
    color: white;
    padding: 3rem 2rem 1rem;
  }

  .footer-container {
    max-width: 1200px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 2rem;
    margin-bottom: 2rem;
  }

  .footer-column h4 {
    font-size: 1rem;
    margin-bottom: 1rem;
    font-weight: 600;
  }

  .footer-column ul {
    list-style: none;
  }

  .footer-column ul li {
    margin-bottom: 0.75rem;
  }

  .footer-column a {
    color: rgba(255, 255, 255, 0.7);
    text-decoration: none;
    transition: color 200ms ease;
  }

  .footer-column a:hover {
    color: white;
  }

  .footer-bottom {
    border-top: 1px solid rgba(255, 255, 255, 0.2);
    padding-top: 2rem;
    text-align: center;
    font-size: 0.875rem;
    color: rgba(255, 255, 255, 0.7);
  }

  /* ==================== RESPONSIVE ==================== */
  @media (max-width: 768px) {
    .hero-title {
      font-size: 2rem;
    }

    .hero-subtitle {
      font-size: 1rem;
    }

    .navbar-menu {
      display: none;
    }

    .stats-container {
      gap: 1.5rem;
    }

    .stat-card {
      padding: 1.5rem;
    }

    .stat-number {
      font-size: 2rem;
    }

    .section-title {
      font-size: 1.5rem;
    }

    .features-grid,
    .roles-grid {
      grid-template-columns: 1fr;
    }

    .cta-buttons {
      flex-direction: column;
    }

    .cta-buttons .btn {
      width: 100%;
    }
  }
</style>

<!-- ==================== NAVBAR ==================== -->
<nav class="navbar">
  <div class="navbar-container">
    <a href="{{ route('home') }}" class="navbar-brand">
      <span style="font-size: 1.75rem;">📦</span>
      <span>SIMPEL</span>
    </a>
    <div class="navbar-menu">
      <a href="#features">Fitur</a>
      <a href="#roles">Peran</a>
      <a href="#faq">FAQ</a>
    </div>
    <div class="navbar-cta">
      @if (auth()->check())
        <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : (auth()->user()->isStaff() ? route('staff.dashboard') : route('mahasiswa.dashboard')) }}" class="btn btn-primary">
          Dashboard
        </a>
        <form action="{{ route('auth.logout') }}" method="POST" style="display: inline;">
          @csrf
          <button type="submit" class="btn btn-secondary">Logout</button>
        </form>
      @else
        <a href="{{ route('auth.login') }}" class="btn btn-secondary">Login</a>
        <a href="{{ route('auth.register') }}" class="btn btn-primary">Daftar</a>
      @endif
    </div>
  </div>
</nav>

<!-- ==================== HERO SECTION ==================== -->
<section class="hero">
  <div class="hero-container">
    <h1 class="hero-title">Sistem Peminjaman Barang Mahasiswa</h1>
    <p class="hero-subtitle">
      Platform manajemen peminjaman barang yang efisien dan terintegrasi untuk mahasiswa, staff, dan admin universitas
    </p>
    <div class="hero-cta">
      @if (!auth()->check())
        <a href="{{ route('auth.register') }}" class="btn btn-primary btn-lg">Mulai Sekarang</a>
        <a href="{{ route('auth.login') }}" class="btn btn-secondary btn-lg">Sudah Punya Akun?</a>
      @endif
    </div>
  </div>
</section>

<!-- ==================== STATS SECTION ==================== -->
<section class="stats-section">
  <div class="stats-container">
    <div class="stat-card">
      <div class="stat-number">{{ $total_barang ?? 0 }}</div>
      <div class="stat-label">Barang Tersedia</div>
    </div>
    <div class="stat-card">
      <div class="stat-number">{{ $total_peminjaman ?? 0 }}</div>
      <div class="stat-label">Total Peminjaman</div>
    </div>
    <div class="stat-card">
      <div class="stat-number">{{ $total_pending ?? 0 }}</div>
      <div class="stat-label">Menunggu Verifikasi</div>
    </div>
    <div class="stat-card">
      <div class="stat-number">{{ $sukses_rate ?? '95%' }}</div>
      <div class="stat-label">Tingkat Sukses</div>
    </div>
  </div>
</section>

<!-- ==================== FEATURES SECTION ==================== -->
<section class="features-section" id="features">
  <h2 class="section-title">Fitur Unggulan</h2>
  <p class="section-subtitle">Kelola peminjaman barang dengan mudah dan efisien</p>

  <div class="features-grid">
    <div class="feature-card">
      <div class="feature-icon">📋</div>
      <h3 class="feature-title">Form Pengajuan Mudah</h3>
      <p class="feature-description">
        Ajukan peminjaman barang dengan form yang user-friendly dan validasi data lengkap
      </p>
    </div>

    <div class="feature-card">
      <div class="feature-icon">⚡</div>
      <h3 class="feature-title">Approval Cepat</h3>
      <p class="feature-description">
        Proses persetujuan yang cepat dengan dashboard staff yang intuitif dan notifikasi real-time
      </p>
    </div>

    <div class="feature-card">
      <div class="feature-icon">📧</div>
      <h3 class="feature-title">Notifikasi Email</h3>
      <p class="feature-description">
        Dapatkan notifikasi otomatis untuk status peminjaman, approval, atau rejection
      </p>
    </div>

    <div class="feature-card">
      <div class="feature-icon">🔍</div>
      <h3 class="feature-title">Tracking Status</h3>
      <p class="feature-description">
        Lihat riwayat lengkap peminjaman dengan timeline status yang detail dan akurat
      </p>
    </div>

    <div class="feature-card">
      <div class="feature-icon">🖨️</div>
      <h3 class="feature-title">Cetak Bukti</h3>
      <p class="feature-description">
        Cetak bukti peminjaman sebagai dokumen resmi untuk keperluan administrative
      </p>
    </div>

    <div class="feature-card">
      <div class="feature-icon">📊</div>
      <h3 class="feature-title">Analytics Dashboard</h3>
      <p class="feature-description">
        Dashboard admin dengan statistik lengkap dan insights untuk better decision making
      </p>
    </div>
  </div>
</section>

<!-- ==================== ROLES SECTION ==================== -->
<section class="roles-section" id="roles">
  <div class="roles-container">
    <h2 class="section-title">Akses Sesuai Peran Anda</h2>
    <p class="section-subtitle">Sistem dirancang untuk 3 peran dengan akses dan fitur yang berbeda</p>

    <div class="roles-grid">
      <!-- Mahasiswa -->
      <div class="role-card">
        <div class="role-icon">🎓</div>
        <h3 class="role-title">Mahasiswa</h3>
        <p class="role-description">Kelola peminjaman barang Anda dengan mudah</p>
        <div class="role-features">
          <ul>
            <li>Ajukan peminjaman baru</li>
            <li>Lihat riwayat peminjaman</li>
            <li>Terima notifikasi status</li>
            <li>Cetak bukti peminjaman</li>
          </ul>
        </div>
        @if (!auth()->check())
          <a href="{{ route('auth.register') }}" class="btn btn-primary">Daftar Sebagai Mahasiswa</a>
        @endif
      </div>

      <!-- Staff -->
      <div class="role-card">
        <div class="role-icon">👨‍💼</div>
        <h3 class="role-title">Staff</h3>
        <p class="role-description">Verifikasi dan kelola peminjaman barang</p>
        <div class="role-features">
          <ul>
            <li>Lihat pengajuan peminjaman</li>
            <li>Approve atau reject dengan catatan</li>
            <li>Catat pengembalian barang</li>
            <li>Monitor status peminjaman</li>
          </ul>
        </div>
        @if (auth()->check() && auth()->user()->isAdmin())
          <a href="{{ route('staff.dashboard') }}" class="btn btn-primary">Lihat Dashboard Staff</a>
        @elseif (!auth()->check())
          <a href="{{ route('auth.login') }}" class="btn btn-primary">Login Sebagai Staff</a>
        @endif
      </div>

      <!-- Admin -->
      <div class="role-card">
        <div class="role-icon">⚙️</div>
        <h3 class="role-title">Admin</h3>
        <p class="role-description">Kelola sistem dan barang secara keseluruhan</p>
        <div class="role-features">
          <ul>
            <li>Manage database barang</li>
            <li>Kelola user & roles</li>
            <li>Lihat analytics & reports</li>
            <li>Konfigurasi sistem</li>
          </ul>
        </div>
        @if (auth()->check() && auth()->user()->isAdmin())
          <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">Dashboard Admin</a>
        @elseif (!auth()->check())
          <a href="{{ route('auth.login') }}" class="btn btn-primary">Login Sebagai Admin</a>
        @endif
      </div>
    </div>
  </div>
</section>

<!-- ==================== CTA SECTION ==================== -->
<section class="cta-section">
  <div class="cta-container">
    <h2 class="cta-title">Siap Memulai?</h2>
    <p class="cta-subtitle">Bergabunglah dengan sistem manajemen peminjaman barang yang modern dan efisien</p>
    <div class="cta-buttons">
      @if (!auth()->check())
        <a href="{{ route('auth.register') }}" class="btn btn-primary btn-lg">Daftar Gratis</a>
        <a href="{{ route('auth.login') }}" class="btn btn-secondary btn-lg">Login</a>
      @else
        <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : (auth()->user()->isStaff() ? route('staff.dashboard') : route('mahasiswa.dashboard')) }}" class="btn btn-primary btn-lg">Ke Dashboard</a>
      @endif
    </div>
  </div>
</section>

<!-- ==================== FOOTER ==================== -->
<footer class="footer">
  <div class="footer-container">
    <div class="footer-column">
      <h4>Tentang</h4>
      <ul>
        <li><a href="#">Tentang Kami</a></li>
        <li><a href="#">Fitur</a></li>
        <li><a href="#">Harga</a></li>
      </ul>
    </div>
    <div class="footer-column">
      <h4>Dukungan</h4>
      <ul>
        <li><a href="#">Dokumentasi</a></li>
        <li><a href="#">Help Center</a></li>
        <li><a href="#">Contact</a></li>
      </ul>
    </div>
    <div class="footer-column">
      <h4>Legal</h4>
      <ul>
        <li><a href="#">Privacy Policy</a></li>
        <li><a href="#">Terms of Service</a></li>
        <li><a href="#">Cookie Policy</a></li>
      </ul>
    </div>
  </div>
  <div class="footer-bottom">
    <p>&copy; 2026 Sistem Peminjaman Barang Mahasiswa. Semua hak cipta dilindungi.</p>
  </div>
</footer>

@endsection
