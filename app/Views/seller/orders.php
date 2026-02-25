<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container page-content">
    <div class="section-header">
        <h2>📋 Pesanan Masuk</h2>
    </div>

    <?php if (empty($orders)): ?>
        <div class="empty-state">
            <div class="empty-icon">📭</div>
            <h3>Belum ada pesanan</h3>
            <p>Pesanan dari siswa akan muncul di sini</p>
        </div>
    <?php else: ?>
        <div class="card">
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Pembeli</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td><strong>#<?= $order['id'] ?></strong></td>
                                <td><?= esc($order['buyer_name']) ?></td>
                                <td class="font-bold text-green">Rp <?= number_format($order['total_harga'], 0, ',', '.') ?></td>
                                <td><span class="badge badge-<?= $order['status'] ?>"><?= ucfirst($order['status']) ?></span></td>
                                <td class="text-sm text-gray"><?= date('d M Y, H:i', strtotime($order['created_at'])) ?></td>
                                <td>
                                    <a href="/seller/orders/<?= $order['id'] ?>" class="btn btn-sm btn-secondary">Detail →</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>