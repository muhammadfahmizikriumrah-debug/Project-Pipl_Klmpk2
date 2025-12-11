<?= $this->include('templates/header') ?>

<div class="min-h-screen gradient-bg flex items-center justify-center py-12 px-4">
    <div class="max-w-2xl w-full">
        <div class="bg-white rounded-lg shadow-xl p-8">
            <div class="text-center mb-8">
                <i class="fas fa-user-plus text-5xl text-purple-600 mb-4"></i>
                <h2 class="text-3xl font-bold text-gray-800">Registrasi Pengirim</h2>
                <p class="text-gray-600 mt-2">Daftarkan diri Anda untuk menggunakan layanan pengiriman</p>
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

            <form action="/auth/register" method="POST">
                <?= csrf_field() ?>
                
                <div class="grid md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Nama Lengkap</label>
                        <input 
                            type="text" 
                            name="nama" 
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                            value="<?= old('nama') ?>"
                            required
                        >
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">No. Identitas (KTP/SIM)</label>
                        <input 
                            type="text" 
                            name="no_identitas" 
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                            value="<?= old('no_identitas') ?>"
                            required
                        >
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">Alamat</label>
                    <textarea 
                        name="alamat" 
                        rows="3"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                        required
                    ><?= old('alamat') ?></textarea>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">No. HP</label>
                    <input 
                        type="tel" 
                        name="no_hp" 
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                        value="<?= old('no_hp') ?>"
                        placeholder="Contoh: 081234567890"
                        required
                    >
                </div>

                <div class="grid md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Username</label>
                        <input 
                            type="text" 
                            name="username" 
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                            value="<?= old('username') ?>"
                            required
                        >
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-4 mb-6">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Password</label>
                        <input 
                            type="password" 
                            name="password" 
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                            required
                        >
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Konfirmasi Password</label>
                        <input 
                            type="password" 
                            name="password_confirm" 
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                            required
                        >
                    </div>
                </div>

                <button type="submit" class="w-full bg-purple-600 text-white py-3 rounded-lg font-semibold hover:bg-purple-700 transition">
                    <i class="fas fa-user-plus mr-2"></i>Daftar
                </button>

                <div class="mt-4 text-center">
                    <p class="text-gray-600">
                        Sudah punya akun? 
                        <a href="/auth/login" class="text-purple-600 hover:text-purple-700 font-semibold">Login Di Sini</a>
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
