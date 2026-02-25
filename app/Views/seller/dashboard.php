<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container page-content">
    <h2 style="margin-bottom:24px;">📊 Dashboard Penjual</h2>
    <p class="text-gray mb-6">Halo <?= esc(session()->get('user_name')) ?>! Ini ringkasan toko kamu 👇</p>

    <div class="stats-grid mb-6">
        <div class="stat-card">
            <div class="stat-icon" style="background:var(--green-100);">🍔</div>
            <div class="stat-value"><?= $totalProduk ?></div>
            <div class="stat-label">Total Produk</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:#dbeafe;">📦</div>
            <div class="stat-value"><?= $totalStok ?></div>
            <div class="stat-label">Total Stok</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:#fef3c7;">🧾</div>
            <div class="stat-value"><?= $totalPesanan ?></div>
            <div class="stat-label">Total Pesanan</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:#fee2e2;">⏳</div>
            <div class="stat-value"><?= $pesananPending ?></div>
            <div class="stat-label">Menunggu Proses</div>
        </div>
    </div>

    <div class="grid-2">
        <a href="/seller/products" class="card card-body" style="text-decoration:none;">
            <h3>🏪 Kelola Produk</h3>
            <p class="text-gray text-sm mt-2">Tambah, edit, atau hapus produk jualanmu</p>
        </a>
        <a href="/seller/orders" class="card card-body" style="text-decoration:none;">
            <h3>📋 Pesanan Masuk</h3>
            <p class="text-gray text-sm mt-2">Lihat dan proses pesanan dari siswa</p>
        </a>
    </div>
</div>
<?= $this->endSection() ?>