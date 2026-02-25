<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="auth-wrapper">
    <div class="auth-card">
        <h1>🎉 Daftar Akun</h1>
        <p class="subtitle">Gabung ke KantinAsya Digital</p>

        <form method="POST" action="/register">
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name" class="form-control"
                       placeholder="Nama kamu" value="<?= old('name') ?>" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control"
                       placeholder="email@sekolah.com" value="<?= old('email') ?>" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control"
                       placeholder="Min. 6 karakter" required>
            </div>

            <div class="form-group">
                <label>Konfirmasi Password</label>
                <input type="password" name="confirm" class="form-control"
                       placeholder="Ulangi password" required>
            </div>

            <div class="form-group">
                <label>Daftar Sebagai</label>
                <div class="role-select">
                    <div class="role-option">
                        <input type="radio" name="role" id="role_siswa"
                               value="siswa" <?= old('role', 'siswa') === 'siswa' ? 'checked' : '' ?>>
                        <label for="role_siswa">
                            <span class="role-icon">🎒</span>
                            <span class="role-name">Siswa</span>
                        </label>
                    </div>
                    <div class="role-option">
                        <input type="radio" name="role" id="role_penjual"
                               value="penjual" <?= old('role') === 'penjual' ? 'checked' : '' ?>>
                        <label for="role_penjual">
                            <span class="role-icon">🏪</span>
                            <span class="role-name">Penjual</span>
                        </label>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-lg btn-block">
                Daftar Sekarang ✨
            </button>
        </form>

        <div class="auth-footer">
            Sudah punya akun? <a href="/login">Login di sini</a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>