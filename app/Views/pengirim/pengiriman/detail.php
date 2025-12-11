<?= $this->include('templates/pengirim_header') ?>

<div class="p-8">
    <div class="mb-8">
        <a href="/pengirim/pengiriman" class="text-blue-600 hover:text-blue-800 mb-4 inline-block">
            <i class="fas fa-arrow-left mr-2"></i>Kembali
        </a>
        <h2 class="text-3xl font-bold text-gray-800">Detail Pengiriman</h2>
        <p class="text-gray-600">Informasi lengkap pengiriman barang</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Info -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-4">Informasi Pengiriman</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-500">Kode Penerimaan</p>
                        <p class="font-semibold text-lg text-blue-600"><?= $pengiriman['kode_penerimaan'] ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Tanggal Kirim</p>
                        <p class="font-semibold"><?= date('d F Y', strtotime($pengiriman['tanggal_kirim'])) ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Rute Pengiriman</p>
                        <p class="font-semibold"><?= $pengiriman['rute'] ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Total Biaya</p>
                        <p class="font-semibold text-green-600">Rp <?= number_format($pengiriman['total_biaya'], 0, ',', '.') ?></p>
                    </div>
                </div>
            </div>

            <!-- Penerima Info -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-4">Data Penerima</h3>
                <div class="space-y-2">
                    <p><span class="text-gray-500">Nama:</span> <span class="font-semibold"><?= $pengiriman['nama_penerima'] ?></span></p>
                    <p><span class="text-gray-500">No. HP:</span> <span class="font-semibold"><?= $pengiriman['no_hp_penerima'] ?></span></p>
                    <p><span class="text-gray-500">Alamat:</span> <span class="font-semibold"><?= $pengiriman['alamat_penerima'] ?></span></p>
                </div>
            </div>

            <!-- Barang Info -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-4">Detail Barang</h3>
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left text-sm font-medium text-gray-500">Nama Barang</th>
                            <th class="px-4 py-2 text-left text-sm font-medium text-gray-500">Berat (kg)</th>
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

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Status -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-4">Status Pengiriman</h3>
                <?php
                $statusColors = [
                    'pending' => 'bg-yellow-100 text-yellow-800',
                    'diproses' => 'bg-blue-100 text-blue-800',
                    'dikirim' => 'bg-purple-100 text-purple-800',
                    'sampai' => 'bg-indigo-100 text-indigo-800',
                    'selesai' => 'bg-green-100 text-green-800',
                ];
                ?>
                <span class="px-4 py-2 text-sm font-semibold rounded-full <?= $statusColors[$pengiriman['status']] ?> inline-block mb-4">
                    <?= ucfirst($pengiriman['status']) ?>
                </span>

                <!-- Timeline -->
                <div class="mt-6 space-y-3">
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
                    ?>
                        <div class="flex items-center">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center <?= $isActive ? 'bg-blue-600' : 'bg-gray-300' ?>">
                                <?php if ($isActive): ?>
                                    <i class="fas fa-check text-white text-xs"></i>
                                <?php endif; ?>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-semibold <?= $isActive ? 'text-gray-800' : 'text-gray-400' ?>">
                                    <?= $statusLabels[$status] ?>
                                </p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Kurir Info -->
            <?php if ($pengiriman['nama_kurir']): ?>
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-4">Kurir</h3>
                    <p class="font-semibold"><?= $pengiriman['nama_kurir'] ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?= $this->include('templates/admin_footer') ?>
