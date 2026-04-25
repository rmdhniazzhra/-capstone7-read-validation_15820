<?= $this->extend('layout'); ?>

<?= $this->section('content'); ?>
<main id="main" class="main">
    <div class="pagetitle">
        <h1>Profil Pengguna</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= base_url('/'); ?>">Home</a></li>
                <li class="breadcrumb-item active">Profil</li>
            </ol>
        </nav>
    </div><section class="section profile">
        <div class="row">
            <div class="col-xl-8">
                <div class="card">
                    <div class="card-body pt-3">
                        <h5 class="card-title">Detail Informasi Session (UTS)</h5>
                        <hr>
                        
                        <div class="row mb-3">
                            <div class="col-lg-3 col-md-4 label"><strong>Username</strong></div>
                            <div class="col-lg-9 col-md-8"><?= $username; ?></div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-lg-3 col-md-4 label"><strong>Role</strong></div>
                            <div class="col-lg-9 col-md-8"><?= $role; ?></div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-lg-3 col-md-4 label"><strong>Email</strong></div>
                            <div class="col-lg-9 col-md-8"><?= $email; ?></div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-lg-3 col-md-4 label"><strong>Waktu Login</strong></div>
                            <div class="col-lg-9 col-md-8"><?= $waktu_login; ?></div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-lg-3 col-md-4 label"><strong>Status Login</strong></div>
                            <div class="col-lg-9 col-md-8">
                                <span class="badge bg-success"><?= $status; ?></span>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
<?= $this->endSection(); ?>