<div x-data="{
    isModalOpen: false,
    isEditMode: false,
    postData: {},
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
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Kelola Blog</h2>
            <p class="text-gray-600">Buat, edit, atau hapus postingan blog.</p>
        </div>
        <button @click="isModalOpen = true; isEditMode = false; postData = { is_published: true }"
            class="px-5 py-2.5 bg-accent text-white rounded-lg font-semibold">
            <i class="fas fa-plus-circle mr-2"></i>Tambah Postingan
        </button>
    </div>
    <div class="mb-6 p-4 bg-blue-50 border border-blue-200 text-blue-800 rounded-lg italic">
    <ul class="list-disc pl-5 space-y-1 text-sm">
        <li>
            Gambar unggulan bersifat opsional. Jika diunggah, gunakan rasio aspek **16:9** (misal: 1200x675 piksel) untuk hasil terbaik.
        </li>
        <li>
            Gunakan tombol **Edit** (<i class="fas fa-pencil-alt text-xs"></i>) untuk mengubah judul, konten, gambar, atau status **Published/Draft**.
        </li>
        <li>
            **Slug** (bagian dari URL) akan dibuat secara otomatis berdasarkan judul untuk keperluan SEO.
        </li>
    </ul>
</div>

    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Gambar</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Judul</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse ($posts as $post)
                <tr>
                    <td class="px-6 py-4"><img
                            src="{{ $post->image ? asset('storage/' . $post->image) : 'https://placehold.co/150x80/eeeeee/cccccc?text=No+Image' }}"
                            class="w-24 h-12 object-cover rounded"></td>
                    <td class="px-6 py-4">
                        <div class="text-sm font-medium text-gray-900">{{ $post->title }}</div>
                    </td>
                    <td class="px-6 py-4"><span
                            class="px-2 inline-flex text-xs font-semibold rounded-full {{ $post->is_published ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">{{
                            $post->is_published ? 'Published' : 'Draft' }}</span></td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $post->created_at->format('d M Y') }}</td>
                    <td class="px-6 py-4 text-right text-sm font-medium">
                        <div class="flex items-center justify-end space-x-2">
                            <button
                                @click="
                                    isEditMode = true;
                                    postData = {{ Js::from($post) }};
                                    editAction = '{{ route('admin.blog-posts.update', $post) }}';
                                    isModalOpen = true;
                                " title="Edit" class="p-2 text-gray-500 hover:text-accent rounded-md">
                                <i class="fas fa-pencil-alt"></i>
                            </button>
                            <form id="delete-form-{{ $post->id }}" method="POST"
                                action="{{ route('admin.blog-posts.destroy', $post) }}">
                                @csrf
                                @method('DELETE')
                                <button type="button" @click="confirmDelete({{ $post->id }})" title="Hapus"
                                    class="p-2 text-gray-500 hover:text-red-600 rounded-md"><i
                                        class="fas fa-trash-alt"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">Belum ada postingan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $posts->links() }}</div>

    <div x-show="isModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
        <div @click.away="isModalOpen = false" class="bg-white rounded-lg shadow-xl max-w-3xl w-full p-6">
            <h3 class="text-xl font-semibold text-gray-900 mb-4"
                x-text="isEditMode ? 'Edit Postingan' : 'Tambah Postingan Baru'"></h3>
            <form method="POST"
                :action="isEditMode ? editAction : '{{ route('admin.blog-posts.store') }}'"
                enctype="multipart/form-data" class="space-y-4">
                @csrf
                <template x-if="isEditMode"><input type="hidden" name="_method" value="PUT"></template>
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700">Judul</label>
                    <input type="text" name="title" id="title" x-model="postData.title"
                        class="mt-1 block w-full rounded-md border-gray-300 border-2 focus:border-accent focus:ring-accent p-2" placeholder="judul" >
                </div>
                <div>
                    <label for="body" class="block text-sm font-medium text-gray-700">Isi Konten</label>
                    <textarea name="body" id="body" rows="8" class="mt-1 block w-full rounded-md border-gray-300 border-2 focus:border-accent focus:ring-accent p-2" placeholder="Isi konten"
                        x-model="postData.body"></textarea>
                </div>
                <div>
                    <label for="image" class="block text-sm font-medium text-gray-700">Gambar Unggulan</label>
                    <input type="file" name="image" id="image"
                        class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-accent/10">
                </div>
                <div>
                    <label for="is_published" class="block text-sm font-medium text-gray-700">Status</label>
                    <div class="mt-2">
                        <input type="hidden" name="is_published" :value="postData.is_published ? 1 : 0">
                        <button type="button" @click="postData.is_published = !postData.is_published"
                            class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-accent focus:ring-offset-2"
                            :class="postData.is_published ? 'bg-accent' : 'bg-gray-200'">
                            <span class="sr-only">Set publish status</span>
                            <span aria-hidden="true"
                                :class="postData.is_published ? 'translate-x-5' : 'translate-x-0'"
                                class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"></span>
                        </button>
                        <span class="ml-3 text-sm text-gray-600"
                            x-text="postData.is_published ? 'Published' : 'Draft'"></span>
                    </div>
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