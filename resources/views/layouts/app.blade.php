<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Kantin Sekolah</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Opsional: Tambahkan ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-gray-100">

    <!-- Navbar -->
    <nav class="bg-blue-700 text-white p-4 shadow-md">
        <div class="container mx-auto flex justify-between items-center">
            <div class="text-xl font-bold">
                @if(session('user_role') == 'admin')
                    Admin Kantin
                @elseif(session('user_role') == 'kasir1')
                    Stand Minuman
                @elseif(session('user_role') == 'kasir2')
                    Stand Makanan
                @endif
            </div>

            <div class="flex items-center space-x-4">
                <span>Halo, {{ session('user_nama') }}</span>
                <a href="{{ route('logout') }}" 
                   class="bg-red-600 hover:bg-red-700 px-3 py-1 rounded text-sm"
                   onclick="return confirm('Yakin ingin logout?')">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <!-- Sidebar & Konten -->
    <div class="container mx-auto mt-6 flex">
        <!-- Sidebar Menu -->
        <div class="w-1/4 pr-4">
            <div class="bg-white rounded shadow p-4">
                <h3 class="font-bold text-lg mb-4 text-gray-700">Menu</h3>
                <ul class="space-y-2">
                    @if(session('user_role') == 'admin')
                        <li><a href="{{ route('admin.dashboard') }}" class="block py-2 px-4 rounded hover:bg-gray-200">Dashboard</a></li>
                        <li><a href="{{ route('admin.karyawan.index') }}" class="block py-2 px-4 rounded hover:bg-gray-200">Kelola Karyawan</a></li>
                        <li><a href="{{ route('admin.supplier.index') }}" class="block py-2 px-4 rounded hover:bg-gray-200">Kelola Supplier</a></li>
                        <li><a href="{{ route('admin.barang.index') }}" class="block py-2 px-4 rounded hover:bg-gray-200">Kelola Barang</a></li>
                        <!--  <li><a href="" class="block py-2 px-4 rounded hover:bg-gray-200">Lihat Semua Transaksi</a></li> -->
                    @elseif(session('user_role') == 'kasir1')
                        <li><a href="{{ route('kasir1.dashboard') }}" class="block py-2 px-4 rounded hover:bg-gray-200">Dashboard</a></li>
                        <!-- <li><a href="" class="block py-2 px-4 rounded hover:bg-gray-200">Data Minuman</a></li>
                        <li><a href="" class="block py-2 px-4 rounded hover:bg-gray-200">Buat Transaksi</a></li>
                        <li><a href="" class="block py-2 px-4 rounded hover:bg-gray-200">Laporan Harian</a></li>
                        <li><a href="" class="block py-2 px-4 rounded hover:bg-gray-200">Laporan Bulanan</a></li> -->
                    @elseif(session('user_role') == 'kasir2')
                        <li><a href="{{ route('kasir2.dashboard') }}" class="block py-2 px-4 rounded hover:bg-gray-200">Dashboard</a></li>
                        <!-- <li><a href="" class="block py-2 px-4 rounded hover:bg-gray-200">Laporan Harian</a></li> -->
                    @endif
                </ul>
            </div>
        </div>

        <!-- Konten Utama -->
        <div class="w-3/4">
            @if(session('success'))
                <div class="bg-green-100 text-green-700 p-3 rounded mb-4">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="bg-red-100 text-red-700 p-3 rounded mb-4">{{ session('error') }}</div>
            @endif

            @yield('content')
        </div>
    </div>

</body>
</html>