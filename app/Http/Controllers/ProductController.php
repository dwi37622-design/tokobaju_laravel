<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/** Kelola produk (admin & super admin). */
class ProductController extends Controller
{
    private function rules(): array
    {
        return [
            'name' => 'required|string|max:150',
            'description' => 'nullable|string|max:2000',
            'price' => 'required|integer|min:0|max:100000000',
            'stock' => 'required|integer|min:0|max:100000',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    public function index()
    {
        return view('admin.products.index', [
            'products' => Product::latest()->paginate(10)
        ]);
    }

    public function create()
    {
        return view('admin.products.form', [
            'product' => new Product()
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());

        // Upload foto jika ada.
        if ($request->hasFile('image')) {
            $validated['image_url'] = $request->file('image')
                ->store('products', 'public');
        }

        unset($validated['image']);

        Product::create($validated);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        return view('admin.products.form', [
            'product' => $product
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate($this->rules());

        // Ganti foto hanya jika pengguna memilih foto baru.
        if ($request->hasFile('image')) {

            // Hapus foto lama jika tersimpan secara lokal.
            if (
                $product->image_url &&
                !preg_match('/^https?:\/\//i', $product->image_url)
            ) {
                Storage::disk('public')->delete($product->image_url);
            }

            $validated['image_url'] = $request->file('image')
                ->store('products', 'public');
        }

        unset($validated['image']);

        $product->update($validated);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        // Hapus foto lokal ketika produk dihapus.
        if (
            $product->image_url &&
            !preg_match('/^https?:\/\//i', $product->image_url)
        ) {
            Storage::disk('public')->delete($product->image_url);
        }

        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}
