<?= $this->include('templates/header') ?>

<div class="min-h-screen gradient-bg flex items-center justify-center py-12 px-4">
    <div class="max-w-md w-full">
        <div class="bg-white rounded-lg shadow-xl p-8">
            <div class="text-center mb-8">
                <i class="fas fa-ship text-5xl text-purple-600 mb-4"></i>
                <h2 class="text-3xl font-bold text-gray-800">Login</h2>
                <p class="text-gray-600 mt-2">Sistem Pengiriman Barang Tanjung Pinang</p>
            </div>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 alert-dismiss">
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 alert-dismiss">
                    <?= session()->getFlashdata('success') ?>
                </div>
            <?php endif; ?>

            <form action="/auth/login" method="POST">
                <?= csrf_field() ?>
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">Tipe User</label>
                    <select name="user_type" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent" required>
                        <option value="">Pilih Tipe User</option>
                        <option value="admin">Admin</option>
                        <option value="pengirim">Pengirim</option>
                        <option value="kurir">Kurir</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">Username</label>
                    <input 
                        type="text" 
                        name="username" 
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                        value="<?= old('username') ?>"
                        required
                    >
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 font-semibold mb-2">Password</label>
                    <input 
                        type="password" 
                        name="password" 
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                        required
                    >
                </div>

                <button type="submit" class="w-full bg-purple-600 text-white py-3 rounded-lg font-semibold hover:bg-purple-700 transition">
                    <i class="fas fa-sign-in-alt mr-2"></i>Login
                </button>

                <div class="mt-4 text-center">
                    <p class="text-gray-600">
                        Belum punya akun? 
                        <a href="/auth/register" class="text-purple-600 hover:text-purple-700 font-semibold">Daftar Sekarang</a>
                    </p>
                </div>
            </form>

            <div class="mt-6 pt-6 border-t border-gray-200">
                <a href="/" class="text-gray-600 hover:text-purple-600 flex items-center justify-center">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
</div>

<?= $this->include('templates/footer') ?>
