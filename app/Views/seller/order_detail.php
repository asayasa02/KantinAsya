<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container-sm page-content">
    <a href="/seller/orders" class="btn btn-sm btn-secondary mb-4">← Kembali</a>

    <div class="card card-body mb-4">
        <div class="flex-between mb-4">
            <h2>Pesanan #<?= $order['id'] ?></h2>
            <span class="badge badge-<?= $order['status'] ?>" style="font-size:.85rem;padding:6px 16px;">
                <?= ucfirst($order['status']) ?>
            </span>
        </div>

        <div class="summary-row">
            <span class="text-gray">Pembeli</span>
            <span class="font-bold"><?= esc($order['buyer_name']) ?></span>
        </div>
        <div class="summary-row">
            <span class="text-gray">Email</span>
            <span><?= esc($order['buyer_email']) ?></span>
        </div>
        <div class="summary-row">
            <span class="text-gray">Tanggal</span>
            <span><?= date('d M Y, H:i', strtotime($order['created_at'])) ?></span>
        </div>
        <?php if (!empty($order['catatan'])): ?>
            <div class="summary-row">
                <span class="text-gray">Catatan</span>
                <span><?= esc($order['catatan']) ?></span>
            </div>
        <?php endif; ?>
    </div>

    <!-- ITEMS -->
    <div class="card card-body mb-4">
        <h3 style="margin-bottom:16px;">📋 Item</h3>
        <?php foreach ($details as $d): ?>
            <div class="cart-item">
                <div class="cart-item-img">
                    <?php if ($d['gambar']): ?>
                        <img src="<?= base_url('uploads/products/' . $d['gambar']) ?>">
                    <?php else: ?>
                        <span style="font-size:1.5rem;">🍽️</span>
                    <?php endif; ?>
                </div>
                <div class="cart-item-info">
                    <h4><?= esc($d['nama_produk']) ?></h4>
                    <span class="text-gray text-sm">
                        Rp <?= number_format($d['harga_satuan'], 0, ',', '.') ?> × <?= $d['jumlah'] ?>
                    </span>
                </div>
                <div class="cart-item-subtotal">Rp <?= number_format($d['subtotal'], 0, ',', '.') ?></div>
            </div>
        <?php endforeach; ?>
        <div class="summary-row total">
            <span>Total</span>
            <span>Rp <?= number_format($order['total_harga'], 0, ',', '.') ?></span>
        </div>
    </div>

    <!-- UPDATE STATUS -->
    <?php if ($order['status'] !== 'selesai' && $order['status'] !== 'dibatalkan'): ?>
        <div class="card card-body">
            <h3 style="margin-bottom:16px;">🔄 Update Status</h3>
            <form method="POST" action="/seller/orders/update-status/<?= $order['id'] ?>">
                <div class="form-group">
                    <select name="status" class="form-control" required>
                        <option value="">-- Pilih Status --</option>
                        <option value="pending" <?= $order['status'] === 'pending' ? 'selected' : '' ?>>⏳ Pending</option>
                        <option value="dibayar" <?= $order['status'] === 'dibayar' ? 'selected' : '' ?>>💰 Dibayar</option>
                        <option value="diproses" <?= $order['status'] === 'diproses' ? 'selected' : '' ?>>👨‍🍳 Diproses</option>
                        <option value="selesai" <?= $order['status'] === 'selesai' ? 'selected' : '' ?>>✅ Selesai</option>
                        <option value="dibatalkan" <?= $order['status'] === 'dibatalkan' ? 'selected' : '' ?>>❌ Dibatalkan</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary btn-block"
                        onclick="return confirm('Update status pesanan?')">
                    Update Status
                </button>
            </form>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>