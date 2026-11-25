<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WarehouseRack;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\StockItem;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class WarehouseController extends Controller
{
    // 1. RAK GUDANG
    public function racks()
    {
        $racks = WarehouseRack::with(['stockItems.product'])->get();
        return view('admin.warehouse.racks', compact('racks'));
    }

    public function storeRack(Request $request)
    {
        $validated = $request->validate([
            'rack_code' => 'required|string|max:20|unique:warehouses_racks,rack_code',
            'rack_name' => 'required|string|max:100',
            'location_description' => 'nullable|string',
            'capacity' => 'required|integer|min:1',
        ]);

        WarehouseRack::create($validated);
        return back()->with('success', 'Rak gudang baru berhasil ditambahkan!');
    }

    public function updateRack(Request $request, $id)
    {
        $rack = WarehouseRack::findOrFail($id);
        $validated = $request->validate([
            'rack_code' => 'required|string|max:20|unique:warehouses_racks,rack_code,' . $id,
            'rack_name' => 'required|string|max:100',
            'location_description' => 'nullable|string',
            'capacity' => 'required|integer|min:1',
        ]);

        $rack->update($validated);
        return back()->with('success', 'Data rak gudang berhasil diperbarui.');
    }

    public function destroyRack($id)
    {
        $rack = WarehouseRack::findOrFail($id);
        if ($rack->stockItems()->where('quantity', '>', 0)->exists()) {
            return back()->with('error', 'Tidak dapat menghapus rak yang masih memuat stok produk aktif!');
        }
        $rack->delete();
        return back()->with('success', 'Rak gudang berhasil dihapus.');
    }

    // 2. PRODUK
    public function products(Request $request)
    {
        $categories = ProductCategory::all();
        $query = Product::with('category');

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")->orWhere('product_code', 'like', "%{$s}%");
            });
        }

        $products = $query->orderBy('name', 'asc')->paginate(15);
        return view('admin.warehouse.products', compact('products', 'categories'));
    }

    public function storeProduct(Request $request)
    {
        $validated = $request->validate([
            'product_code' => 'required|string|max:20|unique:products,product_code',
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:product_categories,id',
            'unit' => 'required|string|max:20',
            'selling_price' => 'required|numeric|min:0',
            'cost_price' => 'nullable|numeric|min:0',
            'min_stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
        ]);

        Product::create($validated + ['stock_quantity' => 0, 'is_active' => true]);
        return back()->with('success', 'Produk berhasil ditambahkan ke katalog master!');
    }

    public function updateProduct(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:product_categories,id',
            'unit' => 'required|string|max:20',
            'selling_price' => 'required|numeric|min:0',
            'cost_price' => 'nullable|numeric|min:0',
            'min_stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
        ]);

        $product->update($validated);
        return back()->with('success', 'Data produk berhasil diperbarui.');
    }

    // 3. DAFTAR STOK PER RAK
    public function stockOverview(Request $request)
    {
        $racks = WarehouseRack::all();
        $categories = ProductCategory::all();

        $query = StockItem::with(['product.category', 'rack']);

        if ($request->filled('rack_id')) {
            $query->where('rack_id', $request->rack_id);
        }
        if ($request->filled('category_id')) {
            $query->whereHas('product', function ($q) use ($request) {
                $q->where('category_id', $request->category_id);
            });
        }

        $stockItems = $query->orderBy('id', 'desc')->paginate(20);
        return view('admin.warehouse.stock', compact('stockItems', 'racks', 'categories'));
    }

    // 4. PERGERAKAN STOK (IN, OUT, TRANSFER, ADJUSTMENT)
    public function movements(Request $request)
    {
        $racks = WarehouseRack::all();
        $products = Product::where('is_active', true)->orderBy('name', 'asc')->get();

        $movements = StockMovement::with(['product', 'rack', 'performer'])
            ->orderBy('id', 'desc')
            ->paginate(20);

        return view('admin.warehouse.movements', compact('movements', 'racks', 'products'));
    }

    public function recordMovement(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'rack_id' => 'required|exists:warehouses_racks,id',
            'movement_type' => 'required|in:in,out,transfer,adjustment',
            'quantity' => 'required|integer|min:1',
            'target_rack_id' => 'required_if:movement_type,transfer|nullable|exists:warehouses_racks,id',
            'reference_number' => 'nullable|string|max:50',
            'notes' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($validated) {
            $product = Product::lockForUpdate()->find($validated['product_id']);
            $qty = $validated['quantity'];
            $type = $validated['movement_type'];

            $stockItem = StockItem::firstOrCreate(
                ['product_id' => $product->id, 'rack_id' => $validated['rack_id']],
                ['quantity' => 0]
            );

            if ($type === 'in') {
                $stockItem->increment('quantity', $qty);
                $product->increment('stock_quantity', $qty);
            } elseif ($type === 'out') {
                if ($stockItem->quantity < $qty) {
                    return back()->with('error', 'Stok di rak terpilih tidak mencukupi untuk dikeluarkan.');
                }
                $stockItem->decrement('quantity', $qty);
                $product->decrement('stock_quantity', $qty);
            } elseif ($type === 'adjustment') {
                // Selisih penyesuaian
                $diff = $qty - $stockItem->quantity;
                $stockItem->update(['quantity' => $qty]);
                $product->update(['stock_quantity' => max(0, $product->stock_quantity + $diff)]);
            } elseif ($type === 'transfer') {
                if ($stockItem->quantity < $qty) {
                    return back()->with('error', 'Stok di rak sumber tidak mencukupi untuk ditransfer.');
                }
                $targetStockItem = StockItem::firstOrCreate(
                    ['product_id' => $product->id, 'rack_id' => $validated['target_rack_id']],
                    ['quantity' => 0]
                );
                $stockItem->decrement('quantity', $qty);
                $targetStockItem->increment('quantity', $qty);
            }

            StockMovement::create([
                'product_id' => $product->id,
                'rack_id' => $validated['rack_id'],
                'movement_type' => $type,
                'quantity' => $qty,
                'reference_number' => $validated['reference_number'] ?: ('MUT-' . date('YmdHis')),
                'notes' => $validated['notes'],
                'performed_by' => auth()->id(),
            ]);

            return back()->with('success', 'Pergerakan stok berhasil dicatat ke sistem pergudangan.');
        });
    }
}
