<?php namespace App\Models;
use CodeIgniter\Model;

class PendidikanModel extends Model
{
    protected $table = 'tbl_pendidikan';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    // Namanya 'deskripsi_singkat' (Sesuai SQL terbaru)
    protected $allowedFields = ['biodata_id', 'nama_sekolah', 'jurusan', 'tahun_mulai', 'tahun_selesai', 'deskripsi_singkat'];
}