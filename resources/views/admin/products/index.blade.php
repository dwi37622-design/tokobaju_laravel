@extends('layouts.app')
@section('title', 'Kelola Produk')

@section('content')
<div class="toolbar">
    <h1 class="page-title" style="margin:0;">Kelola Produk</h1>
    <a class="btn" href="{{ route('admin.products.create') }}">+ Tambah Produk</a>
</div>

<div class="table-scroll">
<table>
    <thead><tr><th>Produk</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr></thead>
    <tbody>
    @forelse ($products as $p)
        <tr>
            <td>{{ $p->name }}</td>
            <td>Rp{{ number_format($p->price, 0, ',', '.') }}</td>
            <td>{!! $p->stock <= 5 ? '<span class="badge red">'.(int) $p->stock.'</span>' : (int) $p->stock !!}</td>
            <td>
                <div class="row-actions">
                    <a class="btn sm light" href="{{ route('admin.products.edit', $p) }}">Edit</a>
                    <form method="POST" action="{{ route('admin.products.destroy', $p) }}" class="inline"
                          onsubmit="return confirm('Hapus produk ini?')">
                        @csrf @method('DELETE')
                        <button class="btn sm danger" type="submit">Hapus</button>
                    </form>
                </div>
            </td>
        </tr>
    @empty
        <tr><td colspan="4" class="muted">Belum ada produk.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
{{ $products->links() }}
@endsection
