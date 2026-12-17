
@extends('layouts.app')
@section('title', $product->exists ? 'Edit Produk' : 'Tambah Produk')

@section('content')
<h1>{{ $product->exists ? 'Edit Produk' : 'Tambah Produk' }}</h1>

<div class="card-box" style="max-width:640px;">
    <form method="POST"
        action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}"
        enctype="multipart/form-data">

        @csrf
        @if ($product->exists)
            @method('PUT')
        @endif

        <div class="form-group">
            <label for="name">Nama produk</label>
            <input type="text" id="name" name="name"
                value="{{ old('name', $product->name) }}"
                required maxlength="150">
            @error('name') <div class="err">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="description">Deskripsi</label>
            <textarea id="description" name="description"
                rows="3" maxlength="2000">{{ old('description', $product->description) }}</textarea>
            @error('description') <div class="err">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="price">Harga (Rp)</label>
            <input type="number" id="price" name="price"
                value="{{ old('price', $product->price) }}"
                required min="0">
            @error('price') <div class="err">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="stock">Stok</label>
            <input type="number" id="stock" name="stock"
                value="{{ old('stock', $product->stock ?? 0) }}"
                required min="0">
            @error('stock') <div class="err">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="image">Foto Produk</label>

            <input type="file"
                id="image"
                name="image"
                accept="image/jpeg,image/png,image/jpg,image/webp">

            <small style="display:block; margin-top:6px; color:#777;">
                Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
            </small>

            @error('image')
                <div class="err">{{ $message }}</div>
            @enderror

            <div style="margin-top:15px;">
                <img id="preview"
                    src="{{ $product->image_url ? (preg_match('/^https?:\/\//i', $product->image_url) ? $product->image_url : asset('storage/'.$product->image_url)) : '' }}"
                    alt="Preview foto produk"
                    style="max-width:200px; max-height:200px; object-fit:cover; border-radius:10px; {{ $product->image_url ? '' : 'display:none;' }}">
            </div>
        </div>

        <button class="btn" type="submit">Simpan</button>
        <a class="btn light" href="{{ route('admin.products.index') }}">Batal</a>
    </form>
</div>

<script>
document.getElementById('image').addEventListener('change', function(event) {
    const file = event.target.files[0];
    const preview = document.getElementById('preview');

    if (file) {
        preview.src = URL.createObjectURL(file);
        preview.style.display = 'block';
    }
});
</script>
@endsection
