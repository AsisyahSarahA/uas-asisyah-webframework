<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Customer</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-purple-950 mx-auto px-4 py-8 max-w-3xl">
        <h2 class="text-2xl font-bold text-purple-100 mb-6">Tambah Customer</h2>

        <div class="bg-white shadow rounded-lg p-6">
            <form action="{{ route('customers.store') }}" method="POST">
                @csrf

       
                <div class="mb-4">
                    <label class="block text-purple-700 text-sm font-medium mb-2">Kode Customer <span
                            class="text-red-500">*</span></label>
                    <input type="text" name="customer_code" value="{{ old('customer_code') }}"
                        class="w-full px-4 py-2 border @error('customer_code') border-red-500 @else border-purple-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('customer_code')
                        <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

  
                <div class="mb-4">
                    <label class="block text-purple-700 text-sm font-medium mb-2">Nama Customer <span
                            class="text-red-500">*</span></label>
                    <input type="text" name="customer_name" value="{{ old('customer_name') }}"
                        class="w-full px-4 py-2 border @error('customer_name') border-red-500 @else border-purple-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('customer_name')
                        <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

          
                <div class="mb-4">
                    <label class="block text-purple-700 text-sm font-medium mb-2">Email <span
                            class="text-red-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email') }}"
                        class="w-full px-4 py-2 border @error('email') border-red-500 @else border-purple-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('email')
                        <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

     
                <div class="mb-4">
                    <label class="block text-purple-700 text-sm font-medium mb-2">Telepon <span
                            class="text-red-500">*</span></label>
                    <input type="text" name="phone" value="{{ old('phone') }}"
                        class="w-full px-4 py-2 border @error('phone') border-red-500 @else border-purple-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('phone')
                        <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

   
                <div class="mb-4">
                    <label class="block text-purple-700 text-sm font-medium mb-2">Alamat <span
                            class="text-red-500">*</span></label>
                    <textarea name="address" rows="3"
                        class="w-full px-4 py-2 border @error('address') border-red-500 @else border-purple-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('address') }}</textarea>
                    @error('address')
                        <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

    
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-4">
                    <div>
                        <label class="block text-purple-700 text-sm font-medium mb-2">Kota <span
                                class="text-red-500">*</span></label>
                        <input type="text" name="city" value="{{ old('city') }}"
                            class="w-full px-4 py-2 border @error('city') border-red-500 @else border-purple-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('city')
                            <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-purple-700 text-sm font-medium mb-2">Provinsi <span
                                class="text-red-500">*</span></label>
                        <input type="text" name="province" value="{{ old('province') }}"
                            class="w-full px-4 py-2 border @error('province') border-red-500 @else border-purple-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('province')
                            <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-purple-700 text-sm font-medium mb-2">Kode Pos <span
                                class="text-red-500">*</span></label>
                        <input type="text" name="postal_code" value="{{ old('postal_code') }}"
                            class="w-full px-4 py-2 border @error('postal_code') border-red-500 @else border-purple-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('postal_code')
                            <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

             
                <div class="mb-6">
                    <label class="block text-purple-700 text-sm font-medium mb-2">Status</label>
                    <select name="status"
                        class="w-full px-4 py-2 border @error('status') border-red-500 @else border-purple-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="1" {{ old('status') == 1 ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ old('status') == 0 ? 'selected' : '' }}>Non Aktif</option>
                    </select>
                    @error('status')
                        <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

          
                <div class="flex gap-3">
                    <button type="submit"
                        class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-2 rounded-lg transition">Simpan</button>
                    <a href="{{ route('customers.index') }}"
                        class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg transition">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</body>

</html>
