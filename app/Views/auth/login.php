<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="auth-wrapper">
    <div class="auth-card">
        <h1>👋 Halo Lagi!</h1>
        <p class="subtitle">Login ke akun KantinAsya kamu</p>

        <form method="POST" action="/login">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control"
                       placeholder="email@sekolah.com"
                       value="<?= old('email') ?>" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control"
                       placeholder="Masukkan password" required>
            </div>

            <button type="submit" class="btn btn-primary btn-lg btn-block">
                Login →
            </button>
        </form>

        <div class="auth-footer">
            Belum punya akun? <a href="/register">Daftar sekarang</a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>