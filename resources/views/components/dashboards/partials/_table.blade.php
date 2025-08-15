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
            @forelse ($doctors as $doctor)
            <tr>
                <td class="px-6 py-4"><img src="{{ asset('storage/' . $doctor->photo) }}" class="w-12 h-12 object-cover rounded-full"></td>
                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $doctor->name }}</td>
                <td class="px-6 py-4 text-sm text-gray-600">{{ $doctor->specialty->name }}</td>
                <td class="px-6 py-4"><span class="px-2 inline-flex text-xs font-semibold rounded-full {{ $doctor->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">{{ $doctor->is_active ? 'Aktif' : 'Tidak Aktif' }}</span></td>
                <td class="px-6 py-4 text-right text-sm font-medium">
                    <div class="flex items-center justify-end space-x-2">
                        <button @click="isEditMode = true; doctorData = {{ Js::from($doctor) }}; editAction = '{{ route('dashboard.doctors.update', $doctor) }}'; isModalOpen = true;" title="Edit" class="p-2 text-gray-500 hover:text-accent rounded-md"><i class="fas fa-pencil-alt"></i></button>
                        <form id="delete-form-{{ $doctor->id }}" method="POST" action="{{ route('dashboard.doctors.destroy', $doctor) }}">
                            @csrf
                            @method('DELETE')
                            <button type="button" @click="confirmDelete({{ $doctor->id }})" title="Hapus" class="p-2 text-gray-500 hover:text-red-600 rounded-md"><i class="fas fa-trash-alt"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="px-6 py-4 text-center text-gray-500">Tidak ada dokter yang cocok dengan pencarian Anda.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">
    {{ $doctors->links() }}
</div>