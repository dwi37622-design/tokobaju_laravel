<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') | Fashion Store</title>

    @include('partials.style')
</head>
<body>

@php
    $u = auth()->user();
@endphp

{{-- ================================================
     NAVIGASI
================================================= --}}

<nav class="top">

    <a class="logo" href="{{ $u->homePath() }}">
        Fashion Store
    </a>

    <div class="menu">

        @if ($u->role === 'pengguna')

            <a href="{{ route('pengguna.dashboard') }}"
               class="{{ request()->routeIs('pengguna.dashboard') ? 'active' : '' }}">
                Belanja
            </a>

            <a href="{{ route('pengguna.cart') }}"
               class="{{ request()->routeIs('pengguna.cart') ? 'active' : '' }}">
                Keranjang
            </a>

            <a href="{{ route('pengguna.orders') }}"
               class="{{ request()->routeIs('pengguna.orders*') ? 'active' : '' }}">
                Pesanan Saya
            </a>

        @else

            @if ($u->role === 'super_admin')

                <a href="{{ route('superadmin.dashboard') }}"
                   class="{{ request()->routeIs('superadmin.dashboard') ? 'active' : '' }}">
                    Dashboard
                </a>

            @else

                <a href="{{ route('admin.dashboard') }}"
                   class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    Dashboard
                </a>

            @endif

            <a href="{{ route('admin.products.index') }}"
               class="{{ request()->routeIs('admin.products*') ? 'active' : '' }}">
                Produk
            </a>

            <a href="{{ route('admin.orders.index') }}"
               class="{{ request()->routeIs('admin.orders*') ? 'active' : '' }}">
                Pesanan
            </a>

            @if ($u->role === 'super_admin')

                <a href="{{ route('superadmin.transactions.index') }}"
                   class="{{ request()->routeIs('superadmin.transactions*') ? 'active' : '' }}">
                    Transaksi
                </a>

                <a href="{{ route('superadmin.reports.index') }}"
                   class="{{ request()->routeIs('superadmin.reports*') ? 'active' : '' }}">
                    Laporan Penjualan
                </a>

                <a href="{{ route('superadmin.users.index') }}"
                   class="{{ request()->routeIs('superadmin.users*') ? 'active' : '' }}">
                    Pengguna
                </a>

                <a href="{{ route('superadmin.login-history') }}"
                   class="{{ request()->routeIs('superadmin.login-history') ? 'active' : '' }}">
                    Riwayat Login
                </a>

            @endif

        @endif

        <span class="who">
            {{ $u->name }}

            <span class="role-badge">
                {{ $u->roleLabel() }}
            </span>
        </span>

        <form method="POST"
              action="{{ route('logout') }}"
              class="inline">

            @csrf

            <button type="submit" class="btn sm sec">
                Keluar
            </button>

        </form>

    </div>
</nav>

{{-- ================================================
     KONTEN HALAMAN
================================================= --}}

<main class="wrap">

    @include('partials.alerts')

    @yield('content')

</main>

{{-- ================================================
     FOOTER
================================================= --}}

<footer class="site">

    &copy; {{ date('Y') }} Fashion Store &middot;

    <a href="{{ route('terms') }}" target="_blank">
        Terms of Service
    </a>

    &middot;

    <a href="{{ route('privacy') }}" target="_blank">
        Privacy Policy
    </a>

</footer>

{{-- ================================================
     TAMPILAN TAB TERKUNCI
================================================= --}}

<style>
    #active-tab-lock {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 999999;
        background: rgba(15, 23, 42, .97);
        color: #fff;
        align-items: center;
        justify-content: center;
        padding: 24px;
        text-align: center;
    }

    #active-tab-lock.show {
        display: flex;
    }

    #active-tab-lock .lock-content {
        width: 100%;
        max-width: 480px;
        padding: 32px;
        border-radius: 16px;
        background: #1e293b;
        box-shadow: 0 15px 45px rgba(0, 0, 0, .3);
    }

    #active-tab-lock h2 {
        margin-top: 0;
        color: #f87171;
    }

    #active-tab-lock p {
        line-height: 1.7;
        color: #e2e8f0;
    }
