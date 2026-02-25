<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container-sm page-content">
    <a href="/seller/products" class="btn btn-sm btn-secondary mb-4">← Kembali</a>

    <div class="card card-body">
        <h2 style="margin-bottom:24px;">🆕 Tambah Produk</h2>

        <form method="POST" action="/seller/products/store" enctype="multipart/form-data">
            <div class="form-group">
                <label>Nama Produk</label>
                <input type="text" name="nama_produk" class="form-control"
                       placeholder="Contoh: Nasi Goreng Spesial" value="<?= old('nama_produk') ?>" required>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label>Harga (Rp)</label>
                    <input type="number" name="harga" class="form-control"
                           placeholder="15000" value="<?= old('harga') ?>" required>
                </div>
                <div class="form-group">
                    <label>Stok</label>
                    <input type="number" name="stok" class="form-control"
                           placeholder="50" value="<?= old('stok') ?>" required>
                </div>
            </div>

            <div class="form-group">
                <label>Kategori</label>
                <select name="kategori" class="form-control" required>
                    <option value="">-- Pilih Kategori --</option>
                    <option value="makanan" <?= old('kategori') === 'makanan' ? 'selected' : '' ?>>🍛 Makanan</option>
                    <option value="minuman" <?= old('kategori') === 'minuman' ? 'selected' : '' ?>>🧃 Minuman</option>
                    <option value="snack" <?= old('kategori') === 'snack' ? 'selected' : '' ?>>🍿 Snack</option>
                    <option value="lainnya" <?= old('kategori') === 'lainnya' ? 'selected' : '' ?>>📦 Lainnya</option>
                </select>
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi" class="form-control"
                          placeholder="Deskripsi produk..." required><?= old('deskripsi') ?></textarea>
            </div>

            <div class="form-group">
                <label>Gambar Produk (Max 2MB)</label>
                <input type="file" name="gambar" class="form-control" accept="image/*">
            </div>

            <button type="submit" class="btn btn-primary btn-lg btn-block">
                💾 Simpan Produk
            </button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>