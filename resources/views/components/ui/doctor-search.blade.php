<section class="mt-6 md:-mt-24 relative z-20">
    <div class="container mx-auto px-4 sm-px-6 lg:px-8">
        <div class="bg-white rounded-lg p-6 md:p-8 max-w-4xl mx-auto shadow-lg"
             x-data="{
                openSpecialty: false,
                openDoctor: false,
                selectedSpecialty: null,
                selectedDoctor: null,
                
                specialties: {{ Js::from($specialties) }},
                doctors: {{ Js::from($doctors) }},
                
                // Secara otomatis memfilter daftar dokter berdasarkan spesialis yang dipilih
                get filteredDoctors() {
                    if (!this.selectedSpecialty) {
                        return this.doctors;
                    }
                    return this.doctors.filter(doctor => doctor.specialty_id == this.selectedSpecialty.id);
                },

                selectSpecialty(specialty) {
                    this.selectedSpecialty = specialty;
                    this.selectedDoctor = null; // Reset pilihan dokter saat spesialisasi berubah
                    this.openSpecialty = false;
                },

                selectDoctor(doctor) {
                    this.selectedDoctor = doctor;
                    this.openDoctor = false;
                },

                // Arahkan ke halaman detail dokter jika dokter sudah dipilih
                search() {
                    if (this.selectedDoctor) {
                         window.location.href = `{{ url('/doctors') }}/${this.selectedDoctor.slug}`
                    } else {
                        // Notifikasi baru menggunakan Swal.fire()
                        Swal.fire({
                            icon: 'warning',
                            title: 'Perhatian!',
                            text: 'Silakan pilih spesialisasi atau dokter terlebih dahulu.',
                            confirmButtonColor: '#ca558a' // Menggunakan warna accent Anda
                        });
                    }
                }
             }">

            <h3 class="font-bold text-xl text-center md:text-left">CARI DOKTER</h3>
            <p class="text-gray-500 mt-1 mb-6 text-center md:text-left">Temukan dan kenali profil dokter serta tenaga ahli kami</p>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                <div @click.away="openSpecialty = false" class="relative">
                    <button type="button" @click="openSpecialty = !openSpecialty" class="w-full flex justify-between items-center border border-gray-300 rounded-md py-3 px-4 text-gray-700 bg-white">
                        <span x-text="selectedSpecialty ? selectedSpecialty.name : 'Cari Spesialis'"></span>
                        <i class="fas fa-chevron-down text-xs" :class="{'rotate-180': openSpecialty}"></i>
                    </button>
                    <div x-show="openSpecialty" x-cloak class="absolute z-10 w-full bg-white rounded-md shadow-lg border mt-2">
                       
                        <template x-for="specialty in specialties" :key="specialty.id">
                            <a href="#" @click.prevent="selectSpecialty(specialty)" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" x-text="specialty.name"></a>
                        </template>
                    </div>
                </div>

                <div @click.away="openDoctor = false" class="relative">
                    <button type="button" @click="openDoctor = !openDoctor" class="w-full flex justify-between items-center border border-gray-300 rounded-md py-3 px-4 text-gray-700 bg-white">
                        <span x-text="selectedDoctor ? selectedDoctor.name : 'Cari Dokter'"></span>
                        <i class="fas fa-chevron-down text-xs" :class="{'rotate-180': openDoctor}"></i>
                    </button>
                    <div x-show="openDoctor" x-cloak class="absolute z-10 w-full bg-white rounded-md shadow-lg border mt-2">
                        <template x-for="doctor in filteredDoctors" :key="doctor.id">
                            <a href="#" @click.prevent="selectDoctor(doctor)" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" x-text="doctor.name"></a>
                        </template>
                    </div>
                </div>
                
                <button type="button" @click="search" class="w-full bg-accent text-white font-bold py-3 px-8 rounded-full hover:bg-pink-700">
                    <i class="fas fa-search"></i> TELUSURI
                </button>
            </div>
        </div>
    </div>
</section>