{{-- resources/views/product/cetak.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Cetak Data Produk</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        .title {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 20px;
            text-transform: uppercase;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
            text-align: center;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .img-product {
            width: 60px;
            height: 60px;
            object-cover: cover;
        }
    </style>
</head>
<body>

    <div class="title">
        Laporan Data Produk
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%">No</th>
                <th style="width: 25%">Nama Produk</th>
                <th style="width: 15%">Gambar</th>
                <th style="width: 35%">Deskripsi</th>
                <th style="width: 12%">Harga</th>
                <th style="width: 8%">Stok</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($product as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td><strong>{{ $item->name }}</strong></td>
                    <td class="text-center">
                        @if ($item->image && file_exists(storage_path('app/public/' . $item->image)))
                            <img src="{{ public_path('storage/' . $item->image) }}" class="img-product" alt="Product Image">
                        @else
                            <span style="color: #888; font-style: italic; font-size: 10px;">No Image</span>
                        @endif
                    </td>
                    <td>{{ $item->descriptions }}</td>
                    <td class="text-right">{{ $item->format_price }}</td>
                    <td class="text-center">
                        @if ($item->stock <= 0)
                            <span style="color: red; font-weight: bold;">Habis</span>
                        @else
                            {{ $item->stock }} pcs
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center" style="font-style: italic; color: #666; padding: 20px;">
                        Data produk tidak ditemukan atau masih kosong.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>