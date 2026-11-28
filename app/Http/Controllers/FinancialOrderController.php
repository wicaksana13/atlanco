<?php

namespace App\Http\Controllers;

use App\Models\FinancialOrder;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class FinancialOrderController extends Controller
{
    public function index(Request $request)
    {
        $month = max(1, min(12, (int) $request->input('month', now()->month)));
        $year = max(2020, min(2100, (int) $request->input('year', now()->year)));

        $query = FinancialOrder::whereYear('input_date', $year)
            ->whereMonth('input_date', $month)
            ->latest('input_date');

        if ($request->filled('search')) {
            $s = trim((string) $request->input('search'));

            $query->where(function ($q) use ($s) {
                $q->where('customer_name', 'like', "%{$s}%")
                    ->orWhere('product_name', 'like', "%{$s}%")
                    ->orWhere('order_code', 'like', "%{$s}%");
            });
        }

        $orders = $query->with('items')->paginate(15)->withQueryString();

        $all = FinancialOrder::whereYear('input_date', $year)
            ->whereMonth('input_date', $month);

        $summary = [
            'orders' => (clone $all)->count(),
            'revenue' => (clone $all)->sum('gross_revenue'),
            'dp' => (clone $all)->sum('dp_amount'),
            'settlement' => (clone $all)->sum('settlement_amount'),
            'materials' => (clone $all)->sum('total_material_cost'),
            'other' => (clone $all)->sum('total_other_cost'),
            'costs' => (clone $all)->sum('total_material_cost') + (clone $all)->sum('total_other_cost'),
            'profit' => (clone $all)->sum('gross_profit'),
        ];

        // Jumlah produk untuk kartu statistik pada halaman laporan.
        // Menggunakan count() agar semua produk dihitung, bukan hanya produk aktif yang ditampilkan di form.
        $totalProducts = Product::count();

        $products = Product::where('active', true)
            ->orderBy('division')
            ->orderBy('name')
            ->get();

        // Data grafik dihitung dari seluruh pesanan pada periode terpilih,
        // bukan hanya 15 baris pada halaman tabel yang sedang dibuka.
        $periodOrders = (clone $all)->get();
        $daysInMonth = \Carbon\Carbon::create($year, $month, 1)->daysInMonth;
        $daily = $periodOrders->groupBy(fn ($order) => $order->input_date->format('Y-m-d'));

        $trendLabels = [];
        $trendRevenue = [];
        $trendProfit = [];
        $trendCosts = [];
        for ($day = 1; $day <= $daysInMonth; $day++) {
            $date = sprintf('%04d-%02d-%02d', $year, $month, $day);
            $dayOrders = $daily->get($date, collect());
            $trendLabels[] = (string) $day;
            $trendRevenue[] = (float) $dayOrders->sum('gross_revenue');
            $trendProfit[] = (float) $dayOrders->sum('gross_profit');
            $trendCosts[] = (float) ($dayOrders->sum('total_material_cost') + $dayOrders->sum('total_other_cost'));
        }

        $divisionGroups = $periodOrders->groupBy(fn ($order) => $order->division ?: 'Lainnya');
        $divisionLabels = $divisionGroups->keys()->values();
        $divisionRevenue = $divisionGroups->map(fn ($items) => (float) $items->sum('gross_revenue'))->values();
        $divisionProfit = $divisionGroups->map(fn ($items) => (float) $items->sum('gross_profit'))->values();

        $productGroups = $periodOrders->groupBy(fn ($order) => $order->product_name ?: 'Produk tidak diketahui')
            ->map(fn ($items) => (int) $items->sum('quantity'))
            ->sortDesc()
            ->take(8);

        $paymentStatus = [
            'Belum DP' => $periodOrders->filter(fn ($o) => (float) $o->dp_amount <= 0)->count(),
            'DP sebagian' => $periodOrders->filter(fn ($o) => (float) $o->dp_amount > 0 && (float) $o->settlement_amount > 0)->count(),
            'Lunas berdasarkan DP' => $periodOrders->filter(fn ($o) => (float) $o->gross_revenue > 0 && (float) $o->settlement_amount <= 0)->count(),
        ];

        $costComposition = [
            'Bahan baku' => (float) $periodOrders->sum('total_material_cost'),
            'Biaya lain-lain' => (float) $periodOrders->sum('total_other_cost'),
        ];

        $today = now()->startOfDay();
        $deadlines = $periodOrders->filter(fn ($o) => (float) $o->settlement_amount > 0)
            ->sortBy('deadline')
            ->take(8)
            ->map(fn ($o) => [
                'customer' => $o->customer_name,
                'product' => $o->product_name,
                'deadline' => $o->deadline->format('d/m/Y'),
                'remaining' => (float) $o->settlement_amount,
                'days_left' => (int) $today->diffInDays($o->deadline->copy()->startOfDay(), false),
            ])->values();

        $chartData = [
            'trendLabels' => $trendLabels,
            'trendRevenue' => $trendRevenue,
            'trendProfit' => $trendProfit,
            'trendCosts' => $trendCosts,
            'divisionLabels' => $divisionLabels,
            'divisionRevenue' => $divisionRevenue,
            'divisionProfit' => $divisionProfit,
            'productLabels' => $productGroups->keys()->values(),
            'productQuantities' => $productGroups->values(),
            'paymentLabels' => array_keys($paymentStatus),
            'paymentValues' => array_values($paymentStatus),
            'costLabels' => array_keys($costComposition),
            'costValues' => array_values($costComposition),
            'deadlines' => $deadlines,
        ];

        return view('orders.index', compact(
            'orders',
            'products',
            'summary',
            'month',
            'year',
            'chartData',
            'totalProducts'
        ));
    }

public function profit(Request $request)
{
    $month = max(1, min(12, (int) $request->input('month', now()->month)));
    $year = max(2020, min(2100, (int) $request->input('year', now()->year)));

    // Semua ringkasan menggunakan periode yang dipilih.
    $period = FinancialOrder::whereYear('input_date', $year)
        ->whereMonth('input_date', $month);

    $summary = [
        'orders' => (clone $period)->count(),
        'revenue' => (clone $period)->sum('gross_revenue'),
        'dp' => (clone $period)->sum('dp_amount'),
        'settlement' => (clone $period)->sum('settlement_amount'),
        'materials' => (clone $period)->sum('total_material_cost'),
        'other' => (clone $period)->sum('total_other_cost'),
        'profit' => (clone $period)->sum('gross_profit'),
    ];

    $orders = (clone $period)
        ->latest('input_date')
        ->with('items')
        ->paginate(15)
        ->withQueryString();

    return view('orders.profit', compact(
        'orders',
        'summary',
        'month',
        'year'
    ));
}

    public function products()
    {
        return response()->json(
            Product::where('active', true)
                ->orderBy('division')
                ->orderBy('name')
                ->get(['id', 'division', 'name', 'selling_price'])
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'input_date' => 'required|date', 'deadline' => 'required|date|after_or_equal:input_date',
            'customer_name' => 'required|string|max:120',
            'items' => 'required|array|min:1|max:30',
            'items.*.product_id' => 'required|integer|exists:products,id',
            'items.*.description' => 'nullable|string|max:255',
            'items.*.quantity' => 'required|integer|min:1|max:1000000',
            'items.*.unit_price' => 'required|numeric|min:0',
            'dp_amount' => 'nullable|numeric|min:0',
            'material_cost_per_unit' => 'nullable|numeric|min:0',
            'material_quantity' => 'nullable|integer|min:0|max:1000000',
            'other_cost_name' => 'nullable|string|max:120',
            'other_cost_per_unit' => 'nullable|numeric|min:0',
            'other_cost_quantity' => 'nullable|integer|min:0|max:1000000',
            'notes' => 'nullable|string|max:2000',
        ]);
        return $this->persistMultiItemOrder($request, $data);
    }

    public function edit(FinancialOrder $order)
    {
        $products = Product::where('active', true)->orderBy('division')->orderBy('name')->get();
        $order->load('items');
        if ($order->items->isEmpty()) {
            $order->setRelation('items', collect([(object)[
                'product_id'=>$order->product_id, 'division'=>$order->division,
                'product_name'=>$order->product_name, 'description'=>'',
                'quantity'=>$order->quantity, 'unit_price'=>$order->unit_price,
            ]]));
        }
        return view('orders.edit', compact('order', 'products'));
    }

    public function update(Request $request, FinancialOrder $order)
    {
        $data = $request->validate([
            'input_date' => 'required|date', 'deadline' => 'required|date|after_or_equal:input_date',
            'customer_name' => 'required|string|max:120',
            'items' => 'required|array|min:1|max:30',
            'items.*.product_id' => 'required|integer|exists:products,id',
            'items.*.description' => 'nullable|string|max:255',
            'items.*.quantity' => 'required|integer|min:1|max:1000000',
            'items.*.unit_price' => 'required|numeric|min:0',
            'dp_amount' => 'nullable|numeric|min:0',
            'material_cost_per_unit' => 'nullable|numeric|min:0',
            'material_quantity' => 'nullable|integer|min:0|max:1000000',
            'other_cost_name' => 'nullable|string|max:120',
            'other_cost_per_unit' => 'nullable|numeric|min:0',
            'other_cost_quantity' => 'nullable|integer|min:0|max:1000000',
            'notes' => 'nullable|string|max:2000',
        ]);
        return $this->persistMultiItemOrder($request, $data, $order);
    }

    private function persistMultiItemOrder(Request $request, array $data, ?FinancialOrder $order = null)
    {
        $rows = [];
        $revenue = 0;
        foreach ($data['items'] as $row) {
            $product = Product::findOrFail($row['product_id']);
            $qty = (int)$row['quantity'];
            $price = (float)$row['unit_price'];
            $subtotal = $qty * $price;
            $revenue += $subtotal;
            $rows[] = ['product'=>$product, 'quantity'=>$qty, 'price'=>$price,
                'subtotal'=>$subtotal, 'description'=>$row['description'] ?? null];
        }
        $dp = (float)($data['dp_amount'] ?? 0);
        if ($dp > $revenue) return back()->withInput()->withErrors(['dp_amount'=>'DP tidak boleh melebihi total penjualan.']);
        $materialUnit=(float)($data['material_cost_per_unit'] ?? 0); $materialQty=(int)($data['material_quantity'] ?? 0);
        $otherUnit=(float)($data['other_cost_per_unit'] ?? 0); $otherQty=(int)($data['other_cost_quantity'] ?? 0);
        $materialTotal=$materialUnit*$materialQty; $otherTotal=$otherUnit*$otherQty;
        $first=$rows[0];
        $attributes=[
            'input_date'=>$data['input_date'],'deadline'=>$data['deadline'],'customer_name'=>$data['customer_name'],
            'product_id'=>$first['product']->id,'division'=>count($rows)>1?'Multi Produk':$first['product']->division,
            'product_name'=>count($rows)>1?($first['product']->name.' + '.(count($rows)-1).' produk'):$first['product']->name,
            'quantity'=>array_sum(array_column($rows,'quantity')),'unit_price'=>$revenue/max(1,array_sum(array_column($rows,'quantity'))),
            'gross_revenue'=>$revenue,'dp_amount'=>$dp,'settlement_amount'=>$revenue-$dp,
            'material_cost_per_unit'=>$materialUnit,'material_quantity'=>$materialQty,'total_material_cost'=>$materialTotal,
            'other_cost_name'=>$data['other_cost_name'] ?? null,'other_cost_per_unit'=>$otherUnit,
            'other_cost_quantity'=>$otherQty,'total_other_cost'=>$otherTotal,
            'gross_profit'=>$revenue-$materialTotal-$otherTotal,'notes'=>$data['notes'] ?? null,
        ];
        DB::transaction(function () use (&$order,$attributes,$rows) {
            if ($order) $order->update($attributes);
            else { $attributes['order_code']='ATL-'.now()->format('ymd').'-'.Str::upper(Str::random(5)); $order=FinancialOrder::create($attributes); }
            $order->items()->delete();
            foreach ($rows as $row) $order->items()->create([
                'product_id'=>$row['product']->id,'division'=>$row['product']->division,
                'product_name'=>$row['product']->name,'description'=>$row['description'],
                'quantity'=>$row['quantity'],'unit_price'=>$row['price'],'subtotal'=>$row['subtotal'],
            ]);
        });
        return redirect()->route('orders.index',['month'=>(int)date('n',strtotime($data['input_date'])),'year'=>(int)date('Y',strtotime($data['input_date']))])
            ->with('success', $order->wasRecentlyCreated ? 'Pesanan multi-produk berhasil disimpan.' : 'Pesanan dan nota berhasil diperbarui.');
    }

    public function receipt(FinancialOrder $order)
    {
        $order->load('items');
        if ($order->items->isEmpty()) $order->setRelation('items', collect([(object)[
            'division'=>$order->division,'product_name'=>$order->product_name,'description'=>'',
            'quantity'=>$order->quantity,'unit_price'=>$order->unit_price,'subtotal'=>$order->gross_revenue,
        ]]));
        return view('orders.receipt', compact('order'));
    }

    public function destroy(FinancialOrder $order)
    {
        $order->delete();

        return back()->with('success', 'Pesanan berhasil dihapus.');
    }

    public function export(Request $request)
    {
        $month = max(1, min(12, (int) $request->input('month', now()->month)));
        $year = max(2020, min(2100, (int) $request->input('year', now()->year)));

        $query = FinancialOrder::whereYear('input_date', $year)
            ->whereMonth('input_date', $month);

        // Filter pencarian ekspor tetap mengikuti filter laporan.
        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('customer_name', 'like', "%{$search}%")
                    ->orWhere('product_name', 'like', "%{$search}%")
                    ->orWhere('order_code', 'like', "%{$search}%");
            });
        }

        $orders = $query->orderBy('input_date')->orderBy('id')->get();

        $monthNames = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
            4 => 'April', 5 => 'Mei', 6 => 'Juni',
            7 => 'Juli', 8 => 'Agustus', 9 => 'September',
            10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
        $periodLabel = $monthNames[$month] . ' ' . $year;

        $columns = [
            'TGL INPUT', 'DATELINE', 'NAMA CUSTOMER', 'DIVISI', 'PRODUK',
            'DP MASUK', 'HARGA JUAL', 'QTY PESANAN', 'TOTAL',
            'PELUNASAN', 'HARGA BAHAN BAKU/UNIT', 'QTY BAHAN',
            'TOTAL BAHAN', 'NAMA BIAYA LAIN', 'BIAYA LAIN/UNIT',
            'QTY LAIN', 'TOTAL LAIN', 'PROFIT',
        ];

        $money = static function ($value) {
            return 'Rp ' . number_format((float) $value, 0, ',', '.');
        };
        $cell = static function ($value) {
            return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        };
        $dateValue = static function ($value) {
            if (!$value) {
                return '';
            }
            try {
                return \Illuminate\Support\Carbon::parse($value)->format('d/m/Y');
            } catch (\Throwable $e) {
                return (string) $value;
            }
        };

        $totals = [
            'dp' => (float) $orders->sum('dp_amount'),
            'revenue' => (float) $orders->sum('gross_revenue'),
            'settlement' => (float) $orders->sum('settlement_amount'),
            'material' => (float) $orders->sum('total_material_cost'),
            'other' => (float) $orders->sum('total_other_cost'),
            'profit' => (float) $orders->sum('gross_profit'),
        ];

        $filename = 'Laporan-Atlanco-' . $year . '-' . str_pad((string) $month, 2, '0', STR_PAD_LEFT) . '.xls';

        return response()->streamDownload(function () use (
            $orders, $columns, $periodLabel, $money, $cell, $dateValue, $totals
        ) {
            echo '<!DOCTYPE html><html><head><meta charset="UTF-8">';
            echo '<style>
                body{font-family:Arial,sans-serif;color:#111;font-size:10pt}
                table{border-collapse:collapse;table-layout:fixed;width:100%}
                td,th{border:1px solid #222;padding:6px 5px;vertical-align:middle;mso-number-format:"\\@";}
                .title{font-size:15pt;font-weight:bold;text-align:center;border:0;padding:10px}
                .period{font-size:11pt;font-weight:bold;text-align:center;border:0;padding:3px 5px 12px}
                th{font-size:9pt;font-weight:bold;text-align:center;background:#d9e2f3;white-space:normal;height:34px}
                .dp{background:#fff200}.total{background:#92d050}.settlement{background:#fff200}
                .other-total{background:#ff3333;color:#fff}.profit{background:#8eaadb}
                .text{text-align:left}.center{text-align:center}.num{text-align:right}
                .summary td{font-weight:bold;background:#eaf0f8;border-top:2px solid #222}
                .empty{text-align:center;font-style:italic;color:#666;padding:14px}
            </style></head><body>';

            echo '<table>';
            echo '<colgroup>';
            $widths = [11,11,22,14,20,14,14,10,15,15,18,10,15,20,15,10,15,15];
            foreach ($widths as $width) {
                echo '<col style="width:' . $width . 'ch">';
            }
            echo '</colgroup>';
            echo '<tr><td class="title" colspan="18">LAPORAN KEUANGAN ATLANCO BRAND</td></tr>';
            echo '<tr><td class="period" colspan="18">BULAN ' . $cell(strtoupper($periodLabel)) . '</td></tr>';
            echo '<tr>';
            foreach ($columns as $index => $heading) {
                $class = match ($index) {
                    5 => 'dp',
                    8 => 'total',
                    9 => 'settlement',
                    16 => 'other-total',
                    17 => 'profit',
                    default => '',
                };
                echo '<th class="' . $class . '">' . $cell($heading) . '</th>';
            }
            echo '</tr>';

            if ($orders->isEmpty()) {
                echo '<tr><td class="empty" colspan="18">Tidak ada data pesanan pada periode ini.</td></tr>';
            } else {
                foreach ($orders as $order) {
                    $values = [
                        $dateValue($order->input_date),
                        $dateValue($order->deadline),
                        $order->customer_name,
                        $order->division,
                        $order->product_name,
                        $money($order->dp_amount),
                        $money($order->unit_price),
                        (int) $order->quantity,
                        $money($order->gross_revenue),
                        $money($order->settlement_amount),
                        $money($order->material_cost_per_unit),
                        (int) $order->material_quantity,
                        $money($order->total_material_cost),
                        $order->other_cost_name,
                        $money($order->other_cost_per_unit),
                        (int) $order->other_cost_quantity,
                        $money($order->total_other_cost),
                        $money($order->gross_profit),
                    ];

                    echo '<tr>';
                    foreach ($values as $index => $value) {
                        $class = in_array($index, [0, 1, 7, 11, 15], true)
                            ? 'center'
                            : (in_array($index, [5, 6, 8, 9, 10, 12, 14, 16, 17], true) ? 'num' : 'text');
                        echo '<td class="' . $class . '">' . $cell($value) . '</td>';
                    }
                    echo '</tr>';
                }

                echo '<tr class="summary">';
                echo '<td colspan="5" class="text">TOTAL PERIODE</td>';
                echo '<td class="num">' . $cell($money($totals['dp'])) . '</td>';
                echo '<td></td><td></td>';
                echo '<td class="num">' . $cell($money($totals['revenue'])) . '</td>';
                echo '<td class="num">' . $cell($money($totals['settlement'])) . '</td>';
                echo '<td></td><td></td>';
                echo '<td class="num">' . $cell($money($totals['material'])) . '</td>';
                echo '<td></td><td></td><td></td>';
                echo '<td class="num">' . $cell($money($totals['other'])) . '</td>';
                echo '<td class="num">' . $cell($money($totals['profit'])) . '</td>';
                echo '</tr>';
            }

            echo '</table></body></html>';
        }, $filename, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Cache-Control' => 'max-age=0',
        ]);
    }
}
