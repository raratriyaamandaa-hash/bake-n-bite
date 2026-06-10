<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate   = $request->get('end_date', now()->format('Y-m-d'));
        $data      = $this->buildReportData($startDate, $endDate);

        return view('admin.reports.index', array_merge($data, compact('startDate', 'endDate')));
    }

    public function exportCsv(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate   = $request->get('end_date', now()->format('Y-m-d'));
        $data      = $this->buildReportData($startDate, $endDate);
        $orders    = Order::with('orderItems.product')
            ->whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])
            ->where('status', 'completed')
            ->get();

        $filename = 'laporan_' . $startDate . '_sd_' . $endDate . '.csv';

        return response()->streamDownload(function () use ($data, $orders, $startDate, $endDate) {
            $f = fopen('php://output', 'w');
            fputcsv($f, ['LAPORAN KEUANGAN — BAKE N BITE']);
            fputcsv($f, ['Periode', $startDate . ' s/d ' . $endDate]);
            fputcsv($f, []);
            fputcsv($f, ['RINGKASAN']);
            fputcsv($f, ['Total Pendapatan',  'Rp ' . number_format($data['totalRevenue'], 0, ',', '.')]);
            fputcsv($f, ['Biaya Bahan (40%)', 'Rp ' . number_format($data['totalCost'], 0, ',', '.')]);
            fputcsv($f, ['Laba Kotor',        'Rp ' . number_format($data['grossProfit'], 0, ',', '.')]);
            fputcsv($f, ['Biaya Operasional', 'Rp ' . number_format($data['operationalCost'], 0, ',', '.')]);
            fputcsv($f, ['Laba Bersih',       'Rp ' . number_format($data['netProfit'], 0, ',', '.')]);
            fputcsv($f, ['Margin Laba',       number_format($data['profitMargin'], 1) . '%']);
            fputcsv($f, ['Total Transaksi',   $data['totalOrders'] . ' pesanan']);
            fputcsv($f, []);
            fputcsv($f, ['PRODUK TERLARIS']);
            fputcsv($f, ['Nama Produk', 'Total Terjual']);
            foreach ($data['bestSellers'] as $item) {
                fputcsv($f, [$item->product->name ?? '-', $item->total_sold . ' pcs']);
            }
            fputcsv($f, []);
            fputcsv($f, ['DETAIL TRANSAKSI']);
            fputcsv($f, ['No Order', 'Pelanggan', 'Tanggal', 'Produk', 'Total', 'Pembayaran']);
            foreach ($orders as $order) {
                $items = $order->orderItems->map(fn($i) => ($i->product->name ?? '-') . ' x' . $i->quantity)->join(', ');
                fputcsv($f, [
                    $order->order_number,
                    $order->customer_name,
                    $order->created_at->format('d/m/Y H:i'),
                    $items,
                    number_format($order->total_price, 0, ',', '.'),
                    strtoupper($order->payment_method),
                ]);
            }
            fclose($f);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    public function exportPdf(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate   = $request->get('end_date', now()->format('Y-m-d'));
        $data      = $this->buildReportData($startDate, $endDate);

        $orders = Order::with('orderItems.product')
            ->whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])
            ->where('status', 'completed')
            ->orderBy('created_at', 'desc')
            ->get();

        $pdf = Pdf::loadView('admin.reports.pdf', array_merge(
            $data,
            compact('startDate', 'endDate', 'orders')
        ))->setPaper('a4', 'portrait');

        return $pdf->download('laporan_bake_n_bite_' . $startDate . '_sd_' . $endDate . '.pdf');
    }

    private function buildReportData(string $startDate, string $endDate): array
    {
        $orders = Order::whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])
            ->where('status', 'completed')->get();

        $totalRevenue      = $orders->sum('total_price');
        $totalCost         = $totalRevenue * 0.4;
        $grossProfit       = $totalRevenue - $totalCost;
        $operationalCost   = 5000000;
        $netProfit         = $grossProfit - $operationalCost;
        $profitMargin      = $totalRevenue > 0 ? ($netProfit / $totalRevenue) * 100 : 0;
        $totalOrders       = $orders->count();
        $averageOrderValue = $totalOrders > 0 ? $totalRevenue / $totalOrders : 0;

        $paymentRevenue = [
            'cod'      => $orders->where('payment_method', 'cod')->sum('total_price'),
            'transfer' => $orders->where('payment_method', 'transfer')->sum('total_price'),
            'qris'     => $orders->where('payment_method', 'qris')->sum('total_price'),
        ];

        $dailySales = Order::whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])
            ->where('status', 'completed')
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(total_price) as total'))
            ->groupBy('date')->orderBy('date')->get();

        $bestSellers = OrderItem::selectRaw('product_id, SUM(quantity) as total_sold')
            ->whereHas('order', fn($q) => $q
                ->whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])
                ->where('status', 'completed'))
            ->groupBy('product_id')->with('product')
            ->orderBy('total_sold', 'desc')->limit(5)->get();

        $monthlyReport = Order::where('status', 'completed')
            ->select(
                DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
                DB::raw('SUM(total_price) as revenue'),
                DB::raw('COUNT(*) as orders')
            )
            ->groupBy('month')->orderBy('month', 'desc')->limit(6)->get();

        $orderStatus = [
            'pending'   => Order::whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])->where('status', 'pending')->count(),
            'confirmed' => Order::whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])->where('status', 'confirmed')->count(),
            'ready'     => Order::whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])->where('status', 'ready')->count(),
            'completed' => $totalOrders,
            'cancelled' => Order::whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])->where('status', 'cancelled')->count(),
        ];

        return compact(
            'totalRevenue', 'totalCost', 'grossProfit', 'operationalCost', 'netProfit', 'profitMargin',
            'totalOrders', 'averageOrderValue', 'paymentRevenue', 'dailySales', 'bestSellers',
            'monthlyReport', 'orderStatus'
        );
    }
}
