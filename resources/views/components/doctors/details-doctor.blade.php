
    <section class="bg-white">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12">
            <div class="flex flex-col md:flex-row gap-6 md:gap-8">
                <div class="h-[350px] w-full md:w-[300px] flex-shrink-0 mx-auto md:mx-0">
                    <img src="{{ asset('storage/' . $doctor->photo) }}" 
                         alt="Foto {{ $doctor->name }}" 
                         class="w-full h-full object-cover rounded-xl shadow-lg"
                         onerror="this.onerror=null;this.src='{{ asset('error-img/img.jpg') }}';">
                </div>
                <div class="flex flex-col flex-grow">
                    <div>
                        <h1 class="text-xl md:text-2xl font-bold text-gray-900">{{ $doctor->name }}</h1>
                        <p class="text-base md:text-lg text-gray-500 mt-1">{{ $doctor->specialty->name }}</p>
                    </div>
                    <p class="text-base text-gray-600 mt-4 leading-relaxed">
                        {{ $doctor->description }}
                    </p>
                    <div class="mt-6">
                        <h2 class="text-sm font-bold tracking-widest text-gray-800 uppercase">Jadwal Praktik</h2>
                        <div class="mt-2 space-y-2 text-gray-700">
                            @forelse ($doctor->schedule as $item)
                                <p><span class="font-semibold w-20 inline-block">{{ $item['day'] }}</span> : {{ $item['start'] }} – {{ $item['end'] }}</p>
                            @empty
                                <p>Jadwal tidak tersedia.</p>
                            @endforelse
                        </div>
                    </div>
                    <div class="mt-8">
                        <button class="w-full sm:w-auto bg-accent text-white font-bold py-3 px-8 ...">
                            Reservasi Sekarang
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

   