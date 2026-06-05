{{-- resources/views/product/show.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Produk
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Gambar Produk --}}
                    <div class="flex justify-center items-center bg-gray-50 p-4 rounded border">
                        @if ($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="max-w-full h-auto rounded shadow-sm max-h-80 object-cover">
                        @else
                            <div class="text-gray-400 italic py-20">No Image Available</div>
                        @endif
                    </div>

                    {{-- Informasi Detail Produk --}}
                    <div class="flex flex-col justify-between">
                        <div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ $product->name }}</h3>
                            <p class="text-xl font-semibold text-blue-600 mb-4">{{ $product->format_price }}</p>
                            
                            <hr class="my-4">

                            <div class="mb-4">
                                <span class="text-sm font-medium text-gray-500 block">Deskripsi:</span>
                                <p class="text-gray-700 mt-1 whitespace-pre-line">{{ $product->descriptions }}</p>
                            </div>

                            <div class="mb-4">
                                <span class="text-sm font-medium text-gray-500 block">Status Stok:</span>
                                @if ($product->stock <= 0)
                                    <span class="inline-block bg-red-100 text-red-800 text-xs font-semibold px-3 py-1 rounded-full mt-1 border border-red-200">Habis</span>
                                @else
                                    <span class="inline-block bg-green-100 text-green-800 text-xs font-semibold px-3 py-1 rounded-full mt-1 border border-green-200">{{ $product->stock }} pcs tersedia</span>
                                @endif
                            </div>
                        </div>

                        {{-- Tombol Navigasi Kembali --}}
                        <div class="mt-6 pt-4 border-t flex space-x-2">
                            <a href="{{ route('product.edit', $product->id) }}" class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded text-sm shadow transition text-center flex-1">
                                Edit
                            </a>
                            <a href="{{ route('product.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded text-sm shadow transition text-center flex-1">
                                Kembali
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>