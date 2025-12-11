<?= $this->include('templates/admin_header') ?>

<div class="p-8">
    <div class="mb-8">
        <a href="/admin/pengiriman" class="text-purple-600 hover:text-purple-800 mb-4 inline-block">
            <i class="fas fa-arrow-left mr-2"></i>Kembali
        </a>
        <h2 class="text-3xl font-bold text-gray-800">Detail Pengiriman</h2>
        <p class="text-gray-600">Informasi lengkap pengiriman</p>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 alert-dismiss">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Info -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-4">Informasi Pengiriman</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-500">Kode Penerimaan</p>
                        <p class="font-semibold text-lg text-purple-600"><?= $pengiriman['kode_penerimaan'] ?></p>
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

            <!-- Pengirim Info -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-4">Data Pengirim</h3>
                <div class="space-y-2">
                    <p><span class="text-gray-500">Nama:</span> <span class="font-semibold"><?= $pengiriman['nama_pengirim'] ?></span></p>
                    <p><span class="text-gray-500">No. HP:</span> <span class="font-semibold"><?= $pengiriman['no_hp_pengirim'] ?></span></p>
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
                <span class="px-4 py-2 text-sm font-semibold rounded-full <?= $statusColors[$pengiriman['status']] ?> inline-block">
                    <?= ucfirst($pengiriman['status']) ?>
                </span>

                <form action="/admin/pengiriman/update-status" method="POST" class="mt-4">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id_pengiriman" value="<?= $pengiriman['id_pengiriman'] ?>">
                    
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Update Status</label>
                    <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg mb-3">
                        <option value="pending" <?= $pengiriman['status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                        <option value="diproses" <?= $pengiriman['status'] == 'diproses' ? 'selected' : '' ?>>Diproses</option>
                        <option value="dikirim" <?= $pengiriman['status'] == 'dikirim' ? 'selected' : '' ?>>Dikirim</option>
                        <option value="sampai" <?= $pengiriman['status'] == 'sampai' ? 'selected' : '' ?>>Sampai</option>
                        <option value="selesai" <?= $pengiriman['status'] == 'selesai' ? 'selected' : '' ?>>Selesai</option>
                    </select>

                    <label class="block text-sm font-semibold text-gray-700 mb-2">Pilih Kurir</label>
                    <select name="id_kurir" class="w-full px-4 py-2 border border-gray-300 rounded-lg mb-3">
                        <option value="">-- Pilih Kurir --</option>
                        <?php foreach ($kurir as $k): ?>
                            <option value="<?= $k['id_kurir'] ?>" <?= $pengiriman['id_kurir'] == $k['id_kurir'] ? 'selected' : '' ?>>
                                <?= $k['nama_kurir'] ?> (<?= $k['wilayah'] ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <button type="submit" class="w-full bg-purple-600 text-white py-2 rounded-lg hover:bg-purple-700">
                        Update Status
                    </button>
                </form>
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
