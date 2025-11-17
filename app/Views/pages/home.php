<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<section class="home" id="home">
    <div class="container">
        <div class="row align-items-center gy-5">
            <div class="col-lg-6 home-content">
                <h3>Hello, I am</h3>
                <h1><?= esc($biodata['nama_lengkap'] ?? 'Nama Belum Diisi') ?></h1>
                <h3>And I'm a <span class="typing"></span></h3>
                <p><?= esc($biodata['deskripsi_singkat'] ?? 'Deskripsi belum diisi.') ?></p>
                <div class="social-media">
                    <a href="<?= esc($biodata['github_link'] ?? '#') ?>"><i class='bx bxl-github'></i></a>
                    <a href="<?= esc($biodata['linkedin_link'] ?? '#') ?>"><i class='bx bxl-linkedin'></i></a>
                    <a href="<?= esc($biodata['instagram_link'] ?? '#') ?>"><i class='bx bxl-instagram-alt'></i></a>
                </div>
                <a href="#" class="btn btn-primary-custom">Download CV</a>
            </div>
            <div class="col-lg-6 home-img-container">
                <div class="home-img">
                    <img src="<?= base_url(esc($biodata['foto_hero'] ?? 'profile.png')) ?>" alt="Foto <?= esc($biodata['nama_lengkap']) ?>" class="img-fluid">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="keahlian" id="keahlian">
    <div class="container">
        <h2 class="heading">Keahlian <span>Saya</span></h2>
        <div class="row g-4 justify-content-center">
            
            <?php foreach ($keahlian_rangkuman as $skill) : ?>
            <div class="col-md-6 col-lg-4">
                <div class="content-card h-100 text-center">
                    <i class='<?= esc($skill['icon_class']) ?>'></i>
                    <h3><?= esc($skill['nama_keahlian']) ?></h3>
                    <p><?= esc($skill['deskripsi']) ?></p> 
                </div>
            </div>
            <?php endforeach; ?>

        </div>
        <div class="text-center mt-5">
            <a href="<?= base_url('keahlian') ?>" class="btn btn-detail">Lihat Detail Keahlian <i class='bx bx-right-arrow-alt'></i></a>
        </div>
    </div>
</section>

<section class="pendidikan" id="pendidikan">
    <div class="container">
        <h2 class="heading">Pendidikan <span>Saya</span></h2>
        <div class="row g-4 justify-content-center">
            
            <?php foreach ($pendidikan_rangkuman as $edu) : ?>
            <div class="col-md-6 col-lg-4">
                <div class="content-card h-100">
                    <h3><?= esc($edu['nama_sekolah']) ?></h3>
                    <p><?= esc($edu['deskripsi_singkat']) ?></p> 
                </div>
            </div>
            <?php endforeach; ?>

        </div>
        <div class="text-center mt-5">
            <a href="<?= base_url('pendidikan') ?>" class="btn btn-detail">Lihat Riwayat Pendidikan <i class='bx bx-right-arrow-alt'></i></a>
        </div>
    </div>
</section>

<section class="pengalaman" id="pengalaman">
    <div class="container">
        <h2 class="heading">Pengalaman <span>Saya</span></h2>
        <div class="row g-4 justify-content-center">
            
            <?php if (empty($pengalaman_rangkuman)) : ?>
                <div class="col-lg-8">
                    <div class="content-card text-center">
                        <h3>Pengalaman Profesional</h3>
                        <p>Saat ini saya belum memiliki pengalaman kerja profesional. Saya sedang fokus belajar dan mengasah keahlian.</p>
                    </div>
                </div>
            <?php else : ?>
                <?php foreach ($pengalaman_rangkuman as $exp) : ?>
                <div class="col-lg-8">
                    <div class="content-card text-center">
                        <h3><?= esc($exp['jabatan']) ?></h3>
                        <p><?= esc($exp['deskripsi']) ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>

        </div>
        <div class="text-center mt-5">
            <a href="<?= base_url('pengalaman') ?>" class="btn btn-detail">Lihat Detail Pengalaman <i class='bx bx-right-arrow-alt'></i></a>
        </div>
    </div>
</section>

<section class="proyek" id="proyek">
    <div class="container">
        <h2 class="heading">Proyek <span>Saya</span></h2>
        <div class="row g-4 mt-4">
            
            <?php foreach ($proyek_rangkuman as $proj) : ?>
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

        </div>
        <div class="text-center mt-5">
            <a href="<?= base_url('proyek') ?>" class="btn btn-detail">Lihat Semua Proyek <i class='bx bx-right-arrow-alt'></i></a>
        </div>
    </div>
</section>

<?= $this->endSection() ?>