<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<section class="page-content" id="pendidikan-detail">
    <div class="container">
        <h2 class="heading">Pendidikan <span>Saya</span></h2>
        
        <div class="row g-4 justify-content-center">

            <?php if (empty($pendidikan_list)) : ?>
                <div class="col-lg-8 text-center">
                    <p class="fs-4">Data pendidikan belum diisi.</p>
                </div>
            <?php else : ?>
                <?php foreach ($pendidikan_list as $edu) : ?>
                <div class="col-md-6 col-lg-4">
                    <div class="content-card h-100">
                        <h3><?= esc($edu['nama_sekolah']) ?></h3>
                        <h5><?= esc($edu['jurusan']) ?> (<?= esc($edu['tahun_mulai']) ?> - <?= esc($edu['tahun_selesai']) ?>)</h5>
                        <p><?= esc($edu['deskripsi_singkat']) ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>

        </div>
    </div>
</section>

<?= $this->endSection() ?>