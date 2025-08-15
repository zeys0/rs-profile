
<div x-data="{
        isModalOpen: false,
        isEditMode: false,
        doctorData: {},
        editAction: '',
        searchQuery: '', // Tambahan: kata kunci pencarian
        doctors: [], //  Tambahan: data dokter untuk filter client-side

        confirmDelete(id) {
            Swal.fire({
                title: 'Anda yakin?',
                text: 'Data yang dihapus tidak bisa dikembalikan!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            })
        },

        init() {
            this.$watch('doctorData', (newData) => {
                if (typeof newData.schedule !== 'object' || newData.schedule === null) {
                    try { this.doctorData.schedule = JSON.parse(newData.schedule || '[]'); } catch (e) { this.doctorData.schedule = []; }
                }
            });
            this.$watch('doctorData.schedule', (newSchedule) => {
                this.$refs.scheduleInput.value = JSON.stringify(newSchedule);
            });

            // 🔹 Masukkan data dokter dari Laravel ke Alpine
            this.doctors = {{ Js::from($doctors->items()) }};
        }
    }" x-init="init()">

    @if ($errors->any())
    <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
        <div class="font-bold">Terjadi Kesalahan Validasi:</div>
        <ul class="list-disc pl-5 mt-2">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <!-- 🔹 Bagian Header + Input Search -->
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Kelola Data Dokter</h2>
        <div class="flex items-center space-x-3">
            <input type="text" placeholder="Cari dokter..."
                x-model="searchQuery"
                class="border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-accent text-sm"
            >
            <button @click="isModalOpen = true; isEditMode = false; doctorData = { is_active: true, schedule: [] };"
                class="px-5 py-2.5 bg-accent text-white rounded-lg font-semibold">
                <i class="fas fa-plus-circle mr-2"></i>Tambah Dokter
            </button>
        </div>
    </div>

    <!-- 🔹 Tabel Dokter -->
    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Foto</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama Dokter</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Spesialisasi</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <!-- 🔹 Loop data dokter + filter berdasarkan searchQuery -->
                <template x-for="doctor in doctors.filter(d =>
                    d.name.toLowerCase().includes(searchQuery.toLowerCase()) ||
                    d.specialty.name.toLowerCase().includes(searchQuery.toLowerCase())
                )" :key="doctor.id">
                    <tr>
                        <td class="px-6 py-4">
                            <img :src="'/storage/' + doctor.photo" class="w-12 h-12 object-cover rounded-full">
                        </td>
                        <td class="px-6 py-4 text-sm font-medium text-gray-900" x-text="doctor.name"></td>
                        <td class="px-6 py-4 text-sm text-gray-600" x-text="doctor.specialty.name"></td>
                        <td class="px-6 py-4">
                            <span class="px-2 inline-flex text-xs font-semibold rounded-full"
                                :class="doctor.is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'"
                                x-text="doctor.is_active ? 'Aktif' : 'Tidak Aktif'">
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right text-sm font-medium">
                            <div class="flex items-center justify-end space-x-2">
                                <button @click="
                                    isEditMode = true;
                                    doctorData = doctor;
                                    editAction = '{{ url('dashboard/doctors') }}/' + doctor.id;
                                    isModalOpen = true;
                                " title="Edit" class="p-2 text-gray-500 hover:text-accent rounded-md">
                                    <i class="fas fa-pencil-alt"></i>
                                </button>

                                <form :id="'delete-form-' + doctor.id" method="POST"
                                    :action="'{{ url('dashboard/doctors') }}/' + doctor.id">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" @click="confirmDelete(doctor.id)" title="Hapus"
                                        class="p-2 text-gray-500 hover:text-red-600 rounded-md">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                </template>

                <!-- 🔹 Pesan jika tidak ada hasil -->
                <tr x-show="doctors.filter(d =>
                    d.name.toLowerCase().includes(searchQuery.toLowerCase()) ||
                    d.specialty.name.toLowerCase().includes(searchQuery.toLowerCase())
                ).length === 0">
                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">Tidak ada hasil yang cocok.</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $doctors->links() }}</div>

    <div x-show="isModalOpen" x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 overflow-y-auto p-4">
        <div @click.away="isModalOpen = false" class="bg-white rounded-lg shadow-xl max-w-2xl w-full p-6">
            <h3 class="text-xl font-semibold mb-4" x-text="isEditMode ? 'Edit Dokter' : 'Tambah Dokter'"></h3>

            <form method="POST" :action="isEditMode ? editAction : '{{ route('dashboard.doctors.store') }}'"
                enctype="multipart/form-data" class="space-y-4">
                @csrf
                <template x-if="isEditMode">@method('PUT')</template>

                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Nama Dokter</label>
                    <input type="text" name="name" id="name" x-model="doctorData.name"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-accent focus:ring-accent border-2 p-2"
                        placeholder="Contoh: Dr. Budi Santoso, Sp.JP" required>
                </div>

                <div>
                    <label for="specialty_id" class="block text-sm font-medium text-gray-700">Spesialisasi</label>
                    <select name="specialty_id" id="specialty_id" x-model="doctorData.specialty_id"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-accent focus:ring-accent border-2 p-2"
                        required>
                        <option value="">Pilih Spesialisasi</option>
                        @foreach ($specialties as $specialty)
                        <option value="{{ $specialty->id }}">{{ $specialty->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="photo" class="block text-sm font-medium text-gray-700">Foto (Kosongkan jika tidak
                        diubah)</label>
                    <input type="file" name="photo" id="photo"
                        class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-accent/10 file:text-accent hover:file:bg-accent/20 cursor-pointer">
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700">Deskripsi</label>
                    <textarea name="description" id="description" rows="4" x-model="doctorData.description"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-accent focus:ring-accent border-2 p-2"
                        placeholder="Jelaskan keahlian dan latar belakang singkat dokter..." required></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Jadwal Praktik</label>
                    <input type="hidden" name="schedule" x-ref="scheduleInput">
                    <div class="mt-2 space-y-2">
                        <template x-for="(day, index) in doctorData.schedule" :key="index">
                            <div class="flex items-center space-x-2">
                                <select x-model="day.day" class="block w-1/3 rounded-md border-gray-300 border-2 p-2">
                                    <option value="">Pilih Hari</option>
                                    <option value="Senin">Senin</option>
                                    <option value="Selasa">Selasa</option>
                                    <option value="Rabu">Rabu</option>
                                    <option value="Kamis">Kamis</option>
                                    <option value="Jumat">Jumat</option>
                                    <option value="Sabtu">Sabtu</option>
                                    <option value="Minggu">Minggu</option>
                                </select>
                                <input type="time" x-model="day.start"
                                    class="block w-1/3 rounded-md border-gray-300 border-2 p-2">
                                <input type="time" x-model="day.end"
                                    class="block w-1/3 rounded-md border-gray-300 border-2 p-2">
                                <button type="button" @click="doctorData.schedule.splice(index, 1)"
                                    class="text-red-500 hover:text-red-700"><i class="fas fa-trash-alt"></i></button>
                            </div>
                        </template>
                    </div>
                    <button type="button" @click="doctorData.schedule.push({ day: '', start: '09:00', end: '12:00' })"
                        class="mt-2 text-sm text-accent hover:text-pink-700 font-semibold">+ Tambah Jadwal</button>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Status</label>
                    <input type="hidden" name="is_active" :value="doctorData.is_active ? 1 : 0">
                    <button type="button" @click="doctorData.is_active = !doctorData.is_active"
                        class="mt-2 relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-accent focus:ring-offset-2"
                        :class="doctorData.is_active ? 'bg-accent' : 'bg-gray-200'">
                        <span aria-hidden="true" :class="doctorData.is_active ? 'translate-x-5' : 'translate-x-0'"
                            class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"></span>
                    </button>
                    <span class="ml-3 text-sm font-medium"
                        :class="doctorData.is_active ? 'text-gray-900' : 'text-gray-500'"
                        x-text="doctorData.is_active ? 'Aktif' : 'Tidak Aktif'"></span>
                </div>

                <div class="flex justify-end pt-4">
                    <button type="button" @click="isModalOpen = false"
                        class="px-4 py-2 bg-gray-200 rounded-md mr-3">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-accent text-white rounded-md">Simpan</button>
                </div>
            </form>
        </div>
    </div>

</div>
