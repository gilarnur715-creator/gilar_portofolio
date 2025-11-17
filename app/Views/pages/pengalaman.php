<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<section class="page-content" id="pengalaman-detail">
    <div class="container">
        <h2 class="heading">Pengalaman <span>Saya</span></h2>
        
        <div class="row g-4 justify-content-center">

            <?php if (empty($pengalaman_list)) : ?>
                <div class="col-lg-8">
                    <div class="content-card text-center">
                        <h3>Data Kosong</h3>
                        <p>Saat ini saya belum memiliki pengalaman kerja profesional. Saya sedang fokus belajar, mengasah keahlian, dan membangun proyek-proyek untuk portofolio saya.</p>
                    </div>
                </div>
            <?php else : ?>
                <?php foreach ($pengalaman_list as $exp) : ?>
                <div class="col-md-6 col-lg-4">
                    <div class="content-card h-100">
                        <h3><?= esc($exp['jabatan']) ?></h3>
                        <h5><?= esc($exp['nama_perusahaan']) ?></h5>
                        <p><strong>Periode:</strong> <?= esc($exp['tahun_mulai_bulan']) ?> - <?= esc($exp['tahun_selesai_bulan']) ?></p>
                        <p><?= esc($exp['deskripsi']) ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>

        </div>
    </div>
</section>

<?= $this->endSection() ?>