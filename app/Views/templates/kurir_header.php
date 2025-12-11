<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Dashboard Kurir') ?></title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        * {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-gradient-to-b from-green-800 to-green-900 text-white flex flex-col">
            <div class="p-6">
                <h1 class="text-2xl font-bold flex items-center">
                    <i class="fas fa-truck mr-2"></i>
                    Kurir
                </h1>
                <p class="text-green-200 text-sm mt-1">Tanjung Pinang</p>
            </div>
            
            <nav class="flex-1 px-4">
                <a href="/kurir/dashboard" class="flex items-center px-4 py-3 mb-2 rounded-lg hover:bg-green-700 transition <?= uri_string() == 'kurir/dashboard' ? 'bg-green-700' : '' ?>">
                    <i class="fas fa-home mr-3"></i>
                    Dashboard
                </a>
                <a href="/kurir/pengiriman" class="flex items-center px-4 py-3 mb-2 rounded-lg hover:bg-green-700 transition <?= strpos(uri_string(), 'kurir/pengiriman') !== false ? 'bg-green-700' : '' ?>">
                    <i class="fas fa-box mr-3"></i>
                    Pengiriman
                </a>
                <a href="/kurir/riwayat" class="flex items-center px-4 py-3 mb-2 rounded-lg hover:bg-green-700 transition <?= strpos(uri_string(), 'kurir/riwayat') !== false ? 'bg-green-700' : '' ?>">
                    <i class="fas fa-history mr-3"></i>
                    Riwayat
                </a>
            </nav>
            
            <div class="p-4 border-t border-green-700">
                <div class="flex items-center mb-3">
                    <div class="w-10 h-10 bg-green-600 rounded-full flex items-center justify-center">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="ml-3">
                        <p class="font-semibold"><?= session()->get('nama') ?></p>
                        <p class="text-sm text-green-200">Kurir</p>
                    </div>
                </div>
                <a href="/auth/logout" class="flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 rounded-lg transition">
                    <i class="fas fa-sign-out-alt mr-2"></i>
                    Logout
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto">
