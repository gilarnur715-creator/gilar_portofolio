<?php namespace App\Models;
use CodeIgniter\Model;

class ProyekModel extends Model
{
    protected $table = 'tbl_proyek';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    // 'deskripsi' ADA (Sesuai SQL terbaru)
    protected $allowedFields = ['biodata_id', 'nama_proyek', 'deskripsi', 'gambar_proyek', 'demo_link', 'kode_link'];
}