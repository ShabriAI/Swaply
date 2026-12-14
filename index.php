<?php
require_once 'bootstrap.php';
$db=new Database();
$pesan='';
if($_POST['clogin'] ?? false){
    cekToken($_POST);
    $tuser=teks($_POST,'tuser');
    $tpass=is_string($_POST['tpass'] ?? null) ? $_POST['tpass'] : '';
    $data=$db->sql('SELECT id, pass, role, nama, aktif FROM users WHERE user=? LIMIT 1',[$tuser])[0] ?? null;
    if($data && $data['aktif'] && in_array($data['role'],['admin','anggota'],true) && password_verify($tpass,$data['pass'])){
        session_regenerate_id(true);
        // Sesi baru: seluruh isi lama (termasuk token CSRF) ikut terbuang.
        $_SESSION=[$data['role']=>true,'id'=>$data['id'],'nama'=>$data['nama']];
        header('location: ./'.$data['role'].'/');
        exit;
    }
    $pesan='Login gagal. Periksa akun dan kata sandi.';
}
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Swaply | Masuk</title>

    <link rel="stylesheet" href="assets/css/adminlte.css">
    <link rel="stylesheet" href="assets/css/login.css">
</head>

<body class="swaply-login-page">

    <main class="swaply-page">

        <div class="swaply-card">

            <!--begin::Introduction-->
            <section class="swaply-intro">

                <div class="swaply-brand">
                    <div class="swaply-brand-icon">S</div>
                    <span>SWAPLY</span>
                </div>

                <div class="swaply-intro-content">

                    <span class="swaply-eyebrow">
                        PLATFORM BARTER BARANG
                    </span>

                    <h1>
                        Barang lama,
                        <span>peluang baru.</span>
                    </h1>

                    <p class="swaply-description">
                        Temukan barang yang kamu butuhkan dan
                        tukarkan dengan barang yang sudah tidak
                        kamu gunakan.
                    </p>

                    <div class="swaply-features">

                        <div class="swaply-feature">
                            <span class="feature-number">01</span>

                            <div>
                                <h3>Temukan barang</h3>
                                <p>Jelajahi barang dari anggota lain.</p>
                            </div>
                        </div>

                        <div class="swaply-feature">
                            <span class="feature-number">02</span>

                            <div>
                                <h3>Ajukan tawaran</h3>
                                <p>Tawarkan barang yang ingin kamu tukarkan.</p>
                            </div>
                        </div>

                        <div class="swaply-feature">
                            <span class="feature-number">03</span>

                            <div>
                                <h3>Lakukan barter</h3>
                                <p>Tukar barang setelah tawaran diterima.</p>
                            </div>
                        </div>

                    </div>

                </div>

            </section>
            <!--end::Introduction-->


            <!--begin::Login-->
            <section class="swaply-login-section">

                <div class="swaply-login-card">

                    <div class="swaply-mobile-brand">
                        <span class="swaply-brand-icon">S</span>
                        <span>SWAPLY</span>
                    </div>

                    <div class="swaply-login-header">
                        <h2>Selamat datang kembali!</h2>

                        <p>
                            Masuk untuk melanjutkan aktivitas barter kamu.
                        </p>
                    </div>

                    <?php if ($pesan !== ''): ?>
                        <div class="alert alert-danger" role="alert">
                            <?= e($pesan) ?>
                        </div>
                    <?php endif; ?>

                    <form method="post">

                        <?php kolomToken(); ?>

                        <div class="swaply-form-group">

                            <label for="tuser">
                                Nama pengguna
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="tuser"
                                name="tuser"
                                placeholder="Masukkan nama pengguna"
                                required
                                maxlength="32"
                                autocomplete="username"
                                value="<?= e($tuser ?? '') ?>"
                            >

                        </div>

                        <div class="swaply-form-group">

                            <label for="tpass">
                                Kata sandi
                            </label>

                            <input
                                type="password"
                                class="form-control"
                                id="tpass"
                                name="tpass"
                                placeholder="Masukkan kata sandi"
                                required
                                autocomplete="current-password"
                            >

                        </div>

                        <button
                            type="submit"
                            class="swaply-submit"
                            name="clogin"
                            value="1"
                        >
                            Masuk
                        </button>

                    </form>

                    <div class="swaply-register">
                        <span>Belum punya akun?</span>
                        <a href="register.php">Daftar anggota</a>
                    </div>

                </div>

            </section>
            <!--end::Login-->

        </div>

        <footer class="swaply-page-footer">
            &copy; <?= date('Y') ?> Swaply. Platform barter barang.
        </footer>

    </main>

</body>
</html>
