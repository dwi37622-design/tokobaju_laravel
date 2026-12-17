@extends('layouts.app')

@section('title', 'Belanja')

@section('content')

<style>
    .customer-dashboard {
        color: #49343d;
    }

    .customer-dashboard .welcome-user {
        padding: 30px;
        margin-bottom: 25px;
        border-radius: 18px;
        color: #fff;
        background: linear-gradient(120deg, #783d59, #d77991);
        box-shadow: 0 8px 24px rgba(120, 61, 89, .15);
    }

    .customer-dashboard .welcome-user small {
        color: #ffeaf1;
        font-weight: 700;
        letter-spacing: 1.5px;
    }

    .customer-dashboard .welcome-user h1 {
        color: #fff;
        margin: 10px 0;
        font-size: 28px;
    }

    .customer-dashboard .welcome-user p {
        color: #fff0f5;
        margin: 0;
    }

    .customer-dashboard .stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 28px;
    }

    .customer-dashboard .stat {
        background: #fff;
        border: 1px solid #f1dce4;
        border-radius: 15px;
        padding: 22px;
        box-shadow: 0 5px 18px rgba(80, 40, 55, .05);
    }

    .customer-dashboard .stat small {
        display: block;
        color: #866b76;
        margin-bottom: 10px;
    }

    .customer-dashboard .stat b {
        color: #783d59;
        font-size: 23px;
    }

    .customer-dashboard .toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 20px;
    }

    .customer-dashboard .toolbar h2 {
        color: #633b49;
        margin: 0;
    }

    .customer-dashboard .search-form {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .customer-dashboard .search-form input {
        min-width: 220px;
        padding: 10px 13px;
        border: 1px solid #e8cbd6;
        border-radius: 9px;
        outline: none;
    }

    .customer-dashboard .search-form input:focus {
        border-color: #b75d7c;
        box-shadow: 0 0 0 3px rgba(183, 93, 124, .1);
    }

    .customer-dashboard .btn {
        display: inline-block;
        padding: 10px 16px;
        border: none;
        border-radius: 9px;
        background: #8b4965;
        color: #fff;
        text-decoration: none;
        cursor: pointer;
        font-weight: 600;
    }

    .customer-dashboard .btn:hover {
        background: #69344d;
    }

    .customer-dashboard .products {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 20px;
    }

    .customer-dashboard .product {
        overflow: hidden;
        background: #fff;
        border: 1px solid #f0dce4;
        border-radius: 15px;
        padding: 13px;
        box-shadow: 0 5px 18px rgba(80, 40, 55, .06);
        transition: transform .2s, box-shadow .2s;
    }

    .customer-dashboard .product:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px rgba(80, 40, 55, .12);
    }

    .customer-dashboard .product img {
        width: 100%;
        height: 220px;
        object-fit: cover;
        border-radius: 10px;
        background: #f9edf2;
    }

    .customer-dashboard .product h3 {
        color: #633b49;
        font-size: 17px;
        margin: 13px 0 8px;
    }

    .customer-dashboard .product .price {
        color: #a5486b;
        font-weight: 700;
        font-size: 18px;
        margin: 0 0 8px;
    }

    .customer-dashboard .product .muted {
        color: #887780;
        font-size: 13px;
    }

    .customer-dashboard .empty-products {
        background: #fff;
        border: 1px dashed #d9a9bb;
        border-radius: 14px;
        padding: 30px;
        text-align: center;
        color: #866b76;
    }

    .customer-dashboard .badge.red {
        display: inline-block;
        background: #fde8eb;
        color: #b4233d;
        border-radius: 7px;
        padding: 7px 11px;
        font-size: 12px;
        font-weight: 700;
    }

    @media (max-width: 700px) {
        .customer-dashboard .stats {
            grid-template-columns: 1fr;
        }

        .customer-dashboard .welcome-user {
            padding: 22px;
        }

        .customer-dashboard .welcome-user h1 {
            font-size: 23px;
        }

        .customer-dashboard .toolbar {
            align-items: stretch;
        }

        .customer-dashboard .search-form {
            width: 100%;
        }

        .customer-dashboard .search-form input {
            min-width: 0;
            flex: 1;
        }
    }
</style>

<div class="customer-dashboard">

    {{-- Sambutan Pengguna --}}
    <div class="welcome-user">
        <small>FASHION STORE / PELANGGAN</small>

        <h1>
            Selamat Datang, {{ auth()->user()->name }}! 👋
        </h1>

        <p>
            Senang melihat Anda kembali. Temukan koleksi fashion favorit Anda hari ini.
        </p>
    </div>

    {{-- Statistik Pengguna --}}
    <div class="stats">
        <div class="stat">
            <small>Isi Keranjang</small>
            <b>{{ $cartCount }} item</b>
        </div>

        <div class="stat">
            <small>Total Pesanan</small>
            <b>{{ $orderCount }}</b>
        </div>

        <div class="stat">
            <small>Total Belanja</small>
            <b>Rp{{ number_format($totalSpent, 0, ',', '.') }}</b>
        </div>
    </div>

    {{-- Judul dan Pencarian Produk --}}
    <div class="toolbar">
        <h2>🛍️ Produk Fashion</h2>

        <form class="search-form" method="GET"
              action="{{ route('pengguna.dashboard') }}">

            <input
                type="text"
                name="q"
                value="{{ $search }}"
                placeholder="Cari produk..."
                maxlength="100"
            >

            <button class="btn" type="submit">
                Cari
            </button>
        </form>
    </div>

    {{-- Daftar Produk --}}
    @if ($products->isEmpty())

        <div class="empty-products">
            <h3>Produk tidak ditemukan</h3>
            <p>Coba gunakan kata kunci pencarian yang berbeda.</p>
        </div>

    @else

        <div class="products">

            @foreach ($products as $p)

                @php
                    $imageValue = trim((string) $p->image_url);
                    $imageSrc = 'https://placehold.co/400x300?text=Fashion';

                    if ($imageValue !== '') {
                        if (filter_var($imageValue, FILTER_VALIDATE_URL)) {
                            $imageSrc = $imageValue;
                        } else {
                            $imagePath = ltrim(
                                str_replace('\\', '/', $imageValue),
                                '/'
                            );

                            if (str_starts_with($imagePath, 'public/')) {
                                $imagePath = substr($imagePath, 7);
                            }

                            if (str_starts_with($imagePath, 'storage/')) {
                                $imageSrc = asset($imagePath);
                            } else {
                                if (!str_starts_with($imagePath, 'products/')) {
                                    $imagePath = 'products/' . basename($imagePath);
                                }

                                $imageSrc = asset('storage/' . $imagePath);
                            }
                        }
                    }
                @endphp

                <div class="product">

                    <img
                        src="{{ $imageSrc }}"
                        alt="{{ $p->name }}"
                        onerror="this.onerror=null;this.src='https://placehold.co/400x300?text=Fashion';"
                    >

                    <h3>{{ $p->name }}</h3>

                    <p class="price">
                        Rp{{ number_format($p->price, 0, ',', '.') }}
                    </p>

                    <p class="muted">
                        Stok: {{ $p->stock }}
                    </p>

                    @if ($p->stock > 0)

                        <form method="POST"
                              action="{{ route('pengguna.cart.add', $p) }}">

                            @csrf

                            <button class="btn" type="submit">
                                + Keranjang
                            </button>

                        </form>

                    @else

                        <span class="badge red">
                            Stok habis
                        </span>

                    @endif

                </div>

            @endforeach

        </div>

    @endif

</div>

@endsection
