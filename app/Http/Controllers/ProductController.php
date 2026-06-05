<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    public function index()
    {
        $product = Product::all();
        return view('product.index', compact('product'));
    }

    public function create()
    {
        return view('product.create');
    }

    public function store(Request $request)
    {
        $input = $request->all();

        // PEMBERSIHAN RUPIAH: Mengubah "Rp 150.000" -> 150000 murni
        if (isset($input['price'])) {
            $cleanPrice = preg_replace('/[^0-9]/', '', $input['price']);
            $input['price'] = (int) $cleanPrice;
        }

        $validator = Validator::make($input, [
            'name'         => 'required|string|max:255',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'descriptions' => 'required|string|max:1000',
            'price'        => 'required|numeric|min:0',
            'stock'        => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $validatedData = $validator->validated();

        if ($request->hasFile('image')) {
            $validatedData['image'] = $request->file('image')->store('products', 'public');
        }

        $validatedData['stock'] = $validatedData['stock'] ?? 0;

        Product::create($validatedData);

        return redirect()->route('product.index')->with('success', 'Data Product berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('product.edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $input = $request->all();

        if (isset($input['price'])) {
            $cleanPrice = preg_replace('/[^0-9]/', '', $input['price']);
            $input['price'] = (int) $cleanPrice;
        }

        $validator = Validator::make($input, [
            'name'         => 'required|string|max:255',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'descriptions' => 'required|string',
            'price'        => 'required|numeric|min:0',
            'stock'        => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $validatedData = $validator->validated();

        if ($request->hasFile('image')) {
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            $validatedData['image'] = $request->file('image')->store('products', 'public');
        } else {
            $validatedData['image'] = $product->image;
        }

        $product->update($validatedData);

        return redirect()->route('product.index')->with('success', 'Data Product berhasil diperbarui!');
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('product.show', compact('product'));
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('product.index')->with('success', 'Data Product berhasil dihapus!');
    }

    public function cetakPdf()
    {
        $product = Product::all();
        $pdf = Pdf::loadView('product.cetak', ['product' => $product])->setPaper('a4', 'landscape');
        return $pdf->download('data-product.pdf');
    }
}