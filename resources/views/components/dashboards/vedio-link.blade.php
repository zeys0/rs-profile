<div x-data="{
        isModalOpen: false,
        isEditMode: false,
        videoData: {},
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
    <!-- Header Halaman -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Kelola Video YouTube</h2>
            <p class="text-gray-600">Atur video yang ditampilkan di halaman depan.</p>
        </div>
        <button @click="isModalOpen = true; isEditMode = false; videoData = { is_active: true }"
            class="px-5 py-2.5 bg-accent text-white rounded-lg font-semibold">
            <i class="fas fa-plus-circle mr-2"></i>Tambah Video
        </button>
    </div>

    <!-- Tabel Data -->
    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Judul</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Link YouTube</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse ($videos as $video)
                <tr>
                    <td class="px-6 py-4">
                        <div class="text-sm font-medium text-gray-900">{{ $video->title }}</div>
                    </td>
                    <td class="px-6 py-4"><a href="{{ $video->youtube_url }}" target="_blank"
                            class="text-sm text-blue-600 hover:underline truncate max-w-xs block">{{ $video->youtube_url
                            }}</a></td>
                    <td class="px-6 py-4"><span
                            class="px-2 inline-flex text-xs font-semibold rounded-full {{ $video->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">{{
                            $video->is_active ? 'Aktif' : 'Tidak Aktif' }}</span></td>
                    <td class="px-6 py-4 text-right text-sm font-medium">
                        <div class="flex items-center justify-end space-x-2">
                            <button
                                @click="isEditMode = true; fetch('{{ route('admin.videos.edit', $video) }}').then(res => res.json()).then(data => { videoData = data; isModalOpen = true; })"
                                title="Edit" class="p-2 text-gray-500 hover:text-accent rounded-md"><i
                                    class="fas fa-pencil-alt"></i></button>
                            <form id="delete-form-{{ $video->id }}" method="POST"
                                action="{{ route('admin.videos.destroy', $video) }}">
                                @csrf
                                @method('DELETE')
                                <button type="button" @click="confirmDelete({{ $video->id }})" title="Hapus"
                                    class="p-2 text-gray-500 hover:text-red-600 rounded-md"><i
                                        class="fas fa-trash-alt"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-4 text-center text-gray-500">Belum ada video.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $videos->links() }}</div>

    <!-- Modal -->
    <div x-show="isModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
        <div @click.away="isModalOpen = false" class="bg-white rounded-lg shadow-xl max-w-2xl w-full p-6">
            <h3 class="text-xl font-semibold text-gray-900 mb-4"
                x-text="isEditMode ? 'Edit Video' : 'Tambah Video Baru'"></h3>
            <form method="POST"
                :action="isEditMode ? '{{ url('dashboard/videos') }}/' + videoData.id : '{{ route('admin.videos.store') }}'"
                class="space-y-4">
                @csrf
                <template x-if="isEditMode"><input type="hidden" name="_method" value="PUT"></template>
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700">Judul Video</label>
                    <input type="text" name="title" id="title" x-model="videoData.title"
                        class="mt-1 block w-full rounded-md border-gray-300 border-2 p-2" placeholder="Judul Video">
                </div>
                <div>
                    <label for="youtube_url" class="block text-sm font-medium text-gray-700">Link YouTube</label>
                    <input type="url" name="youtube_url" id="youtube_url" x-model="videoData.youtube_url"
                        placeholder="Contoh: https://www.youtube.com/watch?v=xxxxxxxxxxx"
                        class="mt-1 block w-full rounded-md border-gray-300 border-2 p-2">
                </div>
                <div>
                    <label for="is_active" class="block text-sm font-medium text-gray-700">Status</label>
                    <input type="hidden" name="is_active" :value="videoData.is_active ? 1 : 0">

                    <button type="button" @click="videoData.is_active = !videoData.is_active"
                        class="mt-2 relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-accent focus:ring-offset-2"
                        :class="videoData.is_active ? 'bg-accent' : 'bg-gray-200'">
                        <span class="sr-only">Set Status</span>
                        <span aria-hidden="true" :class="videoData.is_active ? 'translate-x-5' : 'translate-x-0'"
                            class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"></span>
                    </button>

                    <span class="ml-3 text-sm font-medium"
                        :class="videoData.is_active ? 'text-gray-900' : 'text-gray-500'"
                        x-text="videoData.is_active ? 'Aktif' : 'Tidak Aktif'"></span>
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