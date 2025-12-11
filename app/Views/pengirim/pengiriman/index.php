<?= $this->include('templates/pengirim_header') ?>

<div class="p-8">
    <div class="mb-8">
        <h2 class="text-3xl font-bold text-gray-800">Daftar Pengiriman</h2>
        <p class="text-gray-600">Kelola dan pantau semua pengiriman Anda</p>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 alert-dismiss">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <div class="mb-6">
        <a href="/pengirim/pengiriman/buat" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 inline-flex items-center">
            <i class="fas fa-plus mr-2"></i>Buat Pengiriman Baru
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-md">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-xl font-bold text-gray-800">Semua Pengiriman Anda</h3>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kode</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Penerima</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Rute</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Biaya</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php if (empty($pengiriman)): ?>
                        <tr>
                            <td colspan="8" class="px-6 py-8 text-center text-gray-500">
                                <i class="fas fa-inbox text-4xl mb-2"></i>
                                <p>Belum ada pengiriman. <a href="/pengirim/pengiriman/buat" class="text-blue-600 hover:text-blue-800">Buat pengiriman baru</a></p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($pengiriman as $index => $p): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm text-gray-900"><?= $index + 1 ?></td>
                                <td class="px-6 py-4 text-sm font-medium text-blue-600"><?= $p['kode_penerimaan'] ?></td>
                                <td class="px-6 py-4 text-sm text-gray-600"><?= $p['nama_penerima'] ?></td>
                                <td class="px-6 py-4 text-sm text-gray-600"><?= $p['rute'] ?></td>
                                <td class="px-6 py-4 text-sm text-gray-600"><?= date('d/m/Y', strtotime($p['tanggal_kirim'])) ?></td>
                                <td class="px-6 py-4 text-sm text-green-600 font-semibold">Rp <?= number_format($p['total_biaya'], 0, ',', '.') ?></td>
                                <td class="px-6 py-4">
                                    <?php
                                    $statusColors = [
                                        'pending' => 'bg-yellow-100 text-yellow-800',
                                        'diproses' => 'bg-blue-100 text-blue-800',
                                        'dikirim' => 'bg-purple-100 text-purple-800',
                                        'sampai' => 'bg-indigo-100 text-indigo-800',
                                        'selesai' => 'bg-green-100 text-green-800',
                                    ];
                                    ?>
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full <?= $statusColors[$p['status']] ?>">
                                        <?= ucfirst($p['status']) ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm space-x-2">
                                    <a href="/pengirim/pengiriman/detail/<?= $p['id_pengiriman'] ?>" class="text-blue-600 hover:text-blue-800">
                                        <i class="fas fa-eye"></i> Detail
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->include('templates/admin_footer') ?>
