<section class="py-16 lg:py-24">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-12">
                    <h2 class="text-3xl font-bold uppercase">Pengalaman Pasien</h2>
                    <div class="w-20 h-1 bg-[#ca558a] mx-auto mt-4"></div>
        </div>

        <div x-data="testimonials()" class="max-w-6xl mx-auto">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                
                <template x-for="patient in patients" :key="patient.name">
                    <div class="bg-white rounded-lg shadow-md p-8 text-center flex flex-col items-center justify-center transition-transform duration-300 hover:scale-105 hover:shadow-xl">
                        <div class="flex-grow">
                            <p x-text="patient.name" class="text-xl font-semibold text-gray-800"></p>
                            <p x-text="patient.type" class="text-sm text-gray-500 mt-1"></p>
                            <p x-text="`“${patient.quote}”`" class="text-gray-600 italic mt-4"></p>
                        </div>
                    </div>
                </template>

            </div>
        </div>
    </div>
</section>

<script>
    function testimonials() {
        return {
            // Data semua pasien disimpan di sini.
            // Mudah untuk menambah, mengubah, atau menghapus.
            patients: [
                {
                    name: 'Alvin Lim',
                    type: 'Pasien Ortodonsia',
                    quote: 'Puas dengan pelayanan dari A-Z sangat memuaskan'
                },
                {
                    name: 'Masluki',
                    type: 'Pasien Ortodonsia',
                    quote: 'Puas dengan pelayanan dari A-Z sangat memuaskan'
                },
                {
                    name: 'Raafli',
                    type: 'Pasien Ortodonsia',
                    quote: 'Puas dengan pelayanan dari A-Z sangat memuaskan'
                },
                {
                    name: 'Desti',
                    type: 'Pasien Ortodonsia',
                    quote: 'Puas dengan pelayanan dari A-Z sangat memuaskan'
                }
            ]
        }
    }
</script>