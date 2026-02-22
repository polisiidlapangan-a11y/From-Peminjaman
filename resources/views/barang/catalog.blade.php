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

  body {
    background: var(--bg-light);
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
  }

  .catalog-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 2rem 1rem;
  }

  /* ==================== PAGE HEADER ==================== */
  .page-header {
    margin-bottom: 3rem;
  }

  .page-title {
    font-size: 2.5rem;
    font-weight: 700;
    color: var(--text-dark);
    margin-bottom: 0.5rem;
    display: flex;
    align-items: center;
    gap: 1rem;
  }

  .page-subtitle {
    font-size: 1.125rem;
    color: var(--text-muted);
    line-height: 1.6;
  }

  /* ==================== SEARCH & FILTER ==================== */
  .search-filter-section {
    background: var(--bg-lighter);
    padding: 2rem;
    border-radius: 0.75rem;
    margin-bottom: 2rem;
    border: 1px solid var(--border);
    display: grid;
    gap: 1.5rem;
  }

  .search-bar {
    position: relative;
  }

  .search-bar input {
    width: 100%;
    padding: 0.75rem 1rem 0.75rem 2.5rem;
    border: 1px solid var(--border);
    border-radius: 0.5rem;
    font-size: 1rem;
    font-family: inherit;
  }

  .search-bar input:focus {
    outline: none;
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.1);
  }

  .search-icon {
    position: absolute;
    left: 0.75rem;
    top: 50%;
    transform: translateY(-50%);
    color: var(--text-muted);
  }

  .filter-tabs {
    display: flex;
    gap: 1rem;
    overflow-x: auto;
    padding-bottom: 0.5rem;
  }

  .filter-tab {
    padding: 0.75rem 1.5rem;
    border: 2px solid var(--border);
    background: var(--bg-lighter);
    border-radius: 9999px;
    cursor: pointer;
    transition: all 200ms ease;
    font-weight: 600;
    white-space: nowrap;
  }

  .filter-tab:hover,
  .filter-tab.active {
    background: var(--primary);
    color: white;
    border-color: var(--primary);
  }

  /* ==================== GRID LAYOUT ==================== */
  .barang-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 2rem;
    margin-bottom: 2rem;
  }

  /* ==================== BARANG CARD ==================== */
  .barang-card {
    background: var(--bg-lighter);
    border-radius: 0.75rem;
    border: 1px solid var(--border);
    overflow: hidden;
    transition: all 300ms ease;
    display: flex;
    flex-direction: column;
  }

  .barang-card:hover {
    border-color: var(--primary);
    box-shadow: var(--shadow-lg);
    transform: translateY(-4px);
  }

  .barang-card-image {
    width: 100%;
    height: 200px;
    background: linear-gradient(135deg, var(--primary), var(--primary-light));
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 3rem;
    color: white;
    font-weight: 700;
    overflow: hidden;
    position: relative;
  }

  .barang-card-image::after {
    content: '';
    position: absolute;
    inset: 0;
    background: url('data:image/svg+xml,<%3Fxml version="1.0" encoding="UTF-8"%3F%3E%3Csvg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"%3E%3Cdefs%3E%3ClinearGradient id="pattern" x1="0" y1="0" x2="100" y2="100"%3E%3Cstop offset="0%25" style="stop-color:%23ffffff;stop-opacity:0.1"/%3E%3Cstop offset="100%25" style="stop-color:%23ffffff;stop-opacity:0.05"/%3E%3C/linearGradient%3E%3C/defs%3E%3Crect width="100" height="100" fill="url(%23pattern)"%3E%3C/rect%3E%3C/svg%3E');
    opacity: 0.5;
  }

  .barang-card-content {
    padding: 1.5rem;
    flex-grow: 1;
    display: flex;
    flex-direction: column;
  }

  .barang-card-title {
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--text-dark);
    margin-bottom: 0.5rem;
    line-height: 1.4;
  }

  .barang-card-description {
    font-size: 0.875rem;
    color: var(--text-muted);
    margin-bottom: 1rem;
    line-height: 1.5;
    flex-grow: 1;
  }

  .barang-card-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 1rem;
    border-top: 1px solid var(--border);
  }

  .barang-stock {
    display: flex;
    align-items: center;
    gap: 0.5rem;
  }

  .stock-badge {
    padding: 0.375rem 0.75rem;
    border-radius: 0.375rem;
    font-size: 0.8rem;
    font-weight: 600;
    display: inline-block;
  }

  .stock-badge.available {
    background: #DCFCE7;
    color: #166534;
  }

  .stock-badge.limited {
    background: #FEF3C7;
    color: #92400E;
  }

  .stock-badge.unavailable {
    background: #FEE2E2;
    color: #991B1B;
  }

  .barang-card-cta {
    text-decoration: none;
    color: var(--primary);
    font-weight: 600;
    padding: 0.5rem 1rem;
    border: 2px solid var(--primary);
    border-radius: 0.375rem;
    transition: all 200ms ease;
    cursor: pointer;
    background: transparent;
    font-size: 0.875rem;
  }

  .barang-card-cta:hover {
    background: var(--primary);
    color: white;
  }

  /* ==================== STAT BANNER ==================== */
  .stat-banner {
    background: linear-gradient(135deg, var(--primary), var(--primary-light));
    color: white;
    padding: 2rem;
    border-radius: 0.75rem;
    margin-bottom: 2rem;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 2rem;
  }

  .stat-banner-item {
    text-align: center;
  }

  .stat-banner-value {
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
  }

  .stat-banner-label {
    font-size: 0.95rem;
    opacity: 0.9;
  }

  /* ==================== EMPTY STATE ==================== */
  .empty-state {
    text-align: center;
    padding: 4rem 2rem;
    background: var(--bg-lighter);
    border-radius: 0.75rem;
    border: 1px solid var(--border);
  }

  .empty-state-icon {
    font-size: 4rem;
    margin-bottom: 1rem;
  }

  .empty-state-title {
    font-size: 1.5rem;
    font-weight: 600;
    color: var(--text-dark);
    margin-bottom: 0.5rem;
  }

  .empty-state-message {
    color: var(--text-muted);
    margin-bottom: 1.5rem;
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

  /* ==================== PAGINATION ==================== */
  .pagination {
    display: flex;
    gap: 0.5rem;
    justify-content: center;
    padding: 2rem 0;
  }

  .pagination a,
  .pagination span {
    padding: 0.5rem 0.75rem;
    border: 1px solid var(--border);
    border-radius: 0.375rem;
    text-decoration: none;
    color: var(--text-dark);
    transition: all 200ms ease;
  }

  .pagination a:hover {
    background: var(--primary);
    color: white;
    border-color: var(--primary);
  }

  .pagination .active span {
    background: var(--primary);
    color: white;
    border-color: var(--primary);
  }

  /* ==================== RESPONSIVE ==================== */
  @media (max-width: 768px) {
    .page-title {
      font-size: 1.5rem;
    }

    .barang-grid {
      grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
      gap: 1rem;
    }

    .search-filter-section {
      padding: 1rem;
    }

    .filter-tabs {
      flex-wrap: wrap;
    }

    .stat-banner {
      grid-template-columns: 1fr;
      gap: 1rem;
    }
  }
</style>

<div class="catalog-container">
  <!-- ==================== PAGE HEADER ==================== -->
  <div class="page-header">
    <h1 class="page-title">
      <span>📦</span>
      Katalog Barang Tersedia
    </h1>
    <p class="page-subtitle">
      Jelajahi koleksi barang yang dapat Anda pinjam. Klik pada barang untuk melihat detail dan mengajukan peminjaman.
    </p>
  </div>

  <!-- ==================== STAT BANNER ==================== -->
  <div class="stat-banner">
    <div class="stat-banner-item">
      <div class="stat-banner-value">{{ $total_barang ?? 0 }}</div>
      <div class="stat-banner-label">Total Barang</div>
    </div>
    <div class="stat-banner-item">
      <div class="stat-banner-value">{{ $barang_tersedia ?? 0 }}</div>
      <div class="stat-banner-label">Barang Tersedia</div>
    </div>
    <div class="stat-banner-item">
      <div class="stat-banner-value">{{ $peminjaman_aktif ?? 0 }}</div>
      <div class="stat-banner-label">Peminjaman Aktif</div>
    </div>
  </div>

  <!-- ==================== SEARCH & FILTER ==================== -->
  <div class="search-filter-section">
    <div class="search-bar">
      <span class="search-icon">🔍</span>
      <input type="text" id="searchInput" placeholder="Cari barang..." onkeyup="filterBarang()">
    </div>

    <div class="filter-tabs">
      <button class="filter-tab active" data-filter="all" onclick="filterByStatus(this)">
        Semua
      </button>
      <button class="filter-tab" data-filter="available" onclick="filterByStatus(this)">
        ✓ Tersedia
      </button>
      <button class="filter-tab" data-filter="limited" onclick="filterByStatus(this)">
        ⚠️ Stok Terbatas
      </button>
      <button class="filter-tab" data-filter="unavailable" onclick="filterByStatus(this)">
        ✗ Tidak Tersedia
      </button>
    </div>
  </div>

  <!-- ==================== BARANG GRID ==================== -->
  <div class="barang-grid" id="barangGrid">
    @forelse($barang as $item)
      <div class="barang-card" data-status="{{ $item->stok > 0 ? ($item->stok > 3 ? 'available' : 'limited') : 'unavailable' }}">
        <div class="barang-card-image">
          {{ substr($item->nama_barang, 0, 1) }}
        </div>

        <div class="barang-card-content">
          <h3 class="barang-card-title">{{ $item->nama_barang }}</h3>
          <p class="barang-card-description">
            {{ Str::limit($item->deskripsi ?? 'Barang berkualitas untuk peminjaman', 80) }}
          </p>
        </div>

        <div class="barang-card-footer">
          <div class="barang-stock">
            @if ($item->stok > 0)
              @if ($item->stok > 3)
                <span class="stock-badge available">
                  {{ $item->stok }} unit
                </span>
              @else
                <span class="stock-badge limited">
                  {{ $item->stok }} unit
                </span>
              @endif
            @else
              <span class="stock-badge unavailable">
                Habis
              </span>
            @endif
          </div>

          @if ($item->stok > 0)
            <a href="{{ route('mahasiswa.peminjaman.create', ['barang_id' => $item->id]) }}" class="barang-card-cta">
              Pinjam →
            </a>
          @else
            <button class="barang-card-cta" disabled style="opacity: 0.5; cursor: not-allowed;">
              Tidak Tersedia
            </button>
          @endif
        </div>
      </div>
    @empty
      <div style="grid-column: 1 / -1;">
        <div class="empty-state">
          <div class="empty-state-icon">📭</div>
          <div class="empty-state-title">Katalog Kosong</div>
          <div class="empty-state-message">Belum ada barang yang tersedia untuk dipinjam</div>
        </div>
      </div>
    @endforelse
  </div>

  <!-- ==================== PAGINATION ==================== -->
  @if ($barang->hasPages())
    <div class="pagination">
      {{ $barang->links() }}
    </div>
  @endif
</div>

<script>
  function filterBarang() {
    const search = document.getElementById('searchInput').value.toLowerCase();
    const cards = document.querySelectorAll('.barang-card');
    
    cards.forEach(card => {
      const title = card.querySelector('.barang-card-title').textContent.toLowerCase();
      const description = card.querySelector('.barang-card-description').textContent.toLowerCase();
      
      if (title.includes(search) || description.includes(search)) {
        card.style.display = '';
      } else {
        card.style.display = 'none';
      }
    });
  }

  function filterByStatus(tab) {
    document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
    tab.classList.add('active');
    
    const status = tab.getAttribute('data-filter');
    const cards = document.querySelectorAll('.barang-card');
    
    cards.forEach(card => {
      if (status === 'all' || card.getAttribute('data-status') === status) {
        card.style.display = '';
      } else {
        card.style.display = 'none';
      }
    });
  }
</script>

@endsection
