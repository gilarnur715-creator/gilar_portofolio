/* --- Toggle Icon Navbar --- */
let menuIcon = document.querySelector('#menu-icon');
let navbarCollapse = document.querySelector('#navbarNav');
let bsCollapse = new bootstrap.Collapse(navbarCollapse, { toggle: false });

menuIcon.onclick = () => {
    bsCollapse.toggle();
};
// Tutup menu kalo link di-klik (buat mobile)
document.querySelectorAll('.navbar-nav .nav-link').forEach(function (link) {
    link.addEventListener('click', function (e) {
        // Cek kalo link-nya itu link scroll (#)
        if (link.hash !== "") {
            if (window.innerWidth < 992) {
                bsCollapse.hide();
            }
        }
    });
});


/* --- SCRIPT GABUNGAN: Nandain Link Navbar --- */
let sections = document.querySelectorAll('section'); // Ambil semua section
let navLinks = document.querySelectorAll('header .nav-link');

// 1. Cek dulu, ini halaman index.html (ada section-nya) atau halaman detail?
if (sections.length > 1) { 
    // KALO INI index.html (banyak section), pake SCROLL-SPY
    window.onscroll = () => {
        sections.forEach(sec => {
            let top = window.scrollY;
            let offset = sec.offsetTop - 150;
            let height = sec.offsetHeight;
            let id = sec.getAttribute('id');

            if(top >= offset && top < offset + height) {
                navLinks.forEach(links => {
                    links.classList.remove('active');
                    let targetLink = document.querySelector('header .nav-link[href*=' + id + ']');
                    if (targetLink) {
                        targetLink.classList.add('active');
                    }
                });
            };
        });

        // Sticky Navbar
        let header = document.querySelector('.header');
        header.classList.toggle('sticky', window.scrollY > 100);
    };
} else {
    // KALO INI HALAMAN DETAIL (misal keahlian.html, cuma 1 section)
    // 1. Bikin navbar tetep sticky pas di-scroll
    window.onscroll = () => {
        let header = document.querySelector('.header');
        header.classList.toggle('sticky', window.scrollY > 100);
    };

    // 2. Tandain link navbar berdasarkan nama file-nya
    document.addEventListener("DOMContentLoaded", function() {
        const currentPage = window.location.pathname.split('/').pop(); // misal "keahlian"
        
        let targetHref;
        if (currentPage === '') {
            targetHref = 'index.html'; // Anggap halaman utama
        } else {
            targetHref = currentPage; // misal "keahlian"
        }

        navLinks.forEach(link => {
            // Kita cek href-nya mengandung nama halaman saat ini
            if (link.href.includes(targetHref)) {
                 // Khusus untuk 'index.html', kita harus pastikan itu BUKAN link ke section
                 if (targetHref === 'index.html' && link.href.includes('#')) {
                     // jangan lakukan apa-apa
                 } else {
                     link.classList.add('active');
                 }
            }
            
            // Logika spesifik buat 'Home' di halaman detail
             if (currentPage !== '' && link.href.endsWith('/')) {
                 link.classList.remove('active'); // Hapus aktif dari 'Home' kalo lagi di halaman detail
             }
             // Logika spesifik buat 'Home' di halaman home
             if (currentPage === '' && link.href.endsWith('/')) {
                 link.classList.add('active'); // Aktifkan 'Home' kalo di halaman home
             }
        });
    });
}


/* --- Dark Mode Toggle --- */
let darkModeIcon = document.querySelector('#darkMode-icon');
darkModeIcon.onclick = () => {
    darkModeIcon.classList.toggle('bx-sun');
    document.body.classList.toggle('dark-mode');
    
    if (document.body.classList.contains('dark-mode')) {
        document.documentElement.setAttribute('data-bs-theme', 'dark');
    } else {
        document.documentElement.setAttribute('data-bs-theme', 'light');
    }
};


/* --- Animasi Ngetik (Typed.js) --- */
const typingElement = document.querySelector('.typing');
if (typingElement) {
    const typed = new Typed('.typing', {
        // Ini tetep statis, tapi lu bisa bikin dinamis kalo mau
        strings: ['Web Developer', 'Programmer', 'Web Designer', 'Futsal Player'],
        typeSpeed: 100,
        backSpeed: 60,
        backDelay: 1000,
        loop: true
    });
}