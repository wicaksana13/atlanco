
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pesanan & Profit | Atlan.co</title>

    <style>
:root{--bg:#f5f7fb;--surface:#fff;--ink:#182230;--muted:#718096;--line:#e7ebf1;--nav:#14233b;--nav2:#1d3555;--accent:#3568e8;--accent-soft:#edf3ff;--teal:#0f9b83;--green:#0c8b68;--red:#d84b58;--shadow:0 12px 32px rgba(24,34,48,.055);--radius:18px}
*{box-sizing:border-box}html{scroll-behavior:smooth}
.layout{display:flex;min-height:100vh;width:100%}
.side{width:248px;flex:0 0 248px;background:linear-gradient(180deg,#14233b,#101b2d);color:#eaf1fb;padding:28px 18px;min-height:100vh;position:sticky;top:0;height:100vh}
.brand{font-size:21px;font-weight:800;letter-spacing:-.7px;margin:3px 10px 38px;color:#fff}
.brand span{color:#8fb4ff}
.side .nav-link{display:flex;align-items:center;gap:11px;width:100%;padding:12px 14px;margin:3px 0;border:1px solid transparent;border-radius:12px;background:transparent;color:#c8d5e7;font-size:13px;font-weight:700;text-decoration:none;transition:background .18s,border-color .18s,color .18s}
.side .nav-link:hover{background:rgba(255,255,255,.07);color:#fff}
.side .nav-link.active{background:#21395e;border-color:rgba(151,184,255,.2);color:#fff}
.nav-icon{width:13px;flex:0 0 13px;text-align:center}
.main{flex:1;min-width:0;width:calc(100% - 248px);max-width:none;margin:0;padding:34px clamp(18px,3vw,42px)}
.page-header{margin:0 0 22px}
.eyebrow{color:#718096;font-size:11px;font-weight:800;letter-spacing:.9px;text-transform:uppercase}
.page-header h1{margin:6px 0 4px;font-size:clamp(25px,2.2vw,32px);line-height:1.2;letter-spacing:-1px;font-weight:800;color:var(--ink)}
.page-subtitle{margin:0;color:var(--muted);font-size:12px}
body{margin:0;background:var(--bg);color:var(--ink);font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",sans-serif;font-size:14px;line-height:1.55}a{color:var(--accent);text-decoration:none}button,input,select,textarea{font:inherit}.layout{display:flex;min-height:100vh}.top,.toolbar{display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap;margin-bottom:24px}.top h1{margin:5px 0 4px;font-size:clamp(24px,2.2vw,32px);line-height:1.2;letter-spacing:-1.1px;font-weight:800}.muted,.sub{color:var(--muted);font-size:12px}.btn,button,.button{display:inline-flex;align-items:center;justify-content:center;gap:8px;background:var(--accent);color:#fff;border:0;border-radius:11px;padding:11px 16px;text-decoration:none;font-weight:700;cursor:pointer;box-shadow:0 5px 12px rgba(53,104,232,.16);transition:transform .18s,box-shadow .18s}.btn:hover,button:hover,.button:hover{transform:translateY(-1px);box-shadow:0 8px 18px rgba(53,104,232,.2)}.cards{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;margin-bottom:14px}.card,.panel{background:var(--surface);border:1px solid var(--line);border-radius:var(--radius);padding:20px;min-width:0;box-shadow:var(--shadow)}.card{position:relative;overflow:hidden}.card:after{content:"";position:absolute;width:74px;height:74px;border-radius:50%;right:-30px;top:-30px;background:var(--accent-soft)}.metric-label,.label{color:var(--muted);font-size:11px;font-weight:700;letter-spacing:.3px}.metric,.value{font-size:clamp(19px,1.7vw,25px);font-weight:800;letter-spacing:-.7px;margin-top:8px;overflow-wrap:anywhere}.profit,.green{color:var(--green)}.columns{display:grid;grid-template-columns:minmax(0,1fr);gap:16px}.input-panel,.report-panel{width:100%;margin:18px 0}.charts-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:15px;margin-top:18px}.chart-card{border:1px solid var(--line);border-radius:15px;padding:17px;min-width:0;background:#fff}.chart-card h3{font-size:13px;margin:0 0 14px;font-weight:750}.chart-box{position:relative;height:280px}.deadline-table{font-size:12px;white-space:normal}.deadline-table td{white-space:normal}.status-note{font-size:11px;color:var(--muted);margin-top:10px}.panel h2{font-size:17px;margin:0 0 5px;letter-spacing:-.3px}.input-title{color:var(--ink)}.field{margin:11px 0}.field label,label{display:block;font-size:12px;font-weight:700;margin-bottom:6px;color:#39475a}.field input,.field select,.field textarea,.filters input,.filters select,input,select,textarea{width:100%;padding:11px 12px;border:1px solid #dce3ed;border-radius:10px;background:#fff;color:var(--ink);font:inherit;font-size:13px;transition:border-color .18s,box-shadow .18s}.field input:focus,.field select:focus,.field textarea:focus,.filters input:focus,.filters select:focus,input:focus,select:focus,textarea:focus{outline:0;border-color:#82a5f5;box-shadow:0 0 0 4px rgba(53,104,232,.1)}.grid{display:grid;grid-template-columns:1fr 1fr;gap:0 13px}.full{grid-column:1/-1}.price{background:var(--accent-soft);color:#2856bf;padding:11px 13px;border-radius:10px;font-weight:800;font-size:13px;border:1px solid #dce8ff}.filters{display:flex;gap:8px;flex-wrap:wrap;align-items:center}.filters input,.filters select{width:auto;min-width:125px}.table-wrap{overflow-x:auto;border:1px solid var(--line);border-radius:13px;margin-top:14px}table{border-collapse:separate;border-spacing:0;width:100%;font-size:12px;white-space:nowrap}th,td{padding:12px 11px;border-bottom:1px solid var(--line);text-align:left}th{background:#f7f9fc;color:#617087;font-size:10px;text-transform:uppercase;letter-spacing:.7px;font-weight:800}tbody tr:hover{background:#fafcff}tbody tr:last-child td{border-bottom:0}.pill{display:inline-block;background:#e5f7f0;color:#087857;border-radius:999px;padding:5px 9px;font-weight:750;font-size:11px}.actions{display:flex;align-items:center;gap:9px}.actions form{display:inline}.actions button{padding:6px 9px;background:#fff0f1;color:#b93645;font-size:11px;box-shadow:none}.alert{padding:13px 15px;border-radius:12px;background:#e8f8f1;color:#087857;margin-bottom:16px;border:1px solid #c9efdf}.error{background:#fff0f1;color:#b93645;border-color:#f8d5d9}.pagination{margin-top:16px}.foot{color:var(--muted);font-size:11px;margin-top:22px}.toolbar{padding:16px 18px;background:#fff;border:1px solid var(--line);border-radius:15px;box-shadow:var(--shadow)}.toolbar b{font-size:13px}.box{max-width:900px;margin:36px auto;background:white;padding:clamp(22px,4vw,38px);border-radius:20px;border:1px solid var(--line);box-shadow:var(--shadow)}.box h1{font-size:28px;letter-spacing:-.8px;margin:14px 0 22px}.box .grid>div{min-width:0}.box button,.box>a{margin-top:15px}.pagination nav{display:flex;justify-content:space-between;align-items:center;gap:8px}.pagination a,.pagination span{padding:7px 11px;border-radius:8px;background:#f3f6fb}
@media(max-width:1100px){.cards{grid-template-columns:repeat(2,minmax(0,1fr))}.charts-grid{grid-template-columns:1fr}}
@media(max-width:720px){.layout{display:block}.side{position:relative;width:100%;height:auto;min-height:0;padding:16px 18px}.brand{margin:0 8px 14px}.side .nav-link{display:inline-flex;width:auto;margin:2px;padding:9px 10px}.main{width:100%;padding:18px 13px}.page-header h1{font-size:23px}.cards{grid-template-columns:repeat(2,minmax(0,1fr));gap:9px}.card,.panel{padding:15px;border-radius:14px}.grid{grid-template-columns:1fr}.full{grid-column:auto}.filters{width:100%}.filters input,.filters select{flex:1;min-width:0}.toolbar{align-items:flex-start}.box{margin:14px;padding:20px}.box .grid{grid-template-columns:1fr}}
@media(max-width:390px){.cards{grid-template-columns:1fr}.top .btn{width:100%}.side .nav-link{font-size:12px;padding:8px}.side{padding:14px 12px}}

/* ATLAN.CO SHARED SIDEBAR — konsisten di semua halaman */
.layout{display:flex;min-height:100vh;width:100%;align-items:stretch}
.side{
    box-sizing:border-box!important;
    width:248px!important;
    min-width:248px!important;
    max-width:248px!important;
    flex:0 0 248px!important;
    min-height:100vh!important;
    height:100vh!important;
    position:sticky!important;
    top:0!important;
    align-self:flex-start!important;
    overflow-y:auto;
    padding:28px 18px!important;
    background:linear-gradient(180deg,#14233b 0%,#101b2d 100%)!important;
    color:#eaf1fb!important;
    border:0!important;
    display:block!important;
}
.side .brand{
    display:block!important;
    margin:3px 10px 38px!important;
    padding:0!important;
    color:#fff!important;
    font-size:21px!important;
    line-height:1.35!important;
    font-weight:800!important;
    letter-spacing:-.7px!important;
    text-decoration:none!important;
    white-space:nowrap;
}
.side .brand span{color:#8fb4ff!important}
.side .side-nav{display:flex!important;flex-direction:column!important;gap:6px!important;width:100%!important}
.side .nav-link{
    display:flex!important;
    align-items:center!important;
    justify-content:flex-start!important;
    gap:11px!important;
    width:100%!important;
    min-height:44px!important;
    box-sizing:border-box!important;
    margin:0!important;
    padding:12px 14px!important;
    border:1px solid transparent!important;
    border-radius:12px!important;
    background:transparent!important;
    color:#c8d5e7!important;
    font-family:inherit!important;
    font-size:13px!important;
    font-weight:700!important;
    line-height:1.35!important;
    text-decoration:none!important;
    white-space:normal!important;
    transition:background .18s,border-color .18s,color .18s!important;
}
.side .nav-link:hover{
    background:rgba(255,255,255,.08)!important;
    color:#fff!important;
}
.side .nav-link.active{
    background:#294a7d!important;
    border-color:#3b5f91!important;
    color:#fff!important;
    box-shadow:inset 0 0 0 1px rgba(255,255,255,.025);
}
.side .nav-icon{
    display:inline-flex!important;
    align-items:center!important;
    justify-content:center!important;
    flex:0 0 15px!important;
    width:15px!important;
    min-width:15px!important;
    font-size:14px!important;
    line-height:1!important;
    color:inherit!important;
}
.main{flex:1 1 auto;min-width:0}
@media(max-width:720px){
    .layout{display:flex!important;flex-direction:column!important}
    .side{
        position:relative!important;
        top:auto!important;
        width:100%!important;
        min-width:0!important;
        max-width:none!important;
        flex:0 0 auto!important;
        height:auto!important;
        min-height:0!important;
        overflow:visible!important;
        padding:16px 18px!important;
    }
    .side .brand{margin:0 8px 14px!important}
    .side .side-nav{flex-direction:row!important;flex-wrap:wrap!important;gap:4px!important}
    .side .nav-link{width:auto!important;min-height:40px!important;padding:9px 10px!important}
    .main{width:100%!important;min-width:0!important}
}

</style>
</head>

<body>
<div class="layout">
    @include('partials.sidebar')

    <main class="main">
        <header class="page-header">
            <div class="eyebrow">ATLAN.CO / LAPORAN</div>
            <h1>Pesanan &amp; Profit</h1>
            <p class="page-subtitle">Ringkasan transaksi dan keuntungan bisnis.</p>
        </header>

    <div class="toolbar">
        <form method="GET"
              action="{{ route('orders.profit') }}"
              class="filters">

            <select name="month">
                @foreach(range(1, 12) as $m)
                    <option value="{{ $m }}"
                        {{ (int) $month === $m ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                    </option>
                @endforeach
            </select>

            <select name="year">
                @foreach(range(now()->year - 3, now()->year + 2) as $y)
                    <option value="{{ $y }}"
                        {{ (int) $year === $y ? 'selected' : '' }}>
                        {{ $y }}
                    </option>
                @endforeach
            </select>

            <button type="submit">Tampilkan</button>
        </form>

        <a class="button"
           href="{{ route('orders.export', ['month' => $month, 'year' => $year]) }}">
            Unduh CSV / Excel
        </a>
    </div>

    <div class="cards">
        <div class="card">
            <div class="label">Total Pesanan</div>
            <div class="value">
                {{ number_format($summary['orders'], 0, ',', '.') }}
            </div>
        </div>

        <div class="card">
            <div class="label">Total Penjualan</div>
            <div class="value">
                Rp {{ number_format($summary['revenue'], 0, ',', '.') }}
            </div>
        </div>

        <div class="card">
            <div class="label">Total Biaya</div>
            <div class="value">
                Rp {{ number_format($summary['materials'] + $summary['other'], 0, ',', '.') }}
            </div>
        </div>

        <div class="card">
            <div class="label">Total Profit</div>
            <div class="value green">
                Rp {{ number_format($summary['profit'], 0, ',', '.') }}
            </div>
        </div>

        <div class="card">
            <div class="label">DP Tercatat</div>
            <div class="value">
                Rp {{ number_format($summary['dp'], 0, ',', '.') }}
            </div>
        </div>

        <div class="card">
            <div class="label">Sisa Pembayaran</div>
            <div class="value">
                Rp {{ number_format($summary['settlement'], 0, ',', '.') }}
            </div>
        </div>

        <div class="card">
            <div class="label">Biaya Material</div>
            <div class="value">
                Rp {{ number_format($summary['materials'], 0, ',', '.') }}
            </div>
        </div>

        <div class="card">
            <div class="label">Biaya Lain-lain</div>
            <div class="value">
                Rp {{ number_format($summary['other'], 0, ',', '.') }}
            </div>
        </div>
    </div>

    <section class="panel">
        <h2>Detail Pesanan</h2>

        <p class="muted">
            Periode:
            {{ \Carbon\Carbon::create()->month($month)->translatedFormat('F') }}
            {{ $year }}
        </p>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Customer</th>
                        <th>Produk</th>
                        <th>Qty</th>
                        <th>Penjualan</th>
                        <th>DP</th>
                        <th>Sisa</th>
                        <th>Total Biaya</th>
                        <th>Profit</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($orders as $o)
                        <tr>
                            <td>{{ $o->input_date }}</td>
                            <td>{{ $o->customer_name }}</td>
                            <td>{{ $o->product_name }}</td>
                            <td>{{ $o->quantity }}</td>
                            <td>Rp {{ number_format($o->gross_revenue, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($o->dp_amount, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($o->settlement_amount, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($o->total_material_cost + $o->total_other_cost, 0, ',', '.') }}</td>
                            <td class="green">Rp {{ number_format($o->gross_profit, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" style="text-align:center">
                                Belum ada pesanan pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $orders->links() }}
        </div>

        <p class="muted">
            Profit = penjualan dikurangi biaya material dan biaya lain-lain.
        </p>
    </section>

    <p style="margin-top:22px">
        <a href="{{ route('orders.index') }}">
            ← Kembali ke Laporan Keuangan
        </a>
    </p>
    </main>
</div>
</body>
</html>
