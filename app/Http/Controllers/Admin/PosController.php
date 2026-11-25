<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\PosTransaction;
use App\Models\PosTransactionItem;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class PosController extends Controller
{
    public function index()
    {
        $categories = ProductCategory::with(['products' => function ($q) {
            $q->where('is_active', true)->where('stock_quantity', '>', 0);
        }])->get();

        $products = Product::where('is_active', true)->where('stock_quantity', '>', 0)->get();

        return view('admin.pos.index', compact('categories', 'products'));
    }

    public function processTransaction(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'nullable|string|max:100',
            'payment_method' => 'required|in:cash,transfer,qris',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'discount' => 'nullable|numeric|min:0',
            'amount_paid' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($validated) {
            $subtotal = 0;
            $itemsData = [];

            foreach ($validated['items'] as $item) {
                $product = Product::lockForUpdate()->find($item['product_id']);

                if ($product->stock_quantity < $item['quantity']) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Stok produk "' . $product->name . '" tidak mencukupi (sisa: ' . $product->stock_quantity . ').',
                    ], 422);
                }

                $lineTotal = $product->selling_price * $item['quantity'];
                $subtotal += $lineTotal;

                $itemsData[] = [
                    'product' => $product,
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->selling_price,
                    'subtotal' => $lineTotal,
                ];
            }

            $discount = $validated['discount'] ?? 0;
            $total = max(0, $subtotal - $discount);
            $amountPaid = $validated['amount_paid'];

            if ($validated['payment_method'] === 'cash' && $amountPaid < $total) {
                return response()->json([
                    'success' => false,
                    'message' => 'Uang tunai yang dibayarkan kurang dari total belanja.',
                ], 422);
            }

            $changeAmount = ($validated['payment_method'] === 'cash') ? max(0, $amountPaid - $total) : 0;
            $transactionNumber = 'POS-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

            $transaction = PosTransaction::create([
                'transaction_number' => $transactionNumber,
                'cashier_id' => auth()->id(),
                'customer_name' => $validated['customer_name'] ?: 'Pelanggan Walk-in',
                'payment_method' => $validated['payment_method'],
                'subtotal' => $subtotal,
                'discount' => $discount,
                'total' => $total,
                'amount_paid' => $amountPaid,
                'change_amount' => $changeAmount,
                'notes' => $validated['notes'] ?? null,
                'created_at' => Carbon::now(),
            ]);

            foreach ($itemsData as $data) {
                PosTransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $data['product']->id,
                    'product_name' => $data['product']->name,
                    'quantity' => $data['quantity'],
                    'unit_price' => $data['unit_price'],
                    'subtotal' => $data['subtotal'],
                ]);

                // Kurangi stok produk secara atomik
                $data['product']->decrement('stock_quantity', $data['quantity']);

                // Catat mutasi stok keluar
                StockMovement::create([
                    'product_id' => $data['product']->id,
                    'movement_type' => 'out',
                    'quantity' => $data['quantity'],
                    'reference_number' => $transactionNumber,
                    'notes' => 'Penjualan Kasir POS',
                    'performed_by' => auth()->id(),
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil diproses!',
                'transaction_id' => $transaction->id,
                'transaction_number' => $transactionNumber,
                'total' => $total,
                'amount_paid' => $amountPaid,
                'change_amount' => $changeAmount,
            ]);
        });
    }

    public function receiptPdf($id)
    {
        $transaction = PosTransaction::with(['cashier', 'items.product'])->findOrFail($id);

        $pdf = Pdf::loadView('pdf.pos-receipt', compact('transaction'));
        $pdf->setPaper([0, 0, 226.77, 450], 'portrait'); // format roll thermal ~80mm

        return $pdf->stream('struk-' . $transaction->transaction_number . '.pdf');
    }

    public function history(Request $request)
    {
        $date = $request->query('date', Carbon::today()->format('Y-m-d'));
        $paymentMethod = $request->query('payment_method');

        $query = PosTransaction::with(['cashier', 'items'])
            ->whereDate('created_at', $date);

        if ($paymentMethod) {
            $query->where('payment_method', $paymentMethod);
        }

        $transactions = $query->orderBy('id', 'desc')->paginate(20);
        $totalRevenue = $query->sum('total');

        return view('admin.pos.history', compact('transactions', 'date', 'paymentMethod', 'totalRevenue'));
    }

    public function recap(Request $request)
    {
        $startDate = $request->query('start_date', Carbon::today()->startOfMonth()->format('Y-m-d'));
        $endDate   = $request->query('end_date', Carbon::today()->format('Y-m-d'));

        $transactions = PosTransaction::with(['cashier', 'items'])
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->orderBy('created_at', 'desc')
            ->get();

        $totalRevenue = $transactions->sum('total');
        $totalTransactions = $transactions->count();

        // Breakdown per metode bayar
        $breakdown = [
            'cash' => $transactions->where('payment_method', 'cash')->sum('total'),
            'transfer' => $transactions->where('payment_method', 'transfer')->sum('total'),
            'qris' => $transactions->where('payment_method', 'qris')->sum('total'),
        ];

        // Top 5 Produk
        $topProducts = PosTransactionItem::select('product_name', DB::raw('SUM(quantity) as total_qty'), DB::raw('SUM(subtotal) as total_sales'))
            ->whereHas('transaction', function ($q) use ($startDate, $endDate) {
                $q->whereDate('created_at', '>=', $startDate)->whereDate('created_at', '<=', $endDate);
            })
            ->groupBy('product_name')
            ->orderBy('total_qty', 'desc')
            ->limit(5)
            ->get();

        return view('admin.pos.recap', compact('startDate', 'endDate', 'transactions', 'totalRevenue', 'totalTransactions', 'breakdown', 'topProducts'));
    }

    public function downloadRecapPdf(Request $request)
    {
        $startDate = $request->query('start_date', Carbon::today()->startOfMonth()->format('Y-m-d'));
        $endDate   = $request->query('end_date', Carbon::today()->format('Y-m-d'));

        $transactions = PosTransaction::with(['cashier', 'items'])
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->orderBy('created_at', 'asc')
            ->get();

        $totalRevenue = $transactions->sum('total');
        $totalTransactions = $transactions->count();

        $breakdown = [
            'cash' => $transactions->where('payment_method', 'cash')->sum('total'),
            'transfer' => $transactions->where('payment_method', 'transfer')->sum('total'),
            'qris' => $transactions->where('payment_method', 'qris')->sum('total'),
        ];

        $pdf = Pdf::loadView('pdf.pos-report', compact('startDate', 'endDate', 'transactions', 'totalRevenue', 'totalTransactions', 'breakdown'));
        $pdf->setPaper('a4', 'portrait');

        return $pdf->download('rekapitulasi-pos-' . $startDate . '-sd-' . $endDate . '.pdf');
    }
}
