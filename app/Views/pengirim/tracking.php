<?= $this->include('templates/pengirim_header') ?>

<div class="p-8">
    <div class="max-w-4xl mx-auto">
        <div class="mb-8">
            <h2 class="text-3xl font-bold text-gray-800">Tracking Pengiriman</h2>
            <p class="text-gray-600">Pantau status pengiriman barang Anda</p>
        </div>

        <div class="bg-white rounded-lg shadow-xl p-8">
            <!-- Kode Pengiriman -->
            <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-lg p-6 text-white mb-8">
                <p class="text-sm mb-1">Kode Penerimaan</p>
                <h2 class="text-3xl font-bold"><?= $pengiriman['kode_penerimaan'] ?></h2>
            </div>

            <!-- Status Timeline -->
            <div class="mb-8">
                <h3 class="text-xl font-bold text-gray-800 mb-6">Status Pengiriman</h3>
                <div class="space-y-4">
                    <?php
                    $statuses = ['pending', 'diproses', 'dikirim', 'sampai', 'selesai'];
                    $currentStatus = array_search($pengiriman['status'], $statuses);
                    
                    $statusLabels = [
                        'pending' => 'Pending',
                        'diproses' => 'Diproses',
                        'dikirim' => 'Dalam Pengiriman',
                        'sampai' => 'Sudah Sampai',
                        'selesai' => 'Selesai'
                    ];
                    
                    foreach ($statuses as $index => $status):
                        $isActive = $index <= $currentStatus;
                        $isCurrent = $index == $currentStatus;
                    ?>
                        <div class="flex items-center">
                            <div class="w-12 h-12 rounded-full flex items-center justify-center <?= $isActive ? 'bg-blue-600' : 'bg-gray-300' ?>">
                                <?php if ($isActive): ?>
                                    <i class="fas fa-check text-white"></i>
                                <?php else: ?>
                                    <i class="fas fa-circle text-white text-xs"></i>
                                <?php endif; ?>
                            </div>
                            <div class="ml-4 flex-1">
                                <p class="font-bold text-lg <?= $isCurrent ? 'text-blue-600' : ($isActive ? 'text-gray-800' : 'text-gray-400') ?>">
                                    <?= $statusLabels[$status] ?>
                                </p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Detail Pengiriman -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div class="border border-gray-200 rounded-lg p-6">
                    <h3 class="font-bold text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-user mr-2 text-blue-600"></i>
                        Penerima
                    </h3>
                    <p><span class="text-gray-500">Nama:</span> <span class="font-semibold"><?= $pengiriman['nama_penerima'] ?></span></p>
                    <p><span class="text-gray-500">No. HP:</span> <span class="font-semibold"><?= $pengiriman['no_hp_penerima'] ?></span></p>
                    <p class="mt-2"><span class="text-gray-500">Alamat:</span> <span class="font-semibold"><?= $pengiriman['alamat_penerima'] ?></span></p>
                </div>

                <div class="border border-gray-200 rounded-lg p-6">
                    <h3 class="font-bold text-gray-800 mb-4">Informasi</h3>
                    <p><span class="text-gray-500">Tanggal Kirim:</span> <span class="font-semibold"><?= date('d F Y', strtotime($pengiriman['tanggal_kirim'])) ?></span></p>
                    <p><span class="text-gray-500">Rute:</span> <span class="font-semibold"><?= $pengiriman['rute'] ?></span></p>
                    <p><span class="text-gray-500">Kurir:</span> <span class="font-semibold"><?= $pengiriman['nama_kurir'] ?? 'Belum ditentukan' ?></span></p>
                </div>
            </div>

            <!-- Barang -->
            <div class="border border-gray-200 rounded-lg p-6">
                <h3 class="font-bold text-gray-800 mb-4">Detail Barang</h3>
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left text-sm font-medium text-gray-500">Nama Barang</th>
                            <th class="px-4 py-2 text-left text-sm font-medium text-gray-500">Berat</th>
                            <th class="px-4 py-2 text-left text-sm font-medium text-gray-500">Deskripsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($barang as $b): ?>
                            <tr class="border-t">
                                <td class="px-4 py-3"><?= $b['nama_barang'] ?></td>
                                <td class="px-4 py-3"><?= $b['berat'] ?> kg</td>
                                <td class="px-4 py-3"><?= $b['deskripsi'] ?? '-' ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->include('templates/admin_footer') ?>
