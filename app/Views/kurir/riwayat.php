<?= $this->include('templates/kurir_header') ?>

<div class="p-8">
    <div class="mb-8">
        <h2 class="text-3xl font-bold text-gray-800">Riwayat Pengiriman</h2>
        <p class="text-gray-600">Daftar pengiriman yang telah selesai</p>
    </div>

    <div class="bg-white rounded-lg shadow-md">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-xl font-bold text-gray-800">Pengiriman Selesai</h3>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kode</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pengirim</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Penerima</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Rute</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal Selesai</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php if (empty($riwayat)): ?>
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                                <i class="fas fa-inbox text-4xl mb-2"></i>
                                <p>Belum ada riwayat pengiriman</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($riwayat as $index => $r): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm text-gray-900"><?= $index + 1 ?></td>
                                <td class="px-6 py-4 text-sm font-medium text-green-600"><?= $r['kode_penerimaan'] ?></td>
                                <td class="px-6 py-4 text-sm text-gray-600"><?= $r['nama_pengirim'] ?></td>
                                <td class="px-6 py-4 text-sm text-gray-600"><?= $r['nama_penerima'] ?></td>
                                <td class="px-6 py-4 text-sm text-gray-600"><?= $r['rute'] ?></td>
                                <td class="px-6 py-4 text-sm text-gray-600"><?= date('d/m/Y H:i', strtotime($r['updated_at'])) ?></td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                        Selesai
                                    </span>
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
