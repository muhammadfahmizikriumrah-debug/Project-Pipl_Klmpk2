<?= $this->include('templates/admin_header') ?>

<div class="p-8">
    <div class="mb-8">
        <h2 class="text-3xl font-bold text-gray-800">Dashboard Admin</h2>
        <p class="text-gray-600">Selamat datang di sistem pengiriman barang Tanjung Pinang</p>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 alert-dismiss">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Pengiriman</p>
                    <h3 class="text-3xl font-bold text-gray-800"><?= $total_pengiriman ?></h3>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-box text-2xl text-blue-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Pending</p>
                    <h3 class="text-3xl font-bold text-yellow-600"><?= $pengiriman_pending ?></h3>
                </div>
                <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-clock text-2xl text-yellow-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Dalam Proses</p>
                    <h3 class="text-3xl font-bold text-purple-600"><?= $pengiriman_proses ?></h3>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-truck text-2xl text-purple-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Selesai</p>
                    <h3 class="text-3xl font-bold text-green-600"><?= $pengiriman_selesai ?></h3>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-check-circle text-2xl text-green-600"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Stats -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h4 class="font-semibold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-users mr-2 text-purple-600"></i>
                Total Pengirim Terdaftar
            </h4>
            <p class="text-4xl font-bold text-gray-800"><?= $total_pengirim ?></p>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <h4 class="font-semibold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-truck mr-2 text-purple-600"></i>
                Total Kurir Aktif
            </h4>
            <p class="text-4xl font-bold text-gray-800"><?= $total_kurir ?></p>
        </div>
    </div>

    <!-- Recent Shipments -->
    <div class="bg-white rounded-lg shadow-md">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-xl font-bold text-gray-800">Pengiriman Terbaru</h3>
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
                    <?php foreach (array_slice($pengiriman_terbaru, 0, 10) as $p): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm font-medium text-gray-900"><?= $p['kode_penerimaan'] ?></td>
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
                                <span class="px-2 py-1 text-xs font-semibold rounded-full <?= $statusColors[$p['status']] ?? 'bg-gray-100 text-gray-800' ?>">
                                    <?= ucfirst($p['status']) ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <a href="/admin/pengiriman/detail/<?= $p['id_pengiriman'] ?>" class="text-purple-600 hover:text-purple-800">
                                    <i class="fas fa-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->include('templates/admin_footer') ?>
