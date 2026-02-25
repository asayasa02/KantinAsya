<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container-sm page-content">
    <h2 style="text-align:center;margin-bottom:32px;">🧾 Checkout Pesanan</h2>

    <div class="card card-body">
        <h3 style="margin-bottom:16px;">Item Pesanan</h3>
        <?php foreach ($items as $item): ?>
            <div class="summary-row">
                <span><?= esc($item['nama_produk']) ?> × <?= $item['jumlah'] ?></span>
                <span class="font-bold">Rp <?= number_format($item['harga'] * $item['jumlah'], 0, ',', '.') ?></span>
            </div>
        <?php endforeach; ?>
        <div class="summary-row total">
            <span>Total Bayar</span>
            <span>Rp <?= number_format($total, 0, ',', '.') ?></span>
        </div>

        <hr class="divider">

        <form method="POST" action="/checkout/process">
            <div class="form-group">
                <label>📝 Catatan (opsional)</label>
                <textarea name="catatan" class="form-control"
                          placeholder="Contoh: Tidak pakai sambal, extra keju..."></textarea>
            </div>

            <div style="background:var(--green-50);border-radius:var(--radius);padding:16px;margin-bottom:20px;">
                <p style="font-size:.9rem;color:var(--green-800);">
                    💡 Setelah checkout, pesanan akan dikirim ke kantin.
                    Kamu bisa bayar langsung di kantin saat mengambil pesanan.
                </p>
            </div>

            <div class="flex gap-2">
                <a href="/cart" class="btn btn-secondary">← Kembali</a>
                <button type="submit" class="btn btn-primary btn-lg" style="flex:1;"
                        onclick="return confirm('Konfirmasi pesanan?')">
                    Pesan Sekarang 🎉
                </button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>