<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title><?= esc($title) // Judul Halaman Dinamis ?></title>
    
    <link rel="icon" href="https://github.com/DzarelDeveloper/Img/blob/main/MyLogo.png?raw=true" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="<?= base_url('css/style.css') // Link ke CSS Hijau ?>">
</head>
<body>

    <header class="header">
        <nav class="navbar navbar-expand-lg">
            <div class="container-fluid px-md-5">
                <a class="navbar-brand logo" href="<?= base_url('/') ?>">Gilar.</a>
                
                <div class="d-flex align-items-center">
                    <div class="bx bx-moon" id="darkMode-icon"></div>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation" id="menu-icon">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                </div>

                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <?php if ($is_home_page ?? false) : ?>
                            <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                            <li class="nav-item"><a class="nav-link" href="#keahlian">Keahlian</a></li>
                            <li class="nav-item"><a class="nav-link" href="#pendidikan">Pendidikan</a></li>
                            <li class="nav-item"><a class="nav-link" href="#pengalaman">Pengalaman</a></li>
                            <li class="nav-item"><a class="nav-link" href="#proyek">Proyek</a></li>
                        <?php else : ?>
                            <li class="nav-item"><a class="nav-link" href="<?= base_url('/') ?>">Home</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?= base_url('keahlian') ?>">Keahlian</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?= base_url('pendidikan') ?>">Pendidikan</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?= base_url('pengalaman') ?>">Pengalaman</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?= base_url('proyek') ?>">Proyek</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    
    <?= $this->renderSection('content') ?>
    

    <footer class="footer">
        <div class="container d-flex flex-wrap justify-content-between align-items-center py-3">
            <div class="footer-text">
                <p>Made by &copy; <?= esc($biodata['nama_lengkap'] ?? 'Gilar nur Majid') ?> | All Rights Reserved.</p>
            </div>
            <div class="footer-iconTop">
                <a href="<?= $is_home_page ?? false ? '#home' : base_url('/') ?>"><i class='bx bx-up-arrow-alt'></i></a>
            </div>
        </div>
    </footer>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/scrollreveal"></script>
    <script src="https://unpkg.com/typed.js@2.0.16/dist/typed.umd.js"></script>
    
    <script src="<?= base_url('js/script.js') ?>"></script>
</body>
</html>