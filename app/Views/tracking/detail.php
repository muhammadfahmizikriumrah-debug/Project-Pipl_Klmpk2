<?= $this->include('templates/header') ?>

<div class="min-h-screen bg-gradient-to-br from-purple-50 to-blue-50 py-12 px-4">
    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-lg shadow-xl p-8">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-gray-800 mb-2">Detail Tracking Pengiriman</h1>
                <p class="text-gray-600">Pantau status pengiriman barang Anda</p>
            </div>

            <!-- Kode Pengiriman -->
            <div class="bg-gradient-to-r from-purple-600 to-blue-600 rounded-lg p-6 text-white mb-8">
                <p class="text-sm mb-1">Kode Penerimaan</p>
                <h2 class="text-3xl font-bold"><?= $pengiriman['kode_penerimaan'] ?></h2>
            </div>

            <!-- Status Timeline -->
            <div class="mb-8">
                <h3 class="text-xl font-bold text-gray-800 mb-4">Status Pengiriman</h3>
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
                            <div class="w-10 h-10 rounded-full flex items-center justify-center <?= $isActive ? 'bg-purple-600' : 'bg-gray-300' ?>">
                                <?php if ($isActive): ?>
                                    <i class="fas fa-check text-white"></i>
                                <?php else: ?>
                                    <i class="fas fa-circle text-white text-xs"></i>
                                <?php endif; ?>
                            </div>
                            <div class="ml-4 flex-1">
                                <p class="font-semibold <?= $isCurrent ? 'text-purple-600' : ($isActive ? 'text-gray-800' : 'text-gray-400') ?>">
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
                        <i class="fas fa-user-circle mr-2 text-purple-600"></i>
                        Pengirim
                    </h3>
                    <p><span class="text-gray-500">Nama:</span> <span class="font-semibold"><?= $pengiriman['nama_pengirim'] ?></span></p>
                    <p><span class="text-gray-500">No. HP:</span> <span class="font-semibold"><?= $pengiriman['no_hp_pengirim'] ?></span></p>
                </div>

                <div class="border border-gray-200 rounded-lg p-6">
                    <h3 class="font-bold text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-user mr-2 text-purple-600"></i>
                        Penerima
                    </h3>
                    <p><span class="text-gray-500">Nama:</span> <span class="font-semibold"><?= $pengiriman['nama_penerima'] ?></span></p>
                    <p><span class="text-gray-500">No. HP:</span> <span class="font-semibold"><?= $pengiriman['no_hp_penerima'] ?></span></p>
                    <p class="mt-2"><span class="text-gray-500">Alamat:</span> <span class="font-semibold"><?= $pengiriman['alamat_penerima'] ?></span></p>
                </div>
            </div>

            <!-- Info Pengiriman -->
            <div class="border border-gray-200 rounded-lg p-6 mb-8">
                <h3 class="font-bold text-gray-800 mb-4">Informasi Pengiriman</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <p class="text-gray-500 text-sm">Tanggal Kirim</p>
                        <p class="font-semibold"><?= date('d F Y', strtotime($pengiriman['tanggal_kirim'])) ?></p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Rute</p>
                        <p class="font-semibold"><?= $pengiriman['rute'] ?></p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Kurir</p>
                        <p class="font-semibold"><?= $pengiriman['nama_kurir'] ?? 'Belum ditentukan' ?></p>
                    </div>
                </div>
            </div>

            <!-- Detail Barang -->
            <div class="border border-gray-200 rounded-lg p-6 mb-8">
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

            <div class="text-center">
                <a href="/" class="text-purple-600 hover:text-purple-800 font-semibold">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
</div>

<?= $this->include('templates/footer') ?>
