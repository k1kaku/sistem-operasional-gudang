<!-- Laporan Tabs Navigation -->
<div class="laporan-tabs">
    <a href="{{ route('laporan.masuk') }}" class="laporan-tab-item {{ request()->routeIs('laporan.masuk') || request()->routeIs('laporan.index') ? 'active' : '' }}">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 16px; height: 16px;"><path d="M12 5v14M19 12l-7 7-7-7"/></svg>
        <span>Barang Masuk</span>
    </a>
    <a href="{{ route('laporan.keluar') }}" class="laporan-tab-item {{ request()->routeIs('laporan.keluar') ? 'active' : '' }}">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 16px; height: 16px;"><path d="M12 19V5M5 12l7-7 7 7"/></svg>
        <span>Barang Keluar</span>
    </a>
    <a href="{{ route('laporan.stok') }}" class="laporan-tab-item {{ request()->routeIs('laporan.stok') ? 'active' : '' }}">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 16px; height: 16px;"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path></svg>
        <span>Stok Barang Tersimpan</span>
    </a>
    <a href="{{ route('laporan.keuangan') }}" class="laporan-tab-item {{ request()->routeIs('laporan.keuangan') ? 'active' : '' }}">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 16px; height: 16px;"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect><line x1="1" y1="10" x2="23" y2="10"></line></svg>
        <span>Tagihan Operasional</span>
    </a>
</div>
