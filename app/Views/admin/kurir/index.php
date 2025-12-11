<?= $this->include('templates/admin_header') ?>

<div class="p-8">
    <div class="mb-8">
        <h2 class="text-3xl font-bold text-gray-800">Kelola Kurir</h2>
        <p class="text-gray-600">Manajemen data kurir pengiriman</p>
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

    <?php if (session()->getFlashdata('errors')): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul class="list-disc list-inside">
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="bg-white rounded-lg shadow-md mb-6">
        <div class="p-6 border-b border-gray-200">
            <button onclick="document.getElementById('modalTambah').classList.remove('hidden')" class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700">
                <i class="fas fa-plus mr-2"></i>Tambah Kurir
            </button>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama Kurir</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No. HP</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Wilayah</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Username</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php foreach ($kurir as $index => $k): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm text-gray-900"><?= $index + 1 ?></td>
                            <td class="px-6 py-4 text-sm font-medium text-gray-900"><?= $k['nama_kurir'] ?></td>
                            <td class="px-6 py-4 text-sm text-gray-600"><?= $k['no_hp'] ?></td>
                            <td class="px-6 py-4 text-sm text-gray-600"><?= $k['wilayah'] ?></td>
                            <td class="px-6 py-4 text-sm text-gray-600"><?= $k['username'] ?></td>
                            <td class="px-6 py-4 text-sm space-x-2">
                                <button onclick="editKurir(<?= htmlspecialchars(json_encode($k)) ?>)" class="text-blue-600 hover:text-blue-800">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <form action="/admin/kurir/delete/<?= $k['id_kurir'] ?>" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus kurir ini?')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="text-red-600 hover:text-red-800">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah -->
<div id="modalTambah" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-8 max-w-md w-full mx-4">
        <h3 class="text-2xl font-bold mb-4">Tambah Kurir Baru</h3>
        <form action="/admin/kurir/add" method="POST">
            <?= csrf_field() ?>
            
            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Nama Kurir</label>
                <input type="text" name="nama_kurir" class="w-full px-4 py-2 border border-gray-300 rounded-lg" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">No. HP</label>
                <input type="tel" name="no_hp" class="w-full px-4 py-2 border border-gray-300 rounded-lg" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Wilayah</label>
                <input type="text" name="wilayah" class="w-full px-4 py-2 border border-gray-300 rounded-lg" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Username</label>
                <input type="text" name="username" class="w-full px-4 py-2 border border-gray-300 rounded-lg" required>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-semibold mb-2">Password</label>
                <input type="password" name="password" class="w-full px-4 py-2 border border-gray-300 rounded-lg" required>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="flex-1 bg-purple-600 text-white py-2 rounded-lg hover:bg-purple-700">
                    Simpan
                </button>
                <button type="button" onclick="document.getElementById('modalTambah').classList.add('hidden')" class="flex-1 bg-gray-300 text-gray-700 py-2 rounded-lg hover:bg-gray-400">
                    Batal
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit -->
<div id="modalEdit" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-8 max-w-md w-full mx-4">
        <h3 class="text-2xl font-bold mb-4">Edit Kurir</h3>
        <form id="formEdit" method="POST">
            <?= csrf_field() ?>
            
            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Nama Kurir</label>
                <input type="text" name="nama_kurir" id="edit_nama_kurir" class="w-full px-4 py-2 border border-gray-300 rounded-lg" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">No. HP</label>
                <input type="tel" name="no_hp" id="edit_no_hp" class="w-full px-4 py-2 border border-gray-300 rounded-lg" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Wilayah</label>
                <input type="text" name="wilayah" id="edit_wilayah" class="w-full px-4 py-2 border border-gray-300 rounded-lg" required>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-semibold mb-2">Password (kosongkan jika tidak diubah)</label>
                <input type="password" name="password" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
            </div>

            <div class="flex gap-2">
                <button type="submit" class="flex-1 bg-purple-600 text-white py-2 rounded-lg hover:bg-purple-700">
                    Update
                </button>
                <button type="button" onclick="document.getElementById('modalEdit').classList.add('hidden')" class="flex-1 bg-gray-300 text-gray-700 py-2 rounded-lg hover:bg-gray-400">
                    Batal
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function editKurir(data) {
    document.getElementById('formEdit').action = '/admin/kurir/edit/' + data.id_kurir;
    document.getElementById('edit_nama_kurir').value = data.nama_kurir;
    document.getElementById('edit_no_hp').value = data.no_hp;
    document.getElementById('edit_wilayah').value = data.wilayah;
    document.getElementById('modalEdit').classList.remove('hidden');
}
</script>

<?= $this->include('templates/admin_footer') ?>
