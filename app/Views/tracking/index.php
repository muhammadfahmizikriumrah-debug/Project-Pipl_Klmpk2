<?= $this->include('templates/header') ?>

<div class="min-h-screen bg-gradient-to-br from-purple-50 to-blue-50 py-12 px-4">
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-lg shadow-xl p-8">
            <div class="text-center mb-8">
                <i class="fas fa-search-location text-5xl text-purple-600 mb-4"></i>
                <h1 class="text-3xl font-bold text-gray-800 mb-2">Tracking Pengiriman</h1>
                <p class="text-gray-600">Lacak status pengiriman barang Anda dengan kode penerimaan</p>
            </div>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <form action="/tracking/cari" method="POST" class="mb-6">
                <?= csrf_field() ?>
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">Kode Penerimaan</label>
                    <input 
                        type="text" 
                        name="kode_penerimaan" 
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                        placeholder="Contoh: TP20250107ABCD12"
                        required
                    >
                    <p class="text-sm text-gray-500 mt-2">
                        <i class="fas fa-info-circle mr-1"></i>
                        Masukkan kode penerimaan yang Anda terima saat membuat pengiriman
                    </p>
                </div>

                <button type="submit" class="w-full bg-gradient-to-r from-purple-600 to-blue-600 text-white py-3 rounded-lg font-semibold hover:shadow-lg transition">
                    <i class="fas fa-search mr-2"></i>Lacak Pengiriman
                </button>
            </form>

            <div class="border-t border-gray-200 pt-6">
                <div class="text-center">
                    <p class="text-gray-600 mb-4">Ingin mengirim barang?</p>
                    <div class="flex gap-3 justify-center">
                        <a href="/auth/login" class="text-purple-600 hover:text-purple-800 font-semibold">
                            <i class="fas fa-sign-in-alt mr-1"></i>Login
                        </a>
                        <span class="text-gray-400">|</span>
                        <a href="/auth/register" class="text-purple-600 hover:text-purple-800 font-semibold">
                            <i class="fas fa-user-plus mr-1"></i>Daftar
                        </a>
                    </div>
                </div>
            </div>

            <div class="mt-6 text-center">
                <a href="/" class="text-gray-600 hover:text-purple-600">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
</div>

<?= $this->include('templates/footer') ?>
