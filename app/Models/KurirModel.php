<?php

namespace App\Models;

use CodeIgniter\Model;

class KurirModel extends Model
{
    protected $table            = 'kurir';
    protected $primaryKey       = 'id_kurir';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'nama_kurir',
        'no_hp',
        'wilayah',
        'username',
        'password'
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
        'nama_kurir' => 'required|min_length[3]|max_length[255]',
        'no_hp'      => 'required|min_length[10]|max_length[20]',
        'username'   => 'required|min_length[3]|max_length[100]|is_unique[kurir.username,id_kurir,{id_kurir}]',
        'password'   => 'required|min_length[6]',
    ];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = ['hashPassword'];
    protected $beforeUpdate   = ['hashPassword'];

    protected function hashPassword(array $data)
    {
        if (!isset($data['data']['password'])) {
            return $data;
        }

        $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
        return $data;
    }

    public function getKurirByUsername($username)
    {
        return $this->where('username', $username)->first();
    }

    public function getAvailableKurir()
    {
        return $this->findAll();
    }
}
