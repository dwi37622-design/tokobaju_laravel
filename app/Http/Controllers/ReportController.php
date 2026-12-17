<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    private function period(Request $request, bool $defaultMonth = false): array
    {
        $request->validate([
            'dari' => 'nullable|date',
            'sampai' => 'nullable|date',
        ]);

        $dari = $request->query('dari');
        $sampai = $request->query('sampai');

        if ($defaultMonth && !$dari && !$sampai) {
            $dari = now()->startOfMonth()->toDateString();
            $sampai = now()->toDateString();
        }

        $from = $dari ? Carbon::parse($dari)->startOfDay() : null;
        $to = $sampai ? Carbon::parse($sampai)->endOfDay() : null;

        if ($from && $to && $from->gt($to)) {
            [$from, $to] = [
                $to->copy()->startOfDay(),
                $from->copy()->endOfDay()
            ];
        }

        return [$from, $to, $from?->toDateString(), $to?->toDateString()];
    }

    // =================================================
    // TRANSAKSI
    // =================================================

    public function transactions(Request $request)
    {
        $request->validate([
            'status' => ['nullable', Rule::in(array_keys(Order::STATUSES))],
            'q' => 'nullable|string|max:100',
        ]);

        [$from, $to, $dari, $sampai] = $this->period($request);

        $status = (string) $request->query('status', '');
        $search = trim((string) $request->query('q', ''));

        $base = fn () => Order::query()
            ->when($from, fn ($q) => $q->where('created_at', '>=', $from))
            ->when($to, fn ($q) => $q->where('created_at', '<=', $to))
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($w) use ($search) {
                    $w->where('customer_name', 'like', "%{$search}%");

                    if (ctype_digit($search)) {
                        $w->orWhere('id', (int) $search);
                    }
                });
            });

        return view('superadmin.transactions.index', [
            'orders' => $base()->withCount('items')
                ->withSum('items as qty', 'quantity')
                ->latest()->paginate(15)->withQueryString(),

            'count' => $base()->count(),
            'value' => (int) $base()->where('status', '!=', 'batal')->sum('total'),
            'cancelled' => $base()->where('status', 'batal')->count(),
            'dari' => $dari,
            'sampai' => $sampai,
            'status' => $status,
            'search' => $search,
        ]);
    }

    // =================================================
    // LAPORAN PENJUALAN
    // =================================================

    public function sales(Request $request)
    {
        [$from, $to, $dari, $sampai] = $this->period($request, true);

        $orders = fn () => Order::query()
            ->whereBetween('created_at', [$from, $to]);

        $done = fn () => $orders()->where('status', 'selesai');

        $perStatus = $orders()
            ->selectRaw('status, COUNT(*) as jml, SUM(total) as nilai')
            ->groupBy('status')
            ->get()
            ->keyBy('status');

        $perDay = $done()
            ->selectRaw('DATE(created_at) as tgl, COUNT(*) as jml, SUM(total) as omzet')
            ->groupBy('tgl')
            ->orderBy('tgl')
            ->get();

        $topProducts = OrderItem::query()
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.status', 'selesai')
            ->whereBetween('orders.created_at', [$from, $to])
            ->selectRaw('order_items.product_name, SUM(order_items.quantity) as qty, SUM(order_items.price * order_items.quantity) as omzet')
            ->groupBy('order_items.product_name')
            ->orderByDesc('qty')
            ->limit(10)
            ->get();

        $itemsSold = (int) OrderItem::query()
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.status', 'selesai')
            ->whereBetween('orders.created_at', [$from, $to])
            ->sum('order_items.quantity');

        $revenue = (int) $done()->sum('total');
        $doneCount = $done()->count();

        return view('superadmin.reports.index', [
            'dari' => $dari,
            'sampai' => $sampai,
            'revenue' => $revenue,
            'doneCount' => $doneCount,
            'average' => $doneCount ? (int) round($revenue / $doneCount) : 0,
            'itemsSold' => $itemsSold,
            'ongoingCount' => $orders()->whereNotIn('status', ['selesai', 'batal'])->count(),
            'ongoingValue' => (int) $orders()->whereNotIn('status', ['selesai', 'batal'])->sum('total'),
            'cancelled' => $orders()->where('status', 'batal')->count(),
            'perStatus' => $perStatus,
            'perDay' => $perDay,
            'topProducts' => $topProducts,
        ]);
    }

    // =================================================
    // EXPORT CSV
    // =================================================

    public function export(Request $request): StreamedResponse
    {
        [$from, $to, $dari, $sampai] = $this->period($request, true);

        $filename = 'laporan-penjualan_' . $dari . '_sd_' . $sampai . '.csv';

        return response()->streamDownload(function () use ($from, $to) {
            $out = fopen('php://output', 'w');

            fwrite($out, "\xEF\xBB\xBF");
            fwrite($out, "sep=;\n");

            fputcsv($out, [
                'No. Pesanan',
                'Tanggal',
                'Pembeli',
                'Alamat',
                'Item',
                'Total (Rp)',
                'Status'
            ], ';');

            Order::with('items')
                ->whereBetween('created_at', [$from, $to])
                ->orderBy('id')
                ->chunk(200, function ($chunk) use ($out) {
                    foreach ($chunk as $o) {
                        fputcsv($out, [
                            $o->id,
                            $o->created_at->format('Y-m-d H:i'),
                            $o->customer_name,
                            str_replace(["\r", "\n"], ' ', $o->address),
                            $o->items->map(fn ($i) =>
                                $i->product_name . ' x' . $i->quantity
                            )->implode(', '),
                            $o->total,
                            $o->statusLabel(),
                        ], ';');
                    }
                });

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
