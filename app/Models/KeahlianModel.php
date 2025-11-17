<?php namespace App\Models;
use CodeIgniter\Model;

class KeahlianModel extends Model
{
    protected $table = 'tbl_keahlian';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    // 'deskripsi' ADA (Sesuai SQL terbaru)
    protected $allowedFields = ['biodata_id', 'nama_keahlian', 'icon_class', 'deskripsi'];
}