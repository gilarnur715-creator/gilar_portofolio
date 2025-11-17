<?php namespace App\Models;
use CodeIgniter\Model;

class PengalamanModel extends Model
{
    protected $table = 'tbl_pengalaman';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    // 'deskripsi' ADA (Sesuai SQL terbaru)
    protected $allowedFields = ['biodata_id', 'jabatan', 'nama_perusahaan', 'tahun_mulai_bulan', 'tahun_selesai_bulan', 'deskripsi'];
}