<?= $this->include('templates/kurir_header') ?>

<div class="p-8">
    <div class="mb-8">
        <h2 class="text-3xl font-bold text-gray-800">Kelola Pengiriman</h2>
        <p class="text-gray-600">Ambil dan kelola pengiriman barang</p>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 alert-dismiss">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 alert-dismiss">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <!-- Pengiriman Tersedia -->
    <div class="bg-white rounded-lg shadow-md mb-8">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-xl font-bold text-gray-800 flex items-center">
                <i class="fas fa-list mr-2 text-green-600"></i>
                Pengiriman Tersedia
            </h3>
            <p class="text-sm text-gray-600">Pengiriman yang belum diambil kurir</p>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kode</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pengirim</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Penerima</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Rute</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Biaya</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php if (empty($pengiriman_tersedia)): ?>
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                <i class="fas fa-inbox text-4xl mb-2"></i>
                                <p>Tidak ada pengiriman tersedia</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($pengiriman_tersedia as $p): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm font-medium text-green-600"><?= $p['kode_penerimaan'] ?></td>
                                <td class="px-6 py-4 text-sm text-gray-600"><?= $p['nama_pengirim'] ?></td>
                                <td class="px-6 py-4 text-sm text-gray-600"><?= $p['nama_penerima'] ?></td>
                                <td class="px-6 py-4 text-sm text-gray-600"><?= $p['rute'] ?></td>
                                <td class="px-6 py-4 text-sm text-green-600 font-semibold">Rp <?= number_format($p['total_biaya'], 0, ',', '.') ?></td>
                                <td class="px-6 py-4 text-sm">
                                    <form action="/kurir/pengiriman/ambil/<?= $p['id_pengiriman'] ?>" method="POST" class="inline">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700" onclick="return confirm('Yakin ingin mengambil pengiriman ini?')">
                                            <i class="fas fa-hand-paper mr-1"></i>Ambil
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pengiriman Saya -->
    <div class="bg-white rounded-lg shadow-md">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-xl font-bold text-gray-800 flex items-center">
                <i class="fas fa-truck mr-2 text-green-600"></i>
                Pengiriman Saya
            </h3>
            <p class="text-sm text-gray-600">Pengiriman yang sudah Anda ambil</p>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kode</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pengirim</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Penerima</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Rute</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php if (empty($pengiriman_kurir)): ?>
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                <i class="fas fa-inbox text-4xl mb-2"></i>
                                <p>Belum ada pengiriman yang diambil</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($pengiriman_kurir as $p): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm font-medium text-green-600"><?= $p['kode_penerimaan'] ?></td>
                                <td class="px-6 py-4 text-sm text-gray-600"><?= $p['nama_pengirim'] ?></td>
                                <td class="px-6 py-4 text-sm text-gray-600"><?= $p['nama_penerima'] ?></td>
                                <td class="px-6 py-4 text-sm text-gray-600"><?= $p['rute'] ?></td>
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
                                <td class="px-6 py-4 text-sm">
                                    <?php if ($p['status'] != 'selesai'): ?>
                                        <form action="/kurir/pengiriman/update-status" method="POST" class="inline">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="id_pengiriman" value="<?= $p['id_pengiriman'] ?>">
                                            <select name="status" onchange="this.form.submit()" class="text-xs border border-gray-300 rounded px-2 py-1">
                                                <option value="">Update Status</option>
                                                <option value="sampai">Sampai Tujuan</option>
                                                <option value="selesai">Selesai</option>
                                            </select>
                                        </form>
                                    <?php else: ?>
                                        <span class="text-green-600"><i class="fas fa-check-circle"></i> Selesai</span>
                                    <?php endif; ?>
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
