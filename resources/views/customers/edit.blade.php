<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Customer</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-purple-950 min-h-screen">
    <div class="container mx-auto px-4 py-8 max-w-3xl">
        <h2 class="text-2xl font-bold text-purple-300 mb-6">Edit Customer</h2>

        <div class="bg-white shadow rounded-lg p-6">
            <form action="{{ route('customers.update', $customer->id) }}" method="POST">
                @csrf
                @method('PUT')

              
                <div class="mb-4">
                    <label class="block text-purple-700 text-sm font-medium mb-2">Kode Customer <span class="text-red-500">*</span></label>
                    <input type="text" name="customer_code" value="{{ old('customer_code', $customer->customer_code) }}"
                        class="w-full px-4 py-2 border @error('customer_code') border-red-500 @else border-purple-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required>
                    @error('customer_code')
                        <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

               
                <div class="mb-4">
                    <label class="block text-purple-700 text-sm font-medium mb-2">Nama Customer <span class="text-red-500">*</span></label>
                    <input type="text" name="customer_name" value="{{ old('customer_name', $customer->customer_name) }}"
                        class="w-full px-4 py-2 border @error('customer_name') border-red-500 @else border-purple-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required>
                    @error('customer_name')
                        <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-purple-700 text-sm font-medium mb-2">Email <span class="text-red-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email', $customer->email) }}"
                        class="w-full px-4 py-2 border @error('email') border-red-500 @else border-purple-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required>
                    @error('email')
                        <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

               
                <div class="mb-4">
                    <label class="block text-purple-700 text-sm font-medium mb-2">Telepon <span class="text-red-500">*</span></label>
                    <input type="text" name="phone" value="{{ old('phone', $customer->phone) }}"
                        class="w-full px-4 py-2 border @error('phone') border-red-500 @else border-purple-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required>
                    @error('phone')
                        <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                
                <div class="mb-4">
                    <label class="block text-purple-700 text-sm font-medium mb-2">Alamat <span class="text-red-500">*</span></label>
                    <textarea name="address" rows="3"
                        class="w-full px-4 py-2 border @error('address') border-red-500 @else border-purple-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required>{{ old('address', $customer->address) }}</textarea>
                    @error('address')
                        <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-4">
                    <div>
                        <label class="block text-purple-700 text-sm font-medium mb-2">Kota <span class="text-red-500">*</span></label>
                        <input type="text" name="city" value="{{ old('city', $customer->city) }}"
                            class="w-full px-4 py-2 border @error('city') border-red-500 @else border-purple-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>
                        @error('city')
                            <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-purple-700 text-sm font-medium mb-2">Provinsi <span class="text-red-500">*</span></label>
                        <input type="text" name="province" value="{{ old('province', $customer->province) }}"
                            class="w-full px-4 py-2 border @error('province') border-red-500 @else border-purple-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>
                        @error('province')
                            <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-purple-700 text-sm font-medium mb-2">Kode Pos <span class="text-red-500">*</span></label>
                        <input type="text" name="postal_code" value="{{ old('postal_code', $customer->postal_code) }}"
                            class="w-full px-4 py-2 border @error('postal_code') border-red-500 @else border-purple-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>
                        @error('postal_code')
                            <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="mb-6">
                    <label class="block text-purple-700 text-sm font-medium mb-2">Status</label>
                    <select name="status"
                        class="w-full px-4 py-2 border @error('status') border-red-500 @else border-purple-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="1" {{ old('status', $customer->status) == 1 ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ old('status', $customer->status) == 0 ? 'selected' : '' }}>Non Aktif</option>
                    </select>
                    @error('status')
                        <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

               
                <div class="flex gap-3">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition">Update</button>
                    <a href="{{ route('customers.index') }}" class="bg-gray-500 hover:bg-gary-600 text-white px-6 py-2 rounded-lg transition">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
