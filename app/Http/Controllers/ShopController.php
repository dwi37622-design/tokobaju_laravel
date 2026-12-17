<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Halaman belanja untuk role "pengguna". */
class ShopController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $search = trim((string) $request->query('q', ''));

        $products = Product::query()
            ->when($search !== '', fn ($q) => $q->where('name', 'like', '%' . addcslashes($search, '%_\\') . '%'))
            ->latest()
            ->get();

        return view('pengguna.dashboard', [
            'products' => $products,
            'search' => $search,
            'cartCount' => (int) $user->cartItems()->sum('quantity'),
            'orderCount' => $user->orders()->count(),
            'totalSpent' => (int) $user->orders()->where('status', '!=', 'batal')->sum('total'),
        ]);
    }

    public function cart(Request $request)
    {
        $items = $request->user()->cartItems()->with('product')->get();

        return view('pengguna.cart', [
            'items' => $items,
            'total' => $items->sum(fn (CartItem $i) => $i->subtotal()),
        ]);
    }

    public function cartAdd(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate(['quantity' => 'nullable|integer|min:1|max:99']);
        $qty = (int) ($data['quantity'] ?? 1);

        if ($product->stock < 1) {
            return back()->with('error', 'Stok produk habis.');
        }

        $item = CartItem::firstOrNew(['user_id' => $request->user()->id, 'product_id' => $product->id]);
        $item->quantity = min(($item->quantity ?? 0) + $qty, $product->stock);
        $item->save();

        return back()->with('success', "{$product->name} dimasukkan ke keranjang.");
    }

    public function cartUpdate(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate(['quantity' => 'required|integer|min:1|max:99']);
        // Hanya item milik sendiri (mencegah IDOR)
        $item = $request->user()->cartItems()->with('product')->findOrFail($id);

        $item->update(['quantity' => min($data['quantity'], max(1, (int) $item->product?->stock))]);

        return back()->with('success', 'Keranjang diperbarui.');
    }

    public function cartRemove(Request $request, int $id): RedirectResponse
    {
        $request->user()->cartItems()->findOrFail($id)->delete();

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }

    public function checkout(Request $request): RedirectResponse
    {
        $data = $request->validate(['address' => 'required|string|min:10|max:500']);
        $user = $request->user();

        $items = $user->cartItems()->get();
        if ($items->isEmpty()) {
            return back()->with('error', 'Keranjang masih kosong.');
        }

        try {
            $order = DB::transaction(function () use ($user, $items, $data) {
                $order = Order::create([
                    'user_id' => $user->id,
                    'customer_name' => $user->name,
                    'address' => $data['address'],
                    'total' => 0,
                    'status' => 'pending',
                ]);

                $total = 0;
                foreach ($items as $item) {
                    $product = Product::lockForUpdate()->find($item->product_id);

                    if (! $product || $product->stock < $item->quantity) {
                        throw new \RuntimeException('Stok "' . ($product->name ?? 'produk') . '" tidak mencukupi.');
                    }

                    $product->decrement('stock', $item->quantity);

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'price' => $product->price,
                        'quantity' => $item->quantity,
                    ]);

                    $total += $product->price * $item->quantity;
                }

                $order->update(['total' => $total]);
                $user->cartItems()->delete();

                return $order;
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('pengguna.orders.show', $order->id)
            ->with('success', 'Pesanan berhasil dibuat.');
    }

    public function orders(Request $request)
    {
        return view('pengguna.orders', [
            'orders' => $request->user()->orders()->latest()->paginate(10),
        ]);
    }

    public function orderShow(Request $request, int $id)
    {
        // Hanya pesanan milik sendiri (mencegah IDOR)
        $order = $request->user()->orders()->with('items')->findOrFail($id);

        return view('pengguna.order-show', ['order' => $order]);
    }
}
