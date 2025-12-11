<?= $this->include('templates/header') ?>

<!-- Hero Section -->
<div class="gradient-bg min-h-screen flex items-center">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto text-center text-white">
            <h1 class="text-5xl font-bold mb-6">
                <i class="fas fa-ship mr-3"></i>
                Sistem Pengiriman Barang Antar Pulau
            </h1>
            <p class="text-xl mb-8 text-gray-100">
                Tanjung Pinang - Layanan pengiriman barang yang cepat, aman, dan terpercaya untuk seluruh kepulauan
            </p>
            
            <!-- Quick Tracking -->
            <div class="bg-white rounded-lg p-6 shadow-xl mb-8">
                <h3 class="text-gray-800 text-lg font-semibold mb-4">Lacak Pengiriman Anda</h3>
                <form action="/tracking/cari" method="POST" class="flex gap-3">
                    <?= csrf_field() ?>
                    <input 
                        type="text" 
                        name="kode_penerimaan" 
                        placeholder="Masukkan kode penerimaan"
                        class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent text-gray-800"
                        required
                    >
                    <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white px-8 py-3 rounded-lg font-semibold transition">
                        <i class="fas fa-search mr-2"></i>Lacak
                    </button>
                </form>
            </div>

            <!-- Action Buttons -->
            <div class="flex gap-4 justify-center flex-wrap">
                <a href="/auth/login" class="bg-white text-purple-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition shadow-lg">
                    <i class="fas fa-sign-in-alt mr-2"></i>Login
                </a>
                <a href="/auth/register" class="bg-purple-500 text-white px-8 py-3 rounded-lg font-semibold hover:bg-purple-600 transition shadow-lg">
                    <i class="fas fa-user-plus mr-2"></i>Daftar Sekarang
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Features Section -->
<div class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-12 text-gray-800">Keunggulan Layanan Kami</h2>
        
        <div class="grid md:grid-cols-3 gap-8 max-w-5xl mx-auto">
            <div class="text-center p-6">
                <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-shipping-fast text-3xl text-purple-600"></i>
                </div>
                <h3 class="font-semibold text-xl mb-3 text-gray-800">Pengiriman Cepat</h3>
                <p class="text-gray-600">Layanan pengiriman antar pulau dengan waktu tempuh yang efisien</p>
            </div>
            
            <div class="text-center p-6">
                <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-shield-alt text-3xl text-purple-600"></i>
                </div>
                <h3 class="font-semibold text-xl mb-3 text-gray-800">Aman & Terpercaya</h3>
                <p class="text-gray-600">Barang Anda dijamin aman dengan asuransi pengiriman</p>
            </div>
            
            <div class="text-center p-6">
                <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-map-marked-alt text-3xl text-purple-600"></i>
                </div>
                <h3 class="font-semibold text-xl mb-3 text-gray-800">Tracking Real-time</h3>
                <p class="text-gray-600">Pantau posisi barang Anda secara real-time dengan sistem tracking</p>
            </div>
        </div>
    </div>
</div>

<!-- Footer -->
<footer class="bg-gray-800 text-white py-8">
    <div class="container mx-auto px-4 text-center">
        <p>&copy; 2025 Sistem Pengiriman Barang Tanjung Pinang. All rights reserved.</p>
        <div class="mt-4">
            <i class="fas fa-phone mr-2"></i> 0812-3456-7890 | 
            <i class="fas fa-envelope ml-4 mr-2"></i> info@pengiriman-tp.com
        </div>
    </div>
</footer>

<?= $this->include('templates/footer') ?>
