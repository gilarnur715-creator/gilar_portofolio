<?php namespace App\Models;
use CodeIgniter\Model;

class BiodataModel extends Model
{
    protected $table = 'tbl_biodata';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $allowedFields = [
        'nama_lengkap', 'profesi', 'deskripsi_singkat', 'foto_hero', 
        'foto_profile', 'email', 'github_link', 'linkedin_link', 
        'instagram_link', 'tentang_saya_paragraf1', 'tentang_saya_paragraf2'
    ];
}