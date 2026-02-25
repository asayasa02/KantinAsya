<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container-sm page-content">
    <a href="/orders" class="btn btn-sm btn-secondary mb-4">← Kembali</a>

    <div class="card card-body mb-4">
        <div class="flex-between mb-4">
            <h2>Pesanan #<?= $order['id'] ?></h2>
            <span class="badge badge-<?= $order['status'] ?>" style="font-size:.85rem;padding:6px 16px;">
                <?= ucfirst($order['status']) ?>
            </span>
        </div>

        <!-- STATUS FLOW -->
        <div class="status-flow mb-4">
            <?php
                $statuses = ['pending', 'dibayar', 'diproses', 'selesai'];
                $currentIndex = array_search($order['status'], $statuses);
                foreach ($statuses as $i => $s):
                    $class = '';
                    if ($i < $currentIndex) $class = 'passed';
                    elseif ($i == $currentIndex) $class = 'active';
            ?>
                <?php if ($i > 0): ?><span class="status-arrow">▶</span><?php endif; ?>
                <span class="status-step <?= $class ?>"><?= ucfirst($s) ?></span>
            <?php endforeach; ?>
        </div>

        <div class="summary-row">
            <span class="text-gray">Tanggal Pesan</span>
            <span><?= date('d M Y, H:i', strtotime($order['created_at'])) ?></span>
        </div>
        <div class="summary-row">
            <span class="text-gray">Pemesan</span>
            <span><?= esc($order['buyer_name']) ?></span>
        </div>
        <?php if (!empty($order['catatan'])): ?>
            <div class="summary-row">
                <span class="text-gray">Catatan</span>
                <span><?= esc($order['catatan']) ?></span>
            </div>
        <?php endif; ?>
    </div>

    <div class="card card-body mb-4">
        <h3 style="margin-bottom:16px;">📋 Detail Item</h3>
        <?php foreach ($details as $detail): ?>
            <div class="cart-item" style="border-bottom:1px solid var(--gray-100);">
                <div class="cart-item-img">
                    <?php if ($detail['gambar']): ?>
                        <img src="<?= base_url('uploads/products/' . $detail['gambar']) ?>">
                    <?php else: ?>
                        <span style="font-size:1.5rem;">🍽️</span>
                    <?php endif; ?>
                </div>
                <div class="cart-item-info">
                    <h4><?= esc($detail['nama_produk']) ?></h4>
                    <span class="text-gray text-sm">
                        Rp <?= number_format($detail['harga_satuan'], 0, ',', '.') ?> × <?= $detail['jumlah'] ?>
                    </span>
                </div>
                <div class="cart-item-subtotal">
                    Rp <?= number_format($detail['subtotal'], 0, ',', '.') ?>
                </div>
            </div>
        <?php endforeach; ?>

        <div class="summary-row total" style="margin-top:16px;">
            <span>Total</span>
            <span>Rp <?= number_format($order['total_harga'], 0, ',', '.') ?></span>
        </div>
    </div>
</div>
<?= $this->endSection() ?>