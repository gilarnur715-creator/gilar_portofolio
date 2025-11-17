<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<section class="page-content" id="keahlian-detail">
    <div class="container">
        <h2 class="heading">Keahlian <span>Saya</span></h2>
        
        <div class="row g-4 justify-content-center">
            
            <?php if (empty($keahlian_list)) : ?>
                <div class="col-lg-8 text-center">
                    <p class="fs-4">Data keahlian belum diisi.</p>
                </div>
            <?php else : ?>
                <?php foreach ($keahlian_list as $skill) : ?>
                <div class="col-md-6 col-lg-4">
                    <div class="content-card h-100 text-center">
                        <i class='<?= esc($skill['icon_class']) ?>'></i>
                        <h3><?= esc($skill['nama_keahlian']) ?></h3>
                        <p><?= esc($skill['deskripsi']) ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>

        </div>
    </div>
</section>

<?= $this->endSection() ?>