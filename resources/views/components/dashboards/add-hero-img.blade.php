<div x-data="{
    isModalOpen: false,
    isEditMode: false,
    heroData: {},
    editAction: '',
    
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
        <h2 class="text-2xl font-bold text-gray-800">Kelola Hero Section</h2>
        <button @click="isModalOpen = true; isEditMode = false; heroData = {is_active: 1};"
            class="px-5 py-2.5 bg-accent text-white rounded-lg font-semibold">
            <i class="fas fa-plus-circle mr-2"></i>Tambah Hero Baru
        </button>
    </div>
    <div class="mb-6 p-4 bg-blue-50 border border-blue-200 text-blue-800 rounded-lg italic">
        <ul class="list-disc pl-5 space-y-1 text-sm">
            <li>
                Untuk hasil terbaik, unggah gambar dengan rasio aspek 16:9 (misalnya 1920x1080 piksel) dan ukuran
                file maksimal 2MB.
            </li>
            <li>
                Gunakan tombol Edit (<i class="fas fa-pencil-alt text-xs"></i>) untuk mengganti gambar, mengubah
                teks, atau mengubah status aktif/nonaktif.
            </li>

        </ul>
    </div>
    @if (session('success'))
    @endif

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse ($heroes as $hero)
                <tr>
                    <td class="px-6 py-4"><img src="{{ asset('storage/' . $hero->image) }}"
                            class="w-24 h-12 object-cover rounded"></td>
                    <td class="px-6 py-4">
                        <div class="text-sm text-gray-900">{{ $hero->title }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <p class="text-sm text-gray-600 truncate max-w-xs">{{ $hero->subtitle }}</p>
                    </td>
                    <td class="px-6 py-4"><span
                            class="px-2 inline-flex text-xs font-semibold rounded-full {{ $hero->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">{{
                            $hero->is_active ? 'Aktif' : 'Tidak Aktif' }}</span></td>
                    <td class="px-6 py-4 text-right text-sm font-medium">
                        <div class="flex items-center justify-end space-x-2">
                            <button @click="
                                    isEditMode = true;
                                    heroData = {{ Js::from($hero) }};
                                    editAction = '{{ route('admin.hero-uploads.update', $hero) }}';
                                    isModalOpen = true;
                                " title="Edit" class="p-2 text-gray-500 hover:text-accent rounded-md">
                                <i class="fas fa-pencil-alt"></i>
                            </button>
                            <form id="delete-form-{{ $hero->id }}" method="POST"
                                action="{{ route('admin.hero-uploads.destroy', $hero) }}">
                                @csrf
                                @method('DELETE')
                                <button type="button" @click="confirmDelete({{ $hero->id }})" title="Hapus"
                                    class="p-2 text-gray-500 hover:text-red-600 rounded-md">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">Belum ada data.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $heroes->links() }}</div>

    <div x-show="isModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
        <div @click.away="isModalOpen = false" class="bg-white rounded-lg shadow-xl max-w-2xl w-full p-6">
            <h3 class="text-xl font-semibold text-gray-900 mb-4"
                x-text="isEditMode ? 'Edit Hero Section' : 'Tambah Hero Baru'"></h3>

            <form method="POST" :action="isEditMode ? editAction : '{{ route('admin.hero-uploads.store') }}'"
                enctype="multipart/form-data" class="space-y-4">
                @csrf
                <template x-if="isEditMode">
                    @method('PUT')
                </template>

                <div>
                    <label for="image" class="block text-sm font-medium text-gray-700"></label>
                    <input type="file" name="image" id="image"
                        class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-accent/10 file:text-accent hover:file:bg-accent/20 cursor-pointer">
                </div>

                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700">Judul</label>
                    <input type="text" name="title" id="title" x-model="heroData.title"
                        class="mt-1 block w-full rounded-md border-gray-300 focus:border-accent focus:ring-accent border-2 p-2"
                        placeholder="Tuliskan judul utama hero section..." required>
                </div>

                <div>
                    <label for="subtitle" class="block text-sm font-medium text-gray-700">Subjudul</label>
                    <textarea name="subtitle" id="subtitle" rows="3"
                        class="mt-1 block w-full rounded-md border-gray-300 focus:border-accent focus:ring-accent border-2 p-2"
                        x-model="heroData.subtitle"
                        placeholder="Tuliskan subjudul atau deskripsi singkat..."></textarea>
                </div>

                <div>
                    <label for="is_active" class="block text-sm font-medium text-gray-700">Status</label>
                    <div class="mt-2">
                        <input type="hidden" name="is_active" :value="heroData.is_active ? 1 : 0">
                        <button type="button" @click="heroData.is_active = !heroData.is_active"
                            class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-accent focus:ring-offset-2"
                            :class="heroData.is_active ? 'bg-accent' : 'bg-gray-200'">
                            <span class="sr-only">Set Status</span>
                            <span aria-hidden="true" :class="heroData.is_active ? 'translate-x-5' : 'translate-x-0'"
                                class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"></span>
                        </button>
                        <span class="ml-3 text-sm text-gray-600"
                            x-text="heroData.is_active ? 'Aktif' : 'Tidak Aktif'"></span>
                    </div>
                </div>

                <div class="flex justify-end pt-4">
                    <button type="button" @click="isModalOpen = false; heroData = {}"
                        class="px-4 py-2 bg-gray-200 rounded-md mr-3">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-accent text-white rounded-md">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>