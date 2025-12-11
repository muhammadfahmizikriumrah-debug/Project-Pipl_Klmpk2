<?php

namespace App\Models;

use CodeIgniter\Model;

class LaporanModel extends Model
{
    protected $table            = 'laporan';
    protected $primaryKey       = 'id_laporan';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'periode',
        'tanggal_mulai',
        'tanggal_akhir',
        'jumlah_pengiriman',
        'total_pendapatan'
    ];

    protected bool $allowEmptyInserts = false;

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function generateLaporan($tanggalMulai, $tanggalAkhir)
    {
        $pengirimanModel = new PengirimanModel();
        $pembayaranModel = new PembayaranModel();

        // Hitung jumlah pengiriman
        $jumlahPengiriman = $pengirimanModel
            ->where('tanggal_kirim >=', $tanggalMulai)
            ->where('tanggal_kirim <=', $tanggalAkhir)
            ->countAllResults();

        // Hitung total pendapatan
        $totalPendapatan = $pengirimanModel
            ->select('SUM(total_biaya) as total')
            ->where('tanggal_kirim >=', $tanggalMulai)
            ->where('tanggal_kirim <=', $tanggalAkhir)
            ->where('status', 'selesai')
            ->first();

        $periode = date('M Y', strtotime($tanggalMulai)) . ' - ' . date('M Y', strtotime($tanggalAkhir));

        $data = [
            'periode'            => $periode,
            'tanggal_mulai'      => $tanggalMulai,
            'tanggal_akhir'      => $tanggalAkhir,
            'jumlah_pengiriman'  => $jumlahPengiriman,
            'total_pendapatan'   => $totalPendapatan['total'] ?? 0
        ];

        return $this->insert($data);
    }
}
