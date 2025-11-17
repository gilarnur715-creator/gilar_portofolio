<?php namespace App\Controllers;

// Panggil semua model yang udah kita buat
use App\Models\BiodataModel;
use App\Models\KeahlianModel;
use App\Models\PendidikanModel;
use App\Models\PengalamanModel;
use App\Models\ProyekModel;

class Cv extends BaseController
{
    // Siapin model-modelnya
    protected $biodataModel;
    protected $keahlianModel;
    protected $pendidikanModel;
    protected $pengalamanModel;
    protected $proyekModel;

    public function __construct()
    {
        // Bikin "jembatan" baru tiap kali controller dipake
        $this->biodataModel = new BiodataModel();
        $this->keahlianModel = new KeahlianModel();
        $this->pendidikanModel = new PendidikanModel();
        $this->pengalamanModel = new PengalamanModel();
        $this->proyekModel = new ProyekModel();
    }

    // FUNGSI BUAT HALAMAN UTAMA (RANGKUMAN)
    public function index()
    {
        // --- INI YANG DIBENERIN ---
        // Ambil data biodata (ambil baris pertama aja)
        $biodata = $this->biodataModel->first(); 
        
        // Kalo $biodata KOSONG, kita kasih data default biar ga error
        if (!$biodata) {
            $biodata = [
                'id' => 0,
                'nama_lengkap' => 'Data Biodata Belum Diisi',
                'profesi' => 'Web Developer',
                'deskripsi_singkat' => 'Silakan isi data di tbl_biodata.',
                'foto_hero' => 'profile.png', // default image
                'github_link' => '#',
                'linkedin_link' => '#',
                'instagram_link' => '#',
            ];
        }
        
        $biodata_id = $biodata['id']; // Sekarang ini aman
        // --- AKHIR DARI PERBAIKAN ---

        $data = [
            'title' => 'Gilar nur Majid - Home',
            'is_home_page' => true, 
            'biodata' => $biodata, // $biodata dijamin tidak null
            
            'keahlian_rangkuman' => $this->keahlianModel->where('biodata_id', $biodata_id)->limit(3)->findAll(),
            'pendidikan_rangkuman' => $this->pendidikanModel->where('biodata_id', $biodata_id)->orderBy('tahun_selesai', 'DESC')->limit(1)->findAll(),
            'pengalaman_rangkuman' => $this->pengalamanModel->where('biodata_id', $biodata_id)->orderBy('tahun_selesai_bulan', 'DESC')->limit(1)->findAll(),
            'proyek_rangkuman' => $this->proyekModel->where('biodata_id', $biodata_id)->orderBy('id', 'DESC')->limit(3)->findAll(),
        ];

        return view('pages/home', $data);
    }

    // FUNGSI BUAT HALAMAN DETAIL KEAHLIAN
    public function keahlian()
    {
        // --- TAMBAHAN PENGECEKAN ---
        $biodata = $this->biodataModel->first();
        if (!$biodata) { 
            $biodata = ['id' => 0, 'nama_lengkap' => 'Gilar']; // Default data
        }
        $biodata_id = $biodata['id'];
        // --- AKHIR TAMBAHAN ---

        $data = [
            'title' => 'Detail Keahlian - Gilar',
            'is_home_page' => false, 
            'biodata' => $biodata, // Kirim biodata ke layout
            'keahlian_list' => $this->keahlianModel->where('biodata_id', $biodata_id)->findAll()
        ];
        
        return view('pages/keahlian', $data);
    }
    
    // FUNGSI BUAT HALAMAN DETAIL PENDIDIKAN
    public function pendidikan()
    {
         // --- TAMBAHAN PENGECEKAN ---
         $biodata = $this->biodataModel->first();
         if (!$biodata) { 
            $biodata = ['id' => 0, 'nama_lengkap' => 'Gilar']; // Default data
         }
         $biodata_id = $biodata['id'];
         // --- AKHIR TAMBAHAN ---

         $data = [
            'title' => 'Detail Pendidikan - Gilar',
            'is_home_page' => false, 
            'biodata' => $biodata, // Kirim biodata ke layout
            'pendidikan_list' => $this->pendidikanModel->where('biodata_id', $biodata_id)->orderBy('tahun_selesai', 'DESC')->findAll()
        ];
        return view('pages/pendidikan', $data);
    }
    
    // FUNGSI BUAT HALAMAN DETAIL PENGALAMAN
    public function pengalaman()
    {
         // --- TAMBAHAN PENGECEKAN ---
         $biodata = $this->biodataModel->first();
         if (!$biodata) { 
            $biodata = ['id' => 0, 'nama_lengkap' => 'Gilar']; // Default data
         }
         $biodata_id = $biodata['id'];
         // --- AKHIR TAMBAHAN ---

         $data = [
            'title' => 'Detail Pengalaman - Gilar',
            'is_home_page' => false, 
            'biodata' => $biodata, // Kirim biodata ke layout
            'pengalaman_list' => $this->pengalamanModel->where('biodata_id', $biodata_id)->findAll()
        ];
        return view('pages/pengalaman', $data);
    }
    
    // FUNGSI BUAT HALAMAN DETAIL PROYEK
    public function proyek()
    {
         // --- TAMBAHAN PENGECEKAN ---
         $biodata = $this->biodataModel->first();
         if (!$biodata) { 
            $biodata = ['id' => 0, 'nama_lengkap' => 'Gilar']; // Default data
         }
         $biodata_id = $biodata['id'];
         // --- AKHIR TAMBAHAN ---

         $data = [
            'title' => 'Detail Proyek - Gilar',
            'is_home_page' => false, 
            'biodata' => $biodata, // Kirim biodata ke layout
            'proyek_list' => $this->proyekModel->where('biodata_id', $biodata_id)->findAll()
        ];
        return view('pages/proyek', $data);
    }

}