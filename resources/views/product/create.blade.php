<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tambah Produk Baru</h2>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto">
        <div class="bg-white p-6 rounded shadow">
            <form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-4">
                    <label class="block mb-1 font-medium text-gray-700">Nama</label>
                    <input type="text" name="name" value="{{ old('name') }}" class="w-full border rounded p-2" required>
                    @error('name') <small class="text-red-600">{{ $message }}</small> @enderror
                </div>

                <div class="mb-4">
                    <label class="block mb-1 font-medium text-gray-700">Gambar</label>
                    <input type="file" name="image" accept="image/*" class="w-full border rounded p-2">
                    @error('image') <small class="text-red-600">{{ $message }}</small> @enderror
                </div>

                <div class="mb-4">
                    <label class="block mb-1 font-medium text-gray-700">Descriptions</label>
                    <input type="text" name="descriptions" value="{{ old('descriptions') }}" class="w-full border rounded p-2" required>
                    @error('descriptions') <small class="text-red-600">{{ $message }}</small> @enderror
                </div>

                <div class="mb-4">
                    <label class="block mb-1 font-medium text-gray-700">Price</label>
                    <input type="text" name="price" id="price" value="{{ old('price') }}" placeholder="Rp 0" class="w-full border rounded p-2" required>
                    @error('price') <small class="text-red-600">{{ $message }}</small> @enderror
                </div>

                <div class="mb-4">
                    <label class="block mb-1 font-medium text-gray-700">Stock</label>
                    <input type="number" name="stock" value="{{ old('stock', 0) }}" class="w-full border rounded p-2" required>
                    @error('stock') <small class="text-red-600">{{ $message }}</small> @enderror
                </div>

                <div class="mt-6">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow font-medium">Simpan Produk</button>
                    <a href="{{ route('product.index') }}" class="ml-2 text-gray-600 hover:underline">Batal</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        const hargaInput = document.getElementById('price');
        function formatRupiah(angka, prefix) {
            let number_string = angka.replace(/[^,\d]/g, '').toString(),
                split = number_string.split(','),
                sisa = split[0].length % 3,
                rupiah = split[0].substr(0, sisa),
                ribuan = split[0].substr(sisa).match(/\d{3}/gi);

            if (ribuan) {
                let separator = sisa ? '.' : '';
                rupiah += separator + ribuan.join('.');
            }
            rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
            return prefix == undefined ? rupiah : (rupiah ? 'Rp ' + rupiah : '');
        }

        hargaInput.addEventListener('keyup', function(e) {
            this.value = formatRupiah(this.value, 'Rp ');
        });
    </script>
</x-app-layout>