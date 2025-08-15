<main class="p-6">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Selamat Datang Kembali, {{ Auth::user()->name }}!</h2>
        <p class="text-gray-600">Berikut adalah ringkasan aktivitas di website Anda.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        <div class="bg-white rounded-lg shadow p-6 transform hover:-translate-y-1 transition-transform duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 uppercase text-sm font-semibold tracking-wider">Total Gambar</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-2">1,250</h3>
                </div>
                <div class="bg-accent/10 p-4 rounded-full">
                    <i class="fas fa-images text-accent text-2xl"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-6 transform hover:-translate-y-1 transition-transform duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 uppercase text-sm font-semibold tracking-wider">Jumlah Kategori</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-2">12</h3>
                </div>
                <div class="bg-blue-500/10 p-4 rounded-full">
                    <i class="fas fa-tags text-blue-500 text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 transform hover:-translate-y-1 transition-transform duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 uppercase text-sm font-semibold tracking-wider">Menunggu Persetujuan</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-2">5</h3>
                </div>
                <div class="bg-yellow-500/10 p-4 rounded-full">
                    <i class="fas fa-clock text-yellow-500 text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 transform hover:-translate-y-1 transition-transform duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 uppercase text-sm font-semibold tracking-wider">Pengunjung Hari Ini</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-2">2,430</h3>
                </div>
                <div class="bg-green-500/10 p-4 rounded-full">
                    <i class="fas fa-users text-green-500 text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-1 bg-white p-6 rounded-lg shadow">
            <h3 class="text-xl font-semibold text-gray-800 mb-4">Aksi Cepat</h3>
            <div class="space-y-4">
                <a href="#" class="block w-full text-center px-4 py-3 bg-accent text-white rounded-lg font-semibold hover:bg-pink-700 transition duration-300">
                    <i class="fas fa-plus-circle mr-2"></i>Tambah Gambar Baru
                </a>
                <a href="#" class="block w-full text-center px-4 py-3 bg-gray-200 text-gray-800 rounded-lg font-semibold hover:bg-gray-300 transition duration-300">
                    Kelola Kategori
                </a>
            </div>
        </div>

        <div class="lg:col-span-2 bg-white p-6 rounded-lg shadow">
            <h3 class="text-xl font-semibold text-gray-800 mb-4">Gambar Terbaru</h3>
            <div class="space-y-4">
                <div class="flex items-center space-x-4">
                    <img src="https://placehold.co/100x100/eeeeee/cccccc?text=Gambar" alt="Gambar" class="w-16 h-16 rounded-lg object-cover">
                    <div class="flex-1">
                        <p class="font-semibold text-gray-800">Peresmian Gedung Baru</p>
                        <p class="text-sm text-gray-500">diupload 10 menit yang lalu oleh <span class="font-medium text-accent">Admin</span></p>
                    </div>
                    <a href="#" class="text-gray-400 hover:text-accent"><i class="fas fa-eye"></i></a>
                </div>
                <div class="flex items-center space-x-4">
                    <img src="https://placehold.co/100x100/eeeeee/cccccc?text=Gambar" alt="Gambar" class="w-16 h-16 rounded-lg object-cover">
                    <div class="flex-1">
                        <p class="font-semibold text-gray-800">Kegiatan Bakti Sosial 2025</p>
                        <p class="text-sm text-gray-500">diupload 2 jam yang lalu oleh <span class="font-medium text-accent">Admin</span></p>
                    </div>
                    <a href="#" class="text-gray-400 hover:text-accent"><i class="fas fa-eye"></i></a>
                </div>
                <div class="flex items-center space-x-4">
                    <img src="https://placehold.co/100x100/eeeeee/cccccc?text=Gambar" alt="Gambar" class="w-16 h-16 rounded-lg object-cover">
                    <div class="flex-1">
                        <p class="font-semibold text-gray-800">Workshop Kesehatan Digital</p>
                        <p class="text-sm text-gray-500">diupload 1 hari yang lalu oleh <span class="font-medium text-accent">Jane Doe</span></p>
                    </div>
                    <a href="#" class="text-gray-400 hover:text-accent"><i class="fas fa-eye"></i></a>
                </div>
            </div>
        </div>
    </div>
</main>