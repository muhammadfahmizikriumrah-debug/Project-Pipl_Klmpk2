<?= $this->include('templates/admin_header') ?>

<div class="p-8">
    <div class="mb-8">
        <h2 class="text-3xl font-bold text-gray-800">Laporan Pengiriman</h2>
        <p class="text-gray-600">Generate dan lihat laporan pengiriman berdasarkan periode</p>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 alert-dismiss">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <!-- Form Generate Laporan -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h3 class="text-xl font-bold text-gray-800 mb-4">Buat Laporan Baru</h3>
        <form action="/admin/laporan/generate" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <?= csrf_field() ?>
            
            <div>
                <label class="block text-gray-700 font-semibold mb-2">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" class="w-full px-4 py-2 border border-gray-300 rounded-lg" required>
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-2">Tanggal Akhir</label>
                <input type="date" name="tanggal_akhir" class="w-full px-4 py-2 border border-gray-300 rounded-lg" required>
            </div>

            <div class="flex items-end">
                <button type="submit" class="w-full bg-purple-600 text-white py-2 rounded-lg hover:bg-purple-700">
                    <i class="fas fa-chart-bar mr-2"></i>Generate Laporan
                </button>
            </div>
        </form>
    </div>

    <!-- Daftar Laporan -->
    <div class="bg-white rounded-lg shadow-md">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-xl font-bold text-gray-800">Riwayat Laporan</h3>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Periode</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal Mulai</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal Akhir</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jumlah Pengiriman</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Pendapatan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Dibuat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php foreach ($laporan as $index => $l): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm text-gray-900"><?= $index + 1 ?></td>
                            <td class="px-6 py-4 text-sm font-medium text-gray-900"><?= $l['periode'] ?></td>
                            <td class="px-6 py-4 text-sm text-gray-600"><?= date('d/m/Y', strtotime($l['tanggal_mulai'])) ?></td>
                            <td class="px-6 py-4 text-sm text-gray-600"><?= date('d/m/Y', strtotime($l['tanggal_akhir'])) ?></td>
                            <td class="px-6 py-4 text-sm text-gray-900"><?= $l['jumlah_pengiriman'] ?> pengiriman</td>
                            <td class="px-6 py-4 text-sm font-semibold text-green-600">Rp <?= number_format($l['total_pendapatan'], 0, ',', '.') ?></td>
                            <td class="px-6 py-4 text-sm text-gray-600"><?= date('d/m/Y H:i', strtotime($l['created_at'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->include('templates/admin_footer') ?>
