<?php
require_once 'bootstrap.php';
$pesan='';
if($_POST['cdaftar'] ?? false){
    cekToken($_POST);
    $tuser=teks($_POST,'tuser');
    $tnama=teks($_POST,'tnama');
    $tkontak=teks($_POST,'tkontak');
    $tpass=is_string($_POST['tpass'] ?? null) ? $_POST['tpass'] : '';
    if(
        !preg_match('/^[a-zA-Z0-9_]{3,32}$/D',$tuser)
        || $tnama===''
        || panjang($tnama)>100
        || !filter_var($tkontak,FILTER_VALIDATE_EMAIL)
        || panjang($tkontak)>100
        || strlen($tpass)<8
        || strlen($tpass)>72
        || strpos($tpass,"\0")!==false
    ){
        $pesan='Periksa isian. Nama pengguna 3–32 karakter (huruf, angka, garis bawah); email harus valid; kata sandi 8–72 byte.';
    }else{
        $db=new Database();
        try {
            $db->insert('users',[
                'user'=>$tuser,
                'pass'=>password_hash($tpass,PASSWORD_DEFAULT),
                'role'=>'anggota',
                'nama'=>$tnama,
                'kontak'=>$tkontak
            ]);
            session_regenerate_id(true);
            // Rotasi token setelah identitas sesi berubah.
            unset($_SESSION['token']);
            header('location: ./');
            exit;
        } catch(PDOException $e){
            if(($e->errorInfo[1] ?? 0)!==1062) throw $e;
            $pesan='Nama pengguna sudah terdaftar.';
        }
    }
}
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Swaply | Daftar</title>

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
                        GABUNG KOMUNITAS BARTER
                    </span>

                    <h1>
                        Satu akun,
                        <span>banyak kemungkinan.</span>
                    </h1>

                    <p class="swaply-description">
                        Daftar untuk mulai menawarkan barang yang
                        sudah tidak terpakai dan temukan barang
                        yang lebih berguna dari anggota lain.
                    </p>

                    <div class="swaply-features">

                        <div class="swaply-feature">
                            <span class="feature-number">01</span>

                            <div>
                                <h3>Gratis</h3>
                                <p>Tidak ada biaya untuk bergabung dan bertukar.</p>
                            </div>
                        </div>

                        <div class="swaply-feature">
                            <span class="feature-number">02</span>

                            <div>
                                <h3>Aman</h3>
                                <p>Email hanya dibagikan ke pasangan barter.</p>
                            </div>
                        </div>

                        <div class="swaply-feature">
                            <span class="feature-number">03</span>

                            <div>
                                <h3>Saling untung</h3>
                                <p>Tawaran diterima hanya jika kedua pihak cocok.</p>
                            </div>
                        </div>

                    </div>

                </div>

            </section>
            <!--end::Introduction-->


            <!--begin::Register-->
            <section class="swaply-login-section">

                <div class="swaply-login-card">

                    <div class="swaply-mobile-brand">
                        <span class="swaply-brand-icon">S</span>
                        <span>SWAPLY</span>
                    </div>

                    <div class="swaply-login-header">
                        <h2>Buat akun Swaply</h2>

                        <p>
                            Isi data di bawah untuk mulai menukar barang.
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

                            <label for="tnama">
                                Nama lengkap
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="tnama"
                                name="tnama"
                                placeholder="Masukkan nama lengkap"
                                required
                                maxlength="100"
                                autocomplete="name"
                                value="<?= e($tnama ?? '') ?>"
                            >

                        </div>

                        <div class="swaply-form-group">

                            <label for="tuser">
                                Nama pengguna
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="tuser"
                                name="tuser"
                                placeholder="Huruf, angka, atau garis bawah"
                                required
                                pattern="[a-zA-Z0-9_]{3,32}"
                                maxlength="32"
                                autocomplete="username"
                                value="<?= e($tuser ?? '') ?>"
                            >

                        </div>

                        <div class="swaply-form-group">

                            <label for="tkontak">
                                Email
                            </label>

                            <input
                                type="email"
                                class="form-control"
                                id="tkontak"
                                name="tkontak"
                                placeholder="nama@contoh.com"
                                required
                                maxlength="100"
                                autocomplete="email"
                                value="<?= e($tkontak ?? '') ?>"
                            >

                            <p class="swaply-form-hint">
                                Email hanya dibagikan ke pasangan barter
                                setelah tawaran diterima.
                            </p>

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
                                placeholder="Minimal 8 karakter"
                                required
                                minlength="8"
                                maxlength="72"
                                autocomplete="new-password"
                            >

                        </div>

                        <button
                            type="submit"
                            class="swaply-submit"
                            name="cdaftar"
                            value="1"
                        >
                            Daftar
                        </button>

                    </form>

                    <div class="swaply-register">
                        <span>Sudah punya akun?</span>
                        <a href="./">Masuk</a>
                    </div>

                </div>

            </section>
            <!--end::Register-->

        </div>

        <footer class="swaply-page-footer">
            &copy; <?= date('Y') ?> Swaply. Platform barter barang.
        </footer>

    </main>

</body>
</html>
