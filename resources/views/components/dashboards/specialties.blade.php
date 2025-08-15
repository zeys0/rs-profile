
    <div x-data="{
        isModalOpen: false,
        isEditMode: false,
        specialtyData: {},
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
        }
    }">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Kelola Spesialisasi Dokter</h2>
            <button @click="isModalOpen = true; isEditMode = false; specialtyData = { is_active: true }" class="px-5 py-2.5 bg-accent text-white rounded-lg font-semibold">
                Tambah Spesialisasi
            </button>
        </div>

        <div class="bg-white rounded-lg shadow overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama Spesialisasi</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($specialties as $specialty)
                    <tr>
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $specialty->name }}</td>
                        <td class="px-6 py-4"><span class="px-2 inline-flex text-xs font-semibold rounded-full {{ $specialty->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">{{ $specialty->is_active ? 'Aktif' : 'Tidak Aktif' }}</span></td>
                        <td class="px-6 py-4 text-right text-sm font-medium">
                            <div class="flex items-center justify-end space-x-2">
                                <button @click="isEditMode = true; specialtyData = {{ Js::from($specialty) }}; isModalOpen = true;" title="Edit" class="p-2 text-gray-500 hover:text-accent rounded-md"><i class="fas fa-pencil-alt"></i></button>
                                <form id="delete-form-{{ $specialty->id }}" method="POST" action="{{ route('dashboard.specialties.destroy', $specialty) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" @click="confirmDelete({{ $specialty->id }})" title="Hapus" class="p-2 text-gray-500 hover:text-red-600 rounded-md"><i class="fas fa-trash-alt"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="3" class="px-6 py-4 text-center text-gray-500">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $specialties->links() }}</div>

        <div x-show="isModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
            <div @click.away="isModalOpen = false" class="bg-white rounded-lg shadow-xl max-w-lg w-full p-6">
                <h3 class="text-xl font-semibold mb-4" x-text="isEditMode ? 'Edit Spesialisasi' : 'Tambah Spesialisasi'"></h3>
                <form method="POST" :action="isEditMode ? '{{ url('dashboard/specialties') }}/' + specialtyData.id : '{{ route('dashboard.specialties.store') }}'" class="space-y-4">
                    @csrf
                    <template x-if="isEditMode">@method('PUT')</template>
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">Nama Spesialisasi</label>
                        <input type="text" name="name" id="name" x-model="specialtyData.name" class="mt-1 block w-full rounded-md border-gray-300">
                    </div>
                    <div>
                        <label for="is_active" class="block text-sm font-medium text-gray-700">Status</label>
                        <input type="hidden" name="is_active" :value="specialtyData.is_active ? 1 : 0">
                        <button type="button" @click="specialtyData.is_active = !specialtyData.is_active" class="mt-2 relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-accent focus:ring-offset-2" :class="specialtyData.is_active ? 'bg-accent' : 'bg-gray-200'">
                            <span aria-hidden="true" :class="specialtyData.is_active ? 'translate-x-5' : 'translate-x-0'" class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"></span>
                        </button>
                        <span class="ml-3 text-sm" x-text="specialtyData.is_active ? 'Aktif' : 'Tidak Aktif'"></span>
                    </div>
                    <div class="flex justify-end pt-4">
                        <button type="button" @click="isModalOpen = false" class="px-4 py-2 bg-gray-200 rounded-md mr-3">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-accent text-white rounded-md">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
