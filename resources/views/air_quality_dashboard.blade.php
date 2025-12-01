<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Air Quality Dashboard (CRUD)</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .modal {
            transition: opacity 0.25s ease;
        }
    </style>
</head>
<body class="bg-gray-100 p-8">

    <div class="max-w-7xl mx-auto bg-white p-6 rounded-lg shadow-xl">
        <h1 class="text-3xl font-bold text-gray-800 mb-6 border-b pb-2">
            Dashboard Kualitas Udara (Data Lokal)
        </h1>

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif
        @if (session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        @endif

        <button onclick="openModal('createModal')" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition duration-150 mb-6 shadow-md">
            + Tambah Data Baru
        </button>

        <div class="overflow-x-auto shadow-md rounded-lg">
            <table class="min-w-full bg-white">
                <thead class="bg-gray-200 text-gray-700 uppercase text-sm leading-normal">
                    <tr>
                        <th class="py-3 px-6 text-left">ID</th>
                        <th class="py-3 px-6 text-left">Lokasi</th>
                        <th class="py-3 px-6 text-left">PM2.5 (µg/m³)</th>
                        <th class="py-3 px-6 text-left">Waktu Pengukuran</th>
                        <th class="py-3 px-6 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-gray-600 text-sm font-light">
                    @forelse ($airQualities as $data)
                        <tr class="border-b border-gray-200 hover:bg-gray-100">
                            <td class="py-3 px-6 text-left whitespace-nowrap">{{ $data->air_qualityId }}</td>
                            <td class="py-3 px-6 text-left">{{ $data->location->location_name ?? 'N/A' }}</td>
                            <td class="py-3 px-6 text-left font-bold">{{ number_format($data->pm25_value, 2) }}</td>
                            <td class="py-3 px-6 text-left">{{ $data->timestamp->time_value ?? 'N/A' }}</td>
                            <td class="py-3 px-6 text-center">
                                <button 
                                    class="edit-btn bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-1 px-3 rounded text-xs transition duration-150 mr-2"
                                    data-id="{{ $data->air_qualityId }}"
                                    data-pm25="{{ $data->pm25_value }}"
                                    data-location="{{ $data->locationId }}"
                                    data-timestamp="{{ $data->timestampId }}">
                                    Edit
                                </button>
                                
                                <form action="{{ route('air-quality.destroy', $data->air_qualityId) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white font-bold py-1 px-3 rounded text-xs transition duration-150">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-4 text-center text-gray-500">
                                Belum ada data Kualitas Udara yang tersimpan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Tambah Data -->
    <div id="createModal" class="modal fixed inset-0 bg-gray-600 bg-opacity-50 hidden flex items-center justify-center">
        <div class="bg-white p-6 rounded-lg shadow-xl w-full max-w-md">
            <h3 class="text-xl font-semibold mb-4 border-b pb-2">Tambah Data Baru</h3>
            <!-- Form Create sudah benar karena menggunakan air-quality.store yang tidak butuh parameter ID -->
            <form action="{{ route('air-quality.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label for="create_id" class="block text-sm font-medium text-gray-700">ID Kualitas Udara</label>
                    <input type="text" name="air_qualityId" id="create_id" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                </div>
                <div class="mb-4">
                    <label for="create_pm25" class="block text-sm font-medium text-gray-700">Nilai PM2.5</label>
                    <input type="number" step="0.01" name="pm25_value" id="create_pm25" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                </div>
                <div class="mb-4">
                    <label for="create_location" class="block text-sm font-medium text-gray-700">Lokasi</label>
                    <select name="locationId" id="create_location" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                        @foreach ($locations as $loc)
                            <option value="{{ $loc->locationId }}">{{ $loc->location_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-6">
                    <label for="create_timestamp" class="block text-sm font-medium text-gray-700">Waktu Pengukuran</label>
                    <select name="timestampId" id="create_timestamp" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                        @foreach ($timestamps as $ts)
                            <option value="{{ $ts->timestampId }}">{{ $ts->time_value }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeModal('createModal')" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded transition duration-150">Batal</button>
                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded transition duration-150">Simpan</button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Modal Edit Data -->
    <div id="editModal" class="modal fixed inset-0 bg-gray-600 bg-opacity-50 hidden flex items-center justify-center">
        <div class="bg-white p-6 rounded-lg shadow-xl w-full max-w-md">
            <h3 class="text-xl font-semibold mb-4 border-b pb-2">Edit Data Kualitas Udara</h3>
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <label for="edit_id" class="block text-sm font-medium text-gray-700">ID Kualitas Udara</label>
                    <input type="text" name="air_qualityId_display" id="edit_id" disabled class="mt-1 block w-full border border-gray-300 bg-gray-50 rounded-md shadow-sm p-2">
                </div>
                <div class="mb-4">
                    <label for="edit_pm25" class="block text-sm font-medium text-gray-700">Nilai PM2.5</label>
                    <input type="number" step="0.01" name="pm25_value" id="edit_pm25" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                </div>
                <div class="mb-4">
                    <label for="edit_location" class="block text-sm font-medium text-gray-700">Lokasi</label>
                    <select name="locationId" id="edit_location" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                        @foreach ($locations as $loc)
                            <option value="{{ $loc->locationId }}">{{ $loc->location_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-6">
                    <label for="edit_timestamp" class="block text-sm font-medium text-gray-700">Waktu Pengukuran</label>
                    <select name="timestampId" id="edit_timestamp" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                        @foreach ($timestamps as $ts)
                            <option value="{{ $ts->timestampId }}">{{ $ts->time_value }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeModal('editModal')" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded transition duration-150">Batal</button>
                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded transition duration-150">Perbarui</button>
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

        function openEditModal(id, pm25, locationId, timestampId) {
            const form = document.getElementById('editForm');
            
            // PERBAIKAN: Ambil base URL dari route 'store' yang tidak membutuhkan parameter ID
            const base_url = "{{ route('air-quality.store') }}"; 
            
            // Tambahkan ID ke base URL: /dashboard/air-quality/1
            form.action = base_url + '/' + id; 

            // 2. Isi nilai-nilai lama
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_pm25').value = parseFloat(pm25);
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
                    const pm25 = this.getAttribute('data-pm25');
                    const locationId = this.getAttribute('data-location');
                    const timestampId = this.getAttribute('data-timestamp');
                    // Panggil fungsi openEditModal dengan data yang diambil
                    openEditModal(id, pm25, locationId, timestampId);
                });
            });
        });
    </script>
</body>
</html>