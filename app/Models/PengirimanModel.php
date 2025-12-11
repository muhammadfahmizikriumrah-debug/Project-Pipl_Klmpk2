<?php

namespace App\Models;

use CodeIgniter\Model;

class PengirimanModel extends Model
{
    protected $table            = 'pengiriman';
    protected $primaryKey       = 'id_pengiriman';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_pengirim',
        'id_kurir',
        'kode_penerimaan',
        'nama_penerima',
        'alamat_penerima',
        'no_hp_penerima',
        'tanggal_kirim',
        'rute',
        'status',
        'total_biaya',
        'konfirmasi_penerima'
    ];

    protected bool $allowEmptyInserts = false;

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [
        'id_pengirim'      => 'required|integer',
        'nama_penerima'    => 'required|min_length[3]|max_length[255]',
        'alamat_penerima'  => 'required',
        'no_hp_penerima'   => 'required|min_length[10]|max_length[20]',
        'tanggal_kirim'    => 'required|valid_date',
        'rute'             => 'required',
        'total_biaya'      => 'required|decimal',
    ];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    public function getPengirimanWithDetails($idPengiriman = null)
    {
        $this->select('pengiriman.*, users.nama as nama_pengirim, users.no_hp as no_hp_pengirim, kurir.nama_kurir');
        $this->join('users', 'users.id_user = pengiriman.id_pengirim');
        $this->join('kurir', 'kurir.id_kurir = pengiriman.id_kurir', 'left');
        
        if ($idPengiriman) {
            return $this->where('pengiriman.id_pengiriman', $idPengiriman)->first();
        }
        
        return $this->orderBy('pengiriman.created_at', 'DESC')->findAll();
    }

    public function getPengirimanByPengirim($idPengirim)
    {
        return $this->where('id_pengirim', $idPengirim)
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }

public function getPengirimanByKurir($idKurir)
{
    return $this->select('pengiriman.*, users.nama as nama_pengirim, users.no_hp as no_hp_pengirim')
                ->join('users', 'users.id_user = pengiriman.id_pengirim')
                ->where('pengiriman.id_kurir', $idKurir)
                ->orderBy('pengiriman.created_at', 'DESC')
                ->findAll();
}


    public function getPengirimanByKode($kode)
    {
        return $this->getPengirimanWithDetails()
                    ->where('kode_penerimaan', $kode)
                    ->first();
    }

    public function generateKodePenerimaan()
    {
        $prefix = 'TP';
        $date = date('Ymd');
        $random = strtoupper(substr(md5(uniqid(rand(), true)), 0, 6));
        
        return $prefix . $date . $random;
    }
}
