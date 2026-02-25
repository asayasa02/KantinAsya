<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container page-content">
    <div class="section-header">
        <h2>🏪 Produk Saya</h2>
        <a href="/seller/products/create" class="btn btn-primary">+ Tambah Produk</a>
    </div>

    <?php if (empty($products)): ?>
        <div class="empty-state">
            <div class="empty-icon">🏪</div>
            <h3>Belum ada produk</h3>
            <p>Mulai jualan dengan menambah produk pertama!</p>
            <a href="/seller/products/create" class="btn btn-primary">+ Tambah Produk</a>
        </div>
    <?php else: ?>
        <div class="card">
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $p): ?>
                            <tr>
                                <td>
                                    <div style="display:flex;align-items:center;gap:12px;">
                                        <div style="width:48px;height:48px;border-radius:8px;background:var(--green-100);display:flex;align-items:center;justify-content:center;overflow:hidden;flex-shrink:0;">
                                            <?php if ($p['gambar']): ?>
                                                <img src="<?= base_url('uploads/products/' . $p['gambar']) ?>"
                                                     style="width:100%;height:100%;object-fit:cover;">
                                            <?php else: ?>
                                                <?php
                                                    $icons = ['makanan'=>'🍛','minuman'=>'🧃','snack'=>'🍿','lainnya'=>'📦'];
                                                    echo $icons[$p['kategori']] ?? '🍽️';
                                                ?>
                                            <?php endif; ?>
                                        </div>
                                        <strong><?= esc($p['nama_produk']) ?></strong>
                                    </div>
                                </td>
                                <td><span class="badge badge-<?= $p['kategori'] ?>"><?= ucfirst($p['kategori']) ?></span></td>
                                <td class="font-bold text-green">Rp <?= number_format($p['harga'], 0, ',', '.') ?></td>
                                <td>
                                    <span class="<?= $p['stok'] <= 5 ? 'text-gray' : '' ?>"
                                          style="<?= $p['stok'] <= 5 ? 'color:#f59e0b;font-weight:700;' : '' ?>">
                                        <?= $p['stok'] ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="flex gap-2">
                                        <a href="/seller/products/edit/<?= $p['id'] ?>" class="btn btn-sm btn-secondary">✏️ Edit</a>
                                        <a href="/seller/products/delete/<?= $p['id'] ?>" class="btn btn-sm btn-danger"
                                           onclick="return confirm('Yakin hapus produk ini?')">🗑️</a>
                                    </div>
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