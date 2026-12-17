<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fashion Store | Toko Baju</title>

    <!-- Menghubungkan CSS utama -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    <!-- Navbar -->
    <nav>
        <div class="logo">Fashion Store</div>

        <div>
            <a href="/home">Home</a>
            <a href="#produk">Produk</a>
            <a href="#kontak">Kontak</a>
        </div>
    </nav>

    <!-- Banner -->
    <section class="hero">
        <div>
            <h1>Temukan Gaya<br>Fashion Terbaikmu!</h1>

            <p>
                Tampil lebih percaya diri dengan koleksi
                pakaian terbaru dan berkualitas.
            </p>

            <a href="#produk" class="btn">Belanja Sekarang</a>
        </div>

        <img
            src="https://images.unsplash.com/photo-1483985988355-763728e1935b?w=600"
            alt="Fashion">
    </section>

    <!-- Produk dari Database -->
    <section class="container" id="produk">

        <h2>Produk Terbaru</h2>

        <div class="products">

            @forelse ($products as $product)

                <div class="card">

                    @if ($product->image_url)

                        <img
                            src="{{ preg_match('/^https?:\/\//i', $product->image_url)
                                ? $product->image_url
                                : asset('storage/' . $product->image_url) }}"
                            alt="{{ $product->name }}">

                    @else

                        <div class="no-image">
                            Foto belum tersedia
                        </div>

                    @endif

                    <h3>{{ $product->name }}</h3>

                    <p class="price">
                        Rp{{ number_format($product->price, 0, ',', '.') }}
                    </p>

                    <p class="stock">
                        Stok: {{ $product->stock }}
                    </p>

                    <a href="#kontak" class="btn">
                        Beli Sekarang
                    </a>

                </div>

            @empty

                <div class="empty">
                    Belum ada produk tersedia.
                </div>

            @endforelse

        </div>
    </section>

    <!-- Kontak -->
    <footer id="kontak">
        <h3>Fashion Store</h3>
        <p>Belanja Fashion Mudah dan Nyaman</p>
        <p>&copy; 2026 Fashion Store. All Rights Reserved.</p>
    </footer>

</body>
</html>
