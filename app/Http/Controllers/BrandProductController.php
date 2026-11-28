<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\FinancialOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BrandProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($builder) use ($search) {
                $builder->where('division', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        // Filter divisi dilakukan di database agar produk tetap ditemukan
        // meskipun berada di halaman pagination yang berbeda.
        $selectedDivision = trim((string) $request->input('division', ''));
        if (in_array(strtolower($selectedDivision), ['sablon', 'bordir', 'printing'], true)) {
            $query->whereRaw('LOWER(TRIM(division)) = ?', [strtolower($selectedDivision)]);
            $selectedDivision = ucfirst(strtolower($selectedDivision));
        } else {
            $selectedDivision = '';
        }

        if ($request->input('status') === 'active') {
            $query->where('active', true);
        } elseif ($request->input('status') === 'inactive') {
            $query->where('active', false);
        }

        $products = $query->orderBy('division')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        // Siapkan 30 titik harian untuk setiap produk pada halaman ini.
        // Data berasal dari transaksi nyata, dikelompokkan berdasarkan product_id dan tanggal.
        $chartDates = collect(range(29, 0))
            ->map(fn ($daysAgo) => now()->subDays($daysAgo)->toDateString())
            ->values();

        $productIds = $products->getCollection()->pluck('id');

        $dailySales = collect();
        if ($productIds->isNotEmpty()) {
            $dailySales = FinancialOrder::query()
                ->whereIn('product_id', $productIds)
                ->whereBetween('input_date', [
                    now()->subDays(29)->startOfDay()->toDateString(),
                    now()->endOfDay()->toDateString(),
                ])
                ->selectRaw('product_id, DATE(input_date) as sale_date, SUM(quantity) as total_quantity')
                ->groupBy('product_id')
                ->groupByRaw('DATE(input_date)')
                ->get()
                ->groupBy('product_id');
        }

        $products->getCollection()->transform(function ($product) use ($dailySales, $chartDates) {
            $productRows = $dailySales->get($product->id, collect())
                ->keyBy('sale_date');

            $series = $chartDates->map(function ($date) use ($productRows) {
                return (int) ($productRows->get($date)->total_quantity ?? 0);
            })->values()->all();

            $product->setAttribute('sales_chart', $series);
            $product->setAttribute('sales_total_30_days', array_sum($series));

            return $product;
        });

        $totalProducts = Product::count();
        $activeProducts = Product::where('active', true)->count();
        $inactiveProducts = Product::where('active', false)->count();

        return view('products.index', compact(
            'products',
            'totalProducts',
            'activeProducts',
            'inactiveProducts',
            'selectedDivision'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'division' => ['required', 'string', 'max:40'],
            'name' => ['required', 'string', 'max:150'],
            'selling_price' => ['required', 'numeric', 'min:0', 'max:999999999999.99'],
        ], [
            'division.required' => 'Divisi wajib diisi.',
            'name.required' => 'Nama produk wajib diisi.',
            'selling_price.required' => 'Harga jual wajib diisi.',
            'selling_price.numeric' => 'Harga jual harus berupa angka.',
            'selling_price.min' => 'Harga jual tidak boleh negatif.',
        ]);

        $divisionCode = Str::upper(Str::substr(Str::slug($data['division']), 0, 10)) ?: 'DIV';
        $productCode = Str::upper(Str::substr(Str::slug($data['name']), 0, 18)) ?: 'PRODUK';
        $sku = Str::limit($divisionCode . '-' . $productCode, 31, '') . '-' . Str::upper(Str::random(6));

        Product::create([
            'sku' => $sku,
            'division' => trim($data['division']),
            'name' => trim($data['name']),
            'selling_price' => $data['selling_price'],
            'active' => true,
        ]);

        return redirect()->route('brand.products.index')
            ->with('success', 'Produk berhasil ditambahkan dan sudah tersedia pada pilihan Input Pesanan.');
    }

    /**
     * Menyimpan produk baru dari form Input Pesanan dan mengembalikan data JSON.
     */
    public function quickStore(Request $request)
    {
        $data = $request->validate([
            'division' => ['required', 'string', 'max:40'],
            'name' => ['required', 'string', 'max:150'],
            'selling_price' => ['required', 'numeric', 'min:0', 'max:999999999999.99'],
        ], [
            'division.required' => 'Divisi wajib dipilih atau diisi.',
            'name.required' => 'Nama produk wajib diisi.',
            'selling_price.required' => 'Harga produk wajib diisi.',
            'selling_price.numeric' => 'Harga produk harus berupa angka.',
            'selling_price.min' => 'Harga produk tidak boleh negatif.',
        ]);

        $divisionCode = Str::upper(Str::substr(Str::slug($data['division']), 0, 10)) ?: 'DIV';
        $productCode = Str::upper(Str::substr(Str::slug($data['name']), 0, 18)) ?: 'PRODUK';
        $sku = Str::limit($divisionCode . '-' . $productCode, 31, '') . '-' . Str::upper(Str::random(6));

        $product = Product::create([
            'sku' => $sku,
            'division' => trim($data['division']),
            'name' => trim($data['name']),
            'selling_price' => $data['selling_price'],
            'active' => true,
        ]);

        return response()->json([
            'message' => 'Produk berhasil ditambahkan.',
            'product' => [
                'id' => $product->id,
                'division' => $product->division,
                'name' => $product->name,
                'selling_price' => (float) $product->selling_price,
            ],
        ], 201);
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'division' => ['required', 'string', 'max:40'],
            'name' => ['required', 'string', 'max:150'],
            'selling_price' => ['required', 'numeric', 'min:0', 'max:999999999999.99'],
            'active' => ['required', 'in:0,1'],
        ], [
            'division.required' => 'Divisi wajib diisi.',
            'name.required' => 'Nama produk wajib diisi.',
            'selling_price.required' => 'Harga jual wajib diisi.',
            'selling_price.numeric' => 'Harga jual harus berupa angka.',
            'active.required' => 'Status produk wajib dipilih.',
        ]);

        $product->update([
            'division' => trim($data['division']),
            'name' => trim($data['name']),
            'selling_price' => $data['selling_price'],
            'active' => (bool) $data['active'],
        ]);

        return redirect()->route('brand.products.index')
            ->with('success', 'Perubahan produk berhasil disimpan. Harga baru akan digunakan untuk pesanan berikutnya.');
    }

    public function toggleStatus(Product $product)
    {
        $product->update(['active' => ! $product->active]);

        $message = $product->active
            ? 'Produk berhasil diaktifkan dan muncul kembali pada pilihan Input Pesanan.'
            : 'Produk dinonaktifkan. Produk tidak dihapus dan transaksi lama tetap aman.';

        return redirect()->route('brand.products.index')->with('success', $message);
    }
}
