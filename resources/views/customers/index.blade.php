<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Customer</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
</head>
<body class="bg-purple-300 min-h-screen">
    <div class="container mx-auto px-4 py-8 max-w-5xl">
        <h2 class="text-2xl font-bold text-purple-800 mb-6">Daftar Customer</h2>
        <span class="block text-xs text-purple-950"><b>Nama:</b> Asisyah Sarah Azzahra</span>
        <br>
        <span class="block text-xs text-purple-950"><b>NIM:</b> 202402009</span>
<br>

        @if ($message = Session::get('success'))
            <div class="bg-green-100 border border-purple-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ $message }}
            </div>
        @endif

        <div class="bg-white shadow rounded-lg overflow-hidden">
            <div class="p-4 flex flex-col sm:flex-row justify-between items-center gap-4 border-b">

                <form action="{{ route('customers.index') }}" method="GET" class="flex w-full sm:w-auto">
                    <input
                        type="text"
                        name="search"
                        class="border border-gray-300 rounded-l-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 w-full sm:w-64"
                        placeholder="Cari nama customer..."
                        value="{{ request('search') }}"
                    >
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-r-lg transition">Cari</button>
                    <a href="{{ route('customers.index') }}" class="ml-2 bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition">Reset</a>
                </form>


                <a href="{{ route('customers.create') }}" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg transition whitespace-nowrap">
                    + Tambah Customer
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Telepon - Email</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Alamat</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse ($customers as $customer)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 whitespace-nowrap text-md text-gray-900">{{ $customer->customer_code }}</td>
                                <td class="px-auto py-4 whitespace-nowrap text-md font-medium text-gray-900">{{ $customer->customer_name }}
                                     <span class=" block px-auto py-1 text-xs text-center font-semibold rounded-full {{ $customer->status == 1 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $customer->status == 1 ? 'Aktif' : 'Non Aktif' }}
                                    </span>
                                </td>
                                {{-- <td class="px-6 py-4 whitespace-nowrap text-md text-gray-500">{{ $customer->email }}</td> --}}
                                <td class="px-8 py-4 whitespace-nowrap text-md text-gray-500">{{ $customer->phone }}
                                     <span class="block text-xs text-purple-500">{{ $customer->email }}</span>
                                </td>
                                </td>
                                <td class="px-8 py-4 whitespace-nowrap text-md text-gray-500">{{ $customer->province }} , {{ $customer->city }}
                                    <span class="block text-xs text-gray-500">{{ $customer->address }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-md">
                                    <form action="{{ route('customers.destroy', $customer->id) }}" method="POST" class="inline" id="delete-form-{{ $customer->id }}">
                                        @csrf
                                        @method('DELETE')
                                        <a href="{{ route('customers.edit', $customer->id) }}" class="text-yellow-600 hover:text-yellow-800 mr-3 transition">Edit</a>
                                        <button type="button" class="text-red-600 hover:text-red-800 transition" onclick="confirmDelete({{ $customer->id }})">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-4 text-center text-sm text-gray-500">Data tidak ditemukan</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>


            <div class="px-6 py-4 border-t">
               {{-- pagginate nya gajadi ah ga keburu ehehe
                --}}
            </div>
        </div>
    </div>

    {{-- SweetAlert2 JS --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmDelete(id) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            })
        }
    </script>
</body>
</html>
