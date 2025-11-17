<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<section class="page-content" id="proyek-detail">
    <div class="container">
        <h2 class="heading">Proyek <span>Saya</span></h2>
        
        <div class="row g-4 mt-4">

            <?php if (empty($proyek_list)) : ?>
                <div class="col-lg-12 text-center">
                    <p class="fs-4">Data proyek belum diisi.</p>
                </div>
            <?php else : ?>
                <?php foreach ($proyek_list as $proj) : ?>
                <div class="col-lg-4 col-md-6">
                    <div class="project-box">
                        <img src="<?= base_url(esc($proj['gambar_proyek'])) ?>" alt="<?= esc($proj['nama_proyek']) ?>" class="img-fluid">
                        <div class="project-layer">
                            <h4><?= esc($proj['nama_proyek']) ?></h4>
                            <p><?= esc($proj['deskripsi']) ?></p>
                            <a href="<?= esc($proj['demo_link']) ?>" target="_blank"><i class='bx bx-link-external'></i></a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
            
        </div>
    </div>
</section>

<?= $this->endSection() ?>