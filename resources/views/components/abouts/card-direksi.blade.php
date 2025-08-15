<section class="pt-12 md:pt-12 md:pb-32">
    <div class="container mx-auto px-4">

        <!-- Judul -->
        <div class="text-center mb-16 md:mb-64">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800">
                Jajaran Direksi
            </h2>
        </div>

        <!-- Kontainer untuk semua kartu profil -->
        <!-- Menggunakan items-center dan menambah gap -->
        <div class="flex flex-wrap justify-center items-center gap-y-16 md:gap-x-16">

            <!-- Kartu Wakil Direktur Pendidikan dan Pelayanan -->
            <div class="w-full max-w-xs sm:w-72 text-center order-2 md:order-1">
                <div class="bg-white rounded-md shadow-lg overflow-hidden">
                    <img src="{{ asset('img-direksi/andin.jpg') }}" alt="Foto drg. Prima Agusmawanti, Sp.KgA"
                        class="w-full h-80 object-cover shadow-[0_8px_10px_-4px_rgba(0,0,0,0.3)]"
                        onerror="this.onerror=null;this.src='https://placehold.co/400x500/f1f5f9/475569?text=Gagal+Muat';" />

                    <div class="p-5">
                        <h3 class="text-lg font-bold text-gray-900 leading-tight">drg. Andina Rizkia Putri Kusuma, Sp.Kg
                        </h3>
                        <p class="text-sm text-gray-500 mt-2">Wakil Direktur Pendidikan dan Pelayanan</p>
                    </div>
                </div>
            </div>

            <!-- Kartu Direktur Utama (di tengah dan diangkat) -->
            <div class="w-full max-w-xs sm:w-72 text-center order-1 md:order-2 md:-translate-y-52 z-10">
                <div class="bg-white rounded-md shadow-2xl overflow-hidden">
                    <img src="{{ asset('img-direksi/kusuma.jpg') }}" alt="Foto drg. Prima Agusmawanti, Sp.KgA"
                        class="w-full h-80 object-cover shadow-[0_8px_10px_-4px_rgba(0,0,0,0.3)]"
                        onerror="this.onerror=null;this.src='https://placehold.co/400x500/f1f5f9/475569?text=Gagal+Muat';" />
                    <div class="p-5">
                        <h3 class="text-xl font-bold text-gray-900 leading-tight">Dr. drg. Kusuma Arbianti, MM</h3>
                        <p class="text-md text-gray-600 mt-2">Direktur RSGM</p>
                    </div>
                </div>
            </div>

            <!-- Kartu Wakil Direktur Administrasi dan Keuangan -->
            <div class="w-full max-w-xs sm:w-72 text-center order-3 md:order-3">
                <div class="bg-white rounded-md shadow-lg overflow-hidden">
                    <img src="{{ asset('img-direksi/prima.jpg') }}" alt="Foto drg. Prima Agusmawanti, Sp.KgA"
                        class="w-full h-80 object-cover shadow-[0_8px_10px_-4px_rgba(0,0,0,0.3)]"
                        onerror="this.onerror=null;this.src='https://placehold.co/400x500/f1f5f9/475569?text=Gagal+Muat';" />

                    <div class="p-5">
                        <h3 class="text-lg font-bold text-gray-900 leading-tight">drg. Prima Agusmawanti, Sp.KgA</h3>
                        <p class="text-sm text-gray-500 mt-2">Wakil Direktur Administrasi dan Keuangan</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>