</style>

<div id="active-tab-lock" role="alertdialog" aria-modal="true">

    <div class="lock-content">

        <h2>Aktivitas Tab Dikunci</h2>

        <p>
            Akun Anda telah dibuka di tab lain.
            Silakan lanjutkan aktivitas pada tab terbaru.
        </p>

        <p>
            Tab ini tidak dapat digunakan lagi.
        </p>

    </div>

</div>

{{-- ================================================
     JAVASCRIPT SATU TAB AKTIF
================================================= --}}

<script>
(function () {

    'use strict';

    const storageKey = 'fashion_store_active_tab_id';

    const claimUrl = @json(route('tab.claim'));
    const statusUrl = @json(route('tab.status'));

    const csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        .content;

    let tabId = sessionStorage.getItem(storageKey);

    let locked = false;
    let polling = null;

    const originalFetch = window.fetch.bind(window);

    const channel = ('BroadcastChannel' in window)
        ? new BroadcastChannel('fashion_store_active_tab')
        : null;


    // =============================================
    // MEMBUAT IDENTITAS TAB
    // =============================================

    function createTabId() {

        if (
            window.crypto &&
            typeof window.crypto.randomUUID === 'function'
        ) {
            return window.crypto.randomUUID();
        }

        const bytes = new Uint8Array(24);

        window.crypto.getRandomValues(bytes);

        return Array.from(bytes)
            .map(byte => byte.toString(16).padStart(2, '0'))
            .join('');
    }


    // =============================================
    // MENGUNCI TAB LAMA
    // =============================================

    function lockTab() {

        if (locked) return;

        locked = true;

        if (polling !== null) {
            clearInterval(polling);
            polling = null;
        }

        // Hentikan timer idle.
        window.dispatchEvent(
            new Event('fashion-store-tab-locked')
        );

        // Tampilkan pemberitahuan.
        const overlay = document.getElementById(
            'active-tab-lock'
        );

        if (overlay) {
            overlay.classList.add('show');
        }

        document.documentElement.style.overflow = 'hidden';

    }


    // =============================================
    // REQUEST STATUS TAB KE SERVER
    // =============================================

    async function postTabData(url) {

        const response = await originalFetch(url, {

            method: 'POST',

            credentials: 'same-origin',

            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'X-Tab-ID': tabId
            },

            body: JSON.stringify({
                tab_id: tabId
            })

        });

        if (
            response.status === 409 ||
            response.status === 401
        ) {
            lockTab();
            return null;
        }

        if (!response.ok) {
            throw new Error(
                'Gagal memeriksa status tab. HTTP ' + response.status
            );
        }

        return await response.json();

    }


    // =============================================
    // MENDAFTARKAN TAB BARU
    // =============================================

    async function claimTab() {

        const result = await postTabData(claimUrl);

        if (!result || locked) return;

        // Beri tahu tab lain bahwa tab aktif sudah berubah.
        if (channel) {

            channel.postMessage({
                type: 'tab-replaced',
                tabId: tabId
            });

        }

    }


    // =============================================
    // MEMERIKSA STATUS TAB
    // =============================================

    async function checkTab() {

        if (locked) return;

        try {

            const result = await postTabData(statusUrl);

            if (!result || locked) return;

            if (
                result.registered &&
                !result.active
            ) {

                lockTab();

            } else if (!result.registered) {

                await claimTab();

            }

        } catch (error) {

            console.error(
                'Pemeriksaan tab gagal:',
                error
            );

        }

    }


    // =============================================
    // PESAN ANTAR TAB
    // =============================================

    if (channel) {

        channel.addEventListener('message', function (event) {

            if (
                event.data &&
                event.data.type === 'tab-replaced' &&
                event.data.tabId !== tabId
            ) {

                lockTab();

            }

        });

    }


    // =============================================
    // MENAMBAHKAN ID TAB KE FORM
    // =============================================

    function addTabIdToForms() {

        document.querySelectorAll('form').forEach(function (form) {

            let field = form.querySelector(
                'input[name="tab_id"]'
            );

            if (!field) {

                field = document.createElement('input');

                field.type = 'hidden';

                field.name = 'tab_id';

                form.appendChild(field);

            }

            field.value = tabId;

        });

    }


    // =============================================
    // MENAMBAHKAN ID TAB KE NAVIGASI
    // =============================================

    function addTabIdToLinks() {

        document.querySelectorAll('a[href]').forEach(function (link) {

            try {

                // Jangan mengubah tautan yang membuka tab baru.
                if (link.target === '_blank') return;

                const url = new URL(
                    link.href,
                    window.location.origin
                );

                if (
                    url.origin === window.location.origin &&
                    !url.searchParams.has('tab_id')
                ) {

                    url.searchParams.set('tab_id', tabId);

                    link.href = url.toString();

                }

            } catch (error) {

                // Abaikan tautan yang tidak valid.

            }

        });

    }


    // =============================================
    // MENGHAPUS ID TAB DARI ADDRESS BAR
    // =============================================

    function cleanAddressBar() {

        if (!window.location.search.includes('tab_id=')) {
            return;
        }

        const cleanUrl = new URL(window.location.href);

        cleanUrl.searchParams.delete('tab_id');

        history.replaceState(
            history.state,
            '',
            cleanUrl.pathname +
            cleanUrl.search +
            cleanUrl.hash
        );

    }


    // =============================================
    // INISIALISASI TAB
    // =============================================

    async function initializeTab() {

        const isNewTab = !tabId;

        if (isNewTab) {

            // Tab baru mendapatkan ID baru.
            tabId = createTabId();

            sessionStorage.setItem(
                storageKey,
                tabId
            );

            // Tab baru menjadi tab aktif.
            await claimTab();

        } else {

            // Tab lama hanya memeriksa status.
            // Tidak boleh mengambil alih kembali secara otomatis.
            await checkTab();

        }

        if (locked) return;

        // Pasang identitas pada navigasi dan form.
        addTabIdToLinks();

        addTabIdToForms();

        cleanAddressBar();

        // Periksa status setiap 2,5 detik.
        polling = setInterval(
            checkTab,
            2500
        );

    }


    // =============================================
    // MENAMBAHKAN HEADER PADA FETCH
    // =============================================

    window.fetch = function (resource, options = {}) {

        if (locked) {

            return Promise.reject(
                new Error(
                    'Tab sudah dikunci karena akun dibuka di tab lain.'
                )
            );

        }

        const requestUrl = resource instanceof Request
            ? resource.url
            : String(resource);

        let url;

        try {
            url = new URL(requestUrl, window.location.href);
        } catch (error) {
            return originalFetch(resource, options);
        }

        // Jangan mengirim ID tab ke situs eksternal.
        if (url.origin !== window.location.origin) {
            return originalFetch(resource, options);
        }

        const headers = new Headers(
            resource instanceof Request
                ? resource.headers
                : undefined
        );

        new Headers(options.headers || {}).forEach(
            function (value, key) {
                headers.set(key, value);
            }
        );

        headers.set('X-Tab-ID', tabId || '');

        const newOptions = {
            ...options,
            headers: headers
        };

        return originalFetch(resource, newOptions)
            .then(function (response) {

                if (response.status === 409) {
                    lockTab();
                }

                return response;

            });

    };


    // =============================================
    // MENCEGAH KLIK SAAT TAB TERKUNCI
    // =============================================

    document.addEventListener('click', function (event) {

        if (locked) {

            event.preventDefault();

            event.stopImmediatePropagation();

        }

    }, true);


    // =============================================
    // MENCEGAH FORM SAAT TAB TERKUNCI
    // =============================================

    document.addEventListener('submit', function (event) {

        if (locked) {

            event.preventDefault();

            event.stopImmediatePropagation();

        }

    }, true);


    // =============================================
    // JALANKAN SISTEM
    // =============================================

    initializeTab();

})();
</script>

{{-- ================================================
     SESSION TIMEOUT 5 MENIT
================================================= --}}

@include('partials.idle')

</body>
</html>
