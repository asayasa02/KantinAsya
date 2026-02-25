<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container-sm page-content">
    <a href="/seller/products" class="btn btn-sm btn-secondary mb-4">← Kembali</a>

    <div class="card card-body">
        <h2 style="margin-bottom:24px;">✏️ Edit Produk</h2>

        <?php if ($product['gambar']): ?>
            <div style="margin-bottom:20px;text-align:center;">
                <img src="<?= base_url('uploads/products/' . $product['gambar']) ?>"
                     style="max-height:200px;border-radius:var(--radius);margin:0 auto;">
                <p class="text-sm text-gray mt-2">Gambar saat ini</p>
            </div>
        <?php endif; ?>

        <form method="POST" action="/seller/products/update/<?= $product['id'] ?>" enctype="multipart/form-data">
            <div class="form-group">
                <label>Nama Produk</label>
                <input type="text" name="nama_produk" class="form-control"
                       value="<?= old('nama_produk', $product['nama_produk']) ?>" required>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label>Harga (Rp)</label>
                    <input type="number" name="harga" class="form-control"
                           value="<?= old('harga', $product['harga']) ?>" required>
                </div>
                <div class="form-group">
                    <label>Stok</label>
                    <input type="number" name="stok" class="form-control"
                           value="<?= old('stok', $product['stok']) ?>" required>
                </div>
            </div>

            <div class="form-group">
                <label>Kategori</label>
                <select name="kategori" class="form-control" required>
                    <?php foreach (['makanan','minuman','snack','lainnya'] as $k): ?>
                        <option value="<?= $k ?>" <?= old('kategori', $product['kategori']) === $k ? 'selected' : '' ?>>
                            <?= ucfirst($k) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi" class="form-control" required><?= old('deskripsi', $product['deskripsi']) ?></textarea>
            </div>

            <div class="form-group">
                <label>Ganti Gambar (Opsional, Max 2MB)</label>
                <input type="file" name="gambar" class="form-control" accept="image/*">
            </div>

            <button type="submit" class="btn btn-primary btn-lg btn-block">
                ✅ Update Produk
            </button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>