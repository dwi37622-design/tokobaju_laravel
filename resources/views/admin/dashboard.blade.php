
@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')

<style>
.admin-dashboard {
    padding: 12px 0 35px;
    color: #344054;
}

.admin-dashboard .welcome-banner {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    padding: 30px;
    margin-bottom: 25px;
    border-radius: 18px;
    background: linear-gradient(120deg, #783d59, #d77991);
    color: white;
    box-shadow: 0 8px 24px rgba(120,61,89,.15);
}

.admin-dashboard .welcome-banner small {
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 1.5px;
    color: #ffeaf1;
}

.admin-dashboard .welcome-banner h1 {
    color: white;
    font-size: 28px;
    margin: 10px 0;
}

.admin-dashboard .welcome-banner p {
    color: #fff0f5;
    margin: 0;
    font-size: 14px;
}

.admin-dashboard .welcome-icon {
    font-size: 55px;
}

.admin-dashboard .section-title {
    margin: 25px 0 15px;
}

.admin-dashboard .section-title h2 {
    color: #783d59;
    font-size: 20px;
    margin: 0 0 5px;
}

.admin-dashboard .section-title p {
    color: #8792a3;
    font-size: 13px;
    margin: 0;
}

/* Statistik toko */
.admin-dashboard .stats {
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 24px;
}

.admin-dashboard .stat {
    background: white;
    padding: 22px;
    border: 1px solid #f0e5eb;
    border-top: 4px solid #bd6b8c;
    border-radius: 15px;
    box-shadow: 0 5px 18px rgba(30,41,59,.05);
    transition: .2s ease;
}

.admin-dashboard .stat:hover {
    transform: translateY(-3px);
    box-shadow: 0 9px 22px rgba(30,41,59,.09);
}

.admin-dashboard .stat small {
    display: block;
    color: #778195;
    font-size: 13px;
    margin-bottom: 12px;
}

.admin-dashboard .stat b {
    color: #783d59;
    font-size: 27px;
}

/* Panel pesanan */
.admin-dashboard .card,
.admin-dashboard .card-box {
    background: white;
    padding: 24px;
    border: 1px solid #eee7ec;
    border-radius: 16px;
    box-shadow: 0 5px 18px rgba(30,41,59,.045);
    margin-bottom: 22px;
}

.admin-dashboard .card h3,
.admin-dashboard .card-box h3 {
    color: #783d59;
    margin-top: 0;
}

.admin-dashboard .muted {
    color: #8792a3;
}

/* Tombol tambah produk */
.admin-dashboard .dashboard-actions {
    display: flex;
    justify-content: flex-end;
    margin-top: 20px;
}

.admin-dashboard .add-product-btn {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    padding: 13px 21px;
    border-radius: 10px;
    background: #b65f82;
    color: white;
    text-decoration: none;
    font-weight: 700;
    font-size: 14px;
    box-shadow: 0 5px 13px rgba(182,95,130,.2);
    transition: .2s ease;
}

.admin-dashboard .add-product-btn:hover {
    background: #873f60;
    transform: translateY(-2px);
}

@media(max-width: 1100px) {
    .admin-dashboard .stats {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
}

@media(max-width: 700px) {
    .admin-dashboard .stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .admin-dashboard .welcome-banner {
        padding: 22px;
    }

    .admin-dashboard .welcome-banner h1 {
        font-size: 22px;
    }

    .admin-dashboard .welcome-icon {
        font-size: 36px;
    }
}

@media(max-width: 420px) {
    .admin-dashboard .stats {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="admin-dashboard">

    {{-- HEADER --}}
    <div class="welcome-banner">
        <div>
            <small>FASHION STORE / ADMIN TOKO</small>
            <h1>Dashboard Admin</h1>
            <p>Selamat datang! Kelola produk, stok, dan pesanan toko Anda.</p>
        </div>

        <div class="welcome-icon">🛍️</div>
    </div>

    {{-- JUDUL STATISTIK --}}
    <div class="section-title">
        <h2>Ringkasan Toko</h2>
        <p>Pantau kondisi dan perkembangan toko Fashion Store.</p>
    </div>

    {{-- STATISTIK TETAP MENGGUNAKAN PARTIAL --}}
    @include('partials.shop-stats')

    {{-- PESANAN TERBARU --}}
    <div class="section-title">
        <h2>Aktivitas Toko</h2>
        <p>Akses cepat untuk mengelola produk dan kebutuhan toko.</p>
    </div>

    <div class="card">
        <h3>Pengelolaan Produk</h3>
        <p class="muted">
            Tambahkan produk baru agar pelanggan dapat melihat dan membeli
            koleksi Fashion Store.
        </p>

        <div class="dashboard-actions">
            <a class="add-product-btn"
               href="{{ route('admin.products.create') }}">
                <span>＋</span> Tambah Produk
            </a>
        </div>
    </div>

</div>

@endsection
