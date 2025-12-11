<?= $this->include('templates/pengirim_header') ?>

<div class="p-8">
    <div class="mb-8">
        <a href="/pengirim/dashboard" class="text-blue-600 hover:text-blue-800 mb-4 inline-block">
            <i class="fas fa-arrow-left mr-2"></i>Kembali
        </a>
        <h2 class="text-3xl font-bold text-gray-800">Buat Pengiriman Baru</h2>
        <p class="text-gray-600">Isi form di bawah untuk membuat pengiriman baru</p>
    </div>

    <?php if (session()->getFlashdata('errors')): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul class="list-disc list-inside">
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="bg-white rounded-lg shadow-md p-8">
        <form action="/pengirim/pengiriman/simpan" method="POST">
            <?= csrf_field() ?>
            
            <!-- Data Penerima -->
            <div class="mb-8">
                <h3 class="text-xl font-bold text-gray-800 mb-4 pb-2 border-b">Data Penerima</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Nama Penerima</label>
                        <input type="text" name="nama_penerima" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" value="<?= old('nama_penerima') ?>" required>
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">No. HP Penerima</label>
                        <input type="tel" name="no_hp_penerima" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" value="<?= old('no_hp_penerima') ?>" placeholder="081234567890" required>
                    </div>
                </div>

                <div class="mt-4">
                    <label class="block text-gray-700 font-semibold mb-2">Alamat Penerima</label>
                    <textarea name="alamat_penerima" rows="3" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" required><?= old('alamat_penerima') ?></textarea>
                </div>
            </div>

            <!-- Data Pengiriman -->
            <div class="mb-8">
                <h3 class="text-xl font-bold text-gray-800 mb-4 pb-2 border-b">Data Pengiriman</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Tanggal Kirim</label>
                        <input type="date" name="tanggal_kirim" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" value="<?= old('tanggal_kirim') ?? date('Y-m-d') ?>" required>
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Rute Pengiriman</label>
                        <input type="text" name="rute" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" value="<?= old('rute') ?>" placeholder="Contoh: Tanjung Pinang - Batam" required>
                    </div>
                </div>
            </div>

            <!-- Data Barang -->
            <div class="mb-8">
                <h3 class="text-xl font-bold text-gray-800 mb-4 pb-2 border-b">Data Barang</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Nama Barang</label>
                        <input type="text" name="nama_barang" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" value="<?= old('nama_barang') ?>" required>
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Berat (kg)</label>
                        <input type="number" step="0.01" name="berat" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" value="<?= old('berat') ?>" required>
                    </div>
                </div>

                <div class="mt-4">
                    <label class="block text-gray-700 font-semibold mb-2">Deskripsi Barang (Opsional)</label>
                    <textarea name="deskripsi" rows="3" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"><?= old('deskripsi') ?></textarea>
                </div>
            </div>

            <!-- Biaya -->
            <div class="mb-8">
                <h3 class="text-xl font-bold text-gray-800 mb-4 pb-2 border-b">Biaya Pengiriman</h3>
                
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Total Biaya (Rp)</label>
                    <input type="number" name="total_biaya" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" value="<?= old('total_biaya') ?>" placeholder="50000" required>
                    <p class="text-sm text-gray-500 mt-1">Masukkan total biaya pengiriman dalam rupiah</p>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex gap-4">
                <button type="submit" class="flex-1 bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
                    <i class="fas fa-paper-plane mr-2"></i>Buat Pengiriman
                </button>
                <a href="/pengirim/dashboard" class="flex-1 bg-gray-300 text-gray-700 py-3 rounded-lg font-semibold hover:bg-gray-400 transition text-center">
                    <i class="fas fa-times mr-2"></i>Batal
                </a>
            </div>
        </form>
    </div>
</div>

<?= $this->include('templates/admin_footer') ?>
