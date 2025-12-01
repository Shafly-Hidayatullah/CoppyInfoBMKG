<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Earthquake Dashboard (CRUD) - Modern Design</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .modal { 
            transition: opacity 0.25s ease; 
        }
        /* Mengatur warna utama tema menjadi biru tua */
        .header-bg {
            background-color: #1f2937; /* Gray-800 atau Biru Tua */
        }
    </style>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'primary': '#1e3a8a', // Biru gelap untuk brand
                        'danger': '#dc2626', // Merah untuk delete/tsunami
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 font-sans">

    <header class="header-bg text-white shadow-lg p-4 mb-8">
        <div class="max-w-7xl mx-auto">
            <h1 class="text-2xl font-extrabold tracking-tight">
                🌎 Info Gempa - Dashboard Administrasi
            </h1>
        </div>
    </header>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="bg-white p-8 rounded-xl shadow-2xl">
            
            <h2 class="text-3xl font-bold text-gray-800 mb-6 border-b-4 border-primary pb-3">
                Dashboard Data Gempa Bumi
            </h2>

            @if (session('success'))
                <div class="bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 p-4 rounded mb-4" role="alert">
                    <p class="font-bold">Berhasil!</p>
                    <p>{{ session('success') }}</p>
                </div>
            @endif
            @if (session('error'))
                <div class="bg-danger-50 border-l-4 border-danger text-danger-800 p-4 rounded mb-4" role="alert">
                    <p class="font-bold">Gagal!</p>
                    <p>{{ session('error') }}</p>
                </div>
            @endif

            <div class="flex justify-end mb-6">
                <button onclick="openModal('createModal')" class="bg-primary hover:bg-blue-700 text-white font-semibold py-2 px-5 rounded-lg transition duration-200 shadow-lg hover:shadow-xl">
                    ➕ Tambah Data Gempa Baru
                </button>
            </div>

            <div class="overflow-x-auto rounded-lg shadow-lg border border-gray-200">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="py-3 px-6 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">ID</th>
                            <th class="py-3 px-6 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Lokasi</th>
                            <th class="py-3 px-6 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Magnitudo</th>
                            <th class="py-3 px-6 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Kedalaman (km)</th>
                            <th class="py-3 px-6 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Tsunami</th>
                            <th class="py-3 px-6 text-center text-xs font-medium text-gray-600 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse ($earthquakes as $data)
                            <tr class="hover:bg-blue-50 odd:bg-gray-50 transition duration-100">
                                <td class="py-3 px-6 text-sm text-gray-900 whitespace-nowrap font-medium">{{ $data->earthquakeId }}</td>
                                <td class="py-3 px-6 text-sm text-gray-700">{{ $data->location->location_name ?? 'N/A' }}</td>
                                <td class="py-3 px-6 text-sm font-extrabold {{ $data->magnitude >= 6.0 ? 'text-red-600' : 'text-orange-500' }}">{{ number_format($data->magnitude, 1) }} SR</td>
                                <td class="py-3 px-6 text-sm text-gray-700">{{ $data->depth }} km</td>
                                <td class="py-3 px-6 text-sm text-left">
                                    @if ($data->tsunami_potential)
                                        <span class="px-3 py-1 text-xs font-semibold rounded-full bg-red-100 text-danger">
                                            🚨 Ya
                                        </span>
                                    @else
                                        <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">
                                            ✅ Tidak
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3 px-6 text-center whitespace-nowrap">
                                    <button 
                                        class="edit-btn bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-1 px-3 rounded-md text-xs mr-2 shadow-sm"
                                        data-id="{{ $data->earthquakeId }}"
                                        data-magnitude="{{ $data->magnitude }}"
                                        data-depth="{{ $data->depth }}"
                                        data-tsunami="{{ $data->tsunami_potential }}"
                                        data-affected="{{ $data->affected_distance }}"
                                        data-location="{{ $data->locationId }}"
                                        data-timestamp="{{ $data->timestampId }}">
                                        Edit
                                    </button>
                                    
                                    <form action="{{ route('earthquake.destroy', $data->earthquakeId) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data gempa ID {{ $data->earthquakeId }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-danger hover:bg-red-600 text-white font-bold py-1 px-3 rounded-md text-xs shadow-sm">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-gray-500 bg-gray-50">
                                    <p class="text-lg">Data Gempa Bumi tidak ditemukan. 😟</p>
                                    <p>Silakan tambahkan data baru menggunakan tombol di atas.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
        </div>
    </div>

    <div id="createModal" class="modal fixed inset-0 bg-gray-900 bg-opacity-75 hidden flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-lg p-6 transform transition-all duration-300">
            <h3 class="text-2xl font-bold text-gray-800 mb-4 border-b pb-2 text-primary">Tambah Data Gempa Baru</h3>
            <form action="{{ route('earthquake.store') }}" method="POST">
                @csrf
                <div class="grid grid-cols-2 gap-4"> 
                    
                    <div class="mb-4 col-span-2">
                        <label for="create_id" class="block text-sm font-medium text-gray-700">ID Gempa</label>
                        <input type="text" name="earthquakeId" id="create_id" required class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-3 focus:border-primary focus:ring-primary">
                    </div>
                    
                    <div class="mb-4">
                        <label for="create_magnitude" class="block text-sm font-medium text-gray-700">Magnitudo</label>
                        <input type="number" step="0.1" name="magnitude" id="create_magnitude" required class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-3 focus:border-primary focus:ring-primary">
                    </div>
                    
                    <div class="mb-4">
                        <label for="create_depth" class="block text-sm font-medium text-gray-700">Kedalaman (km)</label>
                        <input type="number" name="depth" id="create_depth" required class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-3 focus:border-primary focus:ring-primary">
                    </div>
                    
                    <div class="mb-4">
                        <label for="create_tsunami" class="block text-sm font-medium text-gray-700">Potensi Tsunami</label>
                        <select name="tsunami_potential" id="create_tsunami" required class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-3 focus:border-primary focus:ring-primary">
                            <option value="0">Tidak</option>
                            <option value="1">Ya</option>
                        </select>
                    </div>
                    
                    <div class="mb-4">
                        <label for="create_affected" class="block text-sm font-medium text-gray-700">Jarak Terdampak (km)</label>
                        <input type="number" step="0.1" name="affected_distance" id="create_affected" required class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-3 focus:border-primary focus:ring-primary">
                    </div>
                    
                    <div class="mb-4 col-span-2">
                        <label for="create_location" class="block text-sm font-medium text-gray-700">Lokasi</label>
                        <select name="locationId" id="create_location" required class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-3 focus:border-primary focus:ring-primary">
                            @foreach ($locations as $loc)
                                <option value="{{ $loc->locationId }}">{{ $loc->location_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="mb-6 col-span-2">
                        <label for="create_timestamp" class="block text-sm font-medium text-gray-700">Waktu Kejadian</label>
                        <select name="timestampId" id="create_timestamp" required class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-3 focus:border-primary focus:ring-primary">
                            @foreach ($timestamps as $ts)
                                <option value="{{ $ts->timestampId }}">{{ $ts->time_value }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="flex justify-end space-x-3 mt-4">
                    <button type="button" onclick="closeModal('createModal')" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold py-2 px-4 rounded-lg transition duration-150">Batal</button>
                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded-lg transition duration-150 shadow-md">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
    
    <div id="editModal" class="modal fixed inset-0 bg-gray-900 bg-opacity-75 hidden flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-lg p-6 transform transition-all duration-300">
            <h3 class="text-2xl font-bold text-gray-800 mb-4 border-b pb-2 text-yellow-600">Edit Data Gempa Bumi</h3>
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-2 gap-4"> 
                    
                    <div class="mb-4 col-span-2">
                        <label for="edit_id" class="block text-sm font-medium text-gray-700">ID Gempa</label>
                        <input type="text" name="earthquakeId_display" id="edit_id" disabled class="mt-1 block w-full border border-gray-300 bg-gray-100 rounded-lg shadow-sm p-3">
                    </div>
                    
                    <div class="mb-4">
                        <label for="edit_magnitude" class="block text-sm font-medium text-gray-700">Magnitudo</label>
                        <input type="number" step="0.1" name="magnitude" id="edit_magnitude" required class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-3 focus:border-yellow-600 focus:ring-yellow-600">
                    </div>
                    
                    <div class="mb-4">
                        <label for="edit_depth" class="block text-sm font-medium text-gray-700">Kedalaman (km)</label>
                        <input type="number" name="depth" id="edit_depth" required class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-3 focus:border-yellow-600 focus:ring-yellow-600">
                    </div>
                    
                    <div class="mb-4">
                        <label for="edit_tsunami" class="block text-sm font-medium text-gray-700">Potensi Tsunami</label>
                        <select name="tsunami_potential" id="edit_tsunami" required class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-3 focus:border-yellow-600 focus:ring-yellow-600">
                            <option value="0">Tidak</option>
                            <option value="1">Ya</option>
                        </select>
                    </div>
                    
                    <div class="mb-4">
                        <label for="edit_affected" class="block text-sm font-medium text-gray-700">Jarak Terdampak (km)</label>
                        <input type="number" step="0.1" name="affected_distance" id="edit_affected" required class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-3 focus:border-yellow-600 focus:ring-yellow-600">
                    </div>
                    
                    <div class="mb-4 col-span-2">
                        <label for="edit_location" class="block text-sm font-medium text-gray-700">Lokasi</label>
                        <select name="locationId" id="edit_location" required class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-3 focus:border-yellow-600 focus:ring-yellow-600">
                            @foreach ($locations as $loc)
                                <option value="{{ $loc->locationId }}">{{ $loc->location_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="mb-6 col-span-2">
                        <label for="edit_timestamp" class="block text-sm font-medium text-gray-700">Waktu Kejadian</label>
                        <select name="timestampId" id="edit_timestamp" required class="mt-1 block w-full border border-gray-300 rounded-lg shadow-sm p-3 focus:border-yellow-600 focus:ring-yellow-600">
                            @foreach ($timestamps as $ts)
                                <option value="{{ $ts->timestampId }}">{{ $ts->time_value }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="flex justify-end space-x-3 mt-4">
                    <button type="button" onclick="closeModal('editModal')" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold py-2 px-4 rounded-lg transition duration-150">Batal</button>
                    <button type="submit" class="bg-yellow-600 hover:bg-yellow-700 text-white font-semibold py-2 px-4 rounded-lg transition duration-150 shadow-md">Perbarui Data</button>
                </div>
            </form>
        </div>
    </div>


    <script>
        function openModal(id) {
            document.getElementById(id).classList.remove('hidden');
        }

        function closeModal(id) {
            document.getElementById(id).classList.add('hidden');
        }

        function openEditModal(id, magnitude, depth, tsunami, affectedDistance, locationId, timestampId) {
            const form = document.getElementById('editForm');
            
            // Menggunakan route update yang membutuhkan parameter ID
            const base_url = "{{ route('earthquake.update', ['id' => ':id']) }}";
            form.action = base_url.replace(':id', id);

            // 2. Isi nilai-nilai lama
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_magnitude').value = parseFloat(magnitude);
            document.getElementById('edit_depth').value = parseInt(depth);
            document.getElementById('edit_tsunami').value = tsunami.toString(); // Harus string "0" atau "1"
            document.getElementById('edit_affected').value = parseFloat(affectedDistance);
            document.getElementById('edit_location').value = locationId;
            document.getElementById('edit_timestamp').value = timestampId;

            // 3. Tampilkan modal
            openModal('editModal');
        }

        // Event listener untuk tombol edit menggunakan data attributes
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.edit-btn').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    const magnitude = this.getAttribute('data-magnitude');
                    const depth = this.getAttribute('data-depth');
                    const tsunami = this.getAttribute('data-tsunami');
                    const affectedDistance = this.getAttribute('data-affected');
                    const locationId = this.getAttribute('data-location');
                    const timestampId = this.getAttribute('data-timestamp');
                    
                    // Panggil fungsi openEditModal dengan data yang diambil
                    openEditModal(id, magnitude, depth, tsunami, affectedDistance, locationId, timestampId);
                });
            });
        });
    </script>
</body>
</html>