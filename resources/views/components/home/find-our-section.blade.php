<style>
        /* Style kustom untuk popup card agar terlihat lebih baik */
        .leaflet-popup-content-wrapper {
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        .leaflet-popup-content {
            margin: 0 !important; /* Reset margin default leaflet */
            width: 250px !important; /* Atur lebar popup */
            font-size: 14px;
            line-height: 1.6;
        }
        /* Menghilangkan panah segitiga di popup */
        .leaflet-popup-tip-container {
            display: none;
        }

        /* Styling untuk card di dalam popup */
        .popup-card img {
            width: 100%;
            height: 120px;
            object-fit: cover;
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
        }
        .popup-card-content {
            padding: 16px;
        }
        .popup-card-content h3 {
            margin: 0 0 8px;
            font-size: 16px;
            color: #1a202c;
            font-weight: 600;
        }
        .popup-card-content p {
            margin: 0 0 16px;
            color: #4a5568;
        }
        .popup-card-content a {
            display: block; /* Membuat link memenuhi lebar container */
            padding: 10px;
            background-color: #4285F4; /* Warna Google */
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 500;
            text-align: center;
            transition: background-color 0.2s;
        }
        .popup-card-content a:hover {
            background-color: #357ae8;
        }
    </style>

<section class="py-12 ">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto">
                <h2 class="text-3xl font-bold uppercase tracking-wider">Temukan Lokasi Kami</h2>
                <div class="w-20 h-1 bg-[#ca558a] mx-auto mt-4 mb-12"></div>
            </div>

            <div class=" items-center">
              
                <div x-data="map()" x-init="initMap()" class="w-full h-96 md:h-[450px] rounded-lg overflow-hidden shadow-xl border">
                    <div id="map" class="w-full h-full"></div>
                </div>

            </div>
        </div>
    </section>

    <script>
        function map() {
            return {
                initMap() {
                    // --- PENGATURAN ---
                    const lat = -6.953870;
                    const lng = 110.462412;
                    
                    const namaLokasi = "Rumah Sakit Islam Gigi dan Mulut Sultan Agung Semarang ( Rsigm Sultan Agung )";
                    const detailAlamat = "Jl. Kaligawe Raya No.Km.4, Terboyo Kulon, Kec. Genuk, Kota Semarang, Jawa Tengah 50112";
                    
                    // GANTI URL GAMBAR INI DENGAN URL GAMBAR ANDA
                    const imageUrl = "{{ asset('hero-img/rsigm.png') }}";

                    if (document.getElementById('map')._leaflet_id) return;

                    const map = L.map('map', { zoomControl: false }).setView([lat, lng], 17); // zoomControl:false untuk mematikan tombol +/- default
                    L.control.zoom({ position: 'topright' }).addTo(map); // Menambahkan tombol zoom di kanan atas

                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        maxZoom: 19,
                        attribution: '© OpenStreetMap'
                    }).addTo(map);

                    const googleMapsUrl = `https://www.google.co.id/maps/place/Rumah+Sakit+Islam+Gigi+dan+Mulut+Sultan+Agung+Semarang+(+Rsigm+Sultan+Agung+)/@-6.9540083,110.4609396,17z/data=!4m6!3m5!1s0x2e70f322b11e6db3:0xcf87f9105bb2a648!8m2!3d-6.9540091!4d110.4624715!16s%2Fg%2F11gb3z0w6k?entry=ttu&g_ep=EgoyMDI1MDgwNS4wIKXMDSoASAFQAw%3D%3D`;

                    const popupContent = `
                        <div class="popup-card">
                            <img src="${imageUrl}" alt="${namaLokasi}">
                            <div class="popup-card-content">
                                <h3>${namaLokasi}</h3>
                                <p>${detailAlamat}</p>
                                <a href="${googleMapsUrl}" target="_blank" rel="noopener noreferrer">Buka di Google Maps</a>
                            </div>
                        </div>
                    `;
                    
                    L.marker([lat, lng]).addTo(map)
                        .bindPopup(popupContent)
                        .openPopup();
                }
            }
        }
    </script>