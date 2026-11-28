<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manajemen Brand | Atlan.co</title>
    <style>
        :root{
            --bg:#f3f6fb;--surface:#fff;--ink:#192536;--muted:#718096;--line:#e6ebf2;
            --nav:#14233b;--accent:#4169e8;--accent-soft:#edf3ff;--blue-line:#89bce9;
            --green:#07835f;--red:#c94f5b;--shadow:0 12px 32px rgba(24,34,48,.055);--radius:18px
        }
        *{box-sizing:border-box}
        body{margin:0;background:var(--bg);color:var(--ink);font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",sans-serif;font-size:14px;line-height:1.55}
        a{text-decoration:none;color:inherit}button,input,select{font:inherit}
        .layout{display:flex;min-height:100vh}
        .side{width:248px;flex:0 0 248px;background:linear-gradient(180deg,var(--nav),#101b2d);color:#eaf1fb;padding:28px 18px;min-height:100vh;position:sticky;top:0;height:100vh}
        .brand{font-size:21px;font-weight:800;letter-spacing:-.7px;margin:3px 10px 38px;color:#fff}.brand span{color:#8fb4ff}
        .nav-link{display:flex;align-items:center;gap:11px;padding:12px 14px;border-radius:12px;font-weight:650;color:#c8d5e7;margin:3px 0;transition:.2s}
        .nav-link:hover,.nav-link.active{background:rgba(255,255,255,.09);color:#fff}
        .side-label{font-size:10px;letter-spacing:1.6px;color:#8ea3bf;font-weight:800;margin:30px 10px 8px}
        .main{padding:34px clamp(18px,3vw,42px);width:100%;min-width:0;max-width:1700px;margin:0 auto}
        .top{display:flex;justify-content:space-between;align-items:flex-start;gap:16px;flex-wrap:wrap;margin-bottom:24px}
        .eyebrow{color:var(--muted);font-size:11px;font-weight:750;letter-spacing:.8px;text-transform:uppercase}
        h1{margin:5px 0 4px;font-size:clamp(25px,2.2vw,32px);line-height:1.2;letter-spacing:-1px}
        .muted,.sub{color:var(--muted);font-size:12px}
        .btn,button{display:inline-flex;align-items:center;justify-content:center;gap:8px;background:var(--accent);color:#fff;border:0;border-radius:11px;padding:10px 15px;font-weight:750;cursor:pointer;transition:.18s}
        .btn:hover,button:hover{filter:brightness(.97);transform:translateY(-1px)}
        .btn.secondary{background:#eef3fb;color:#334155;box-shadow:none}
        .stats{display:grid;grid-template-columns:minmax(190px,250px);margin-bottom:18px}
        .stat,.panel,.product-card{background:var(--surface);border:1px solid var(--line);border-radius:var(--radius);box-shadow:var(--shadow)}
        .stat{padding:17px 20px;position:relative;overflow:hidden}
        .stat:after{content:"";position:absolute;width:76px;height:76px;border-radius:50%;background:#edf3ff;right:-28px;top:-32px}
        .stat-label{font-size:11px;color:var(--muted);font-weight:750;position:relative;z-index:1}
        .stat-value{font-size:27px;font-weight:850;letter-spacing:-.7px;margin-top:3px;position:relative;z-index:1}
        .toolbar{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:15px}
        .filters{display:flex;align-items:center;gap:8px;flex:1;flex-wrap:wrap}
        .search{min-width:220px;max-width:360px;flex:1;position:relative}
        .search input{width:100%;padding:11px 13px 11px 38px;border:1px solid #dce3ed;border-radius:11px;background:#fff;color:var(--ink)}
        .search:before{content:"⌕";position:absolute;left:13px;top:5px;font-size:22px;color:#8a97a8}
        .filter-chip{background:#fff;color:#59687b;border:1px solid var(--line);padding:9px 13px;border-radius:999px;font-size:12px;font-weight:700;box-shadow:none}
        .filter-chip.active{background:var(--accent-soft);border-color:#cfdbff;color:#315bd0}
        .product-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px}
        .product-card{padding:16px 16px 13px;min-width:0;text-align:left;width:100%;display:block;color:var(--ink);cursor:pointer;box-shadow:0 6px 18px rgba(24,34,48,.035);transition:transform .18s,border-color .18s,box-shadow .18s}
        .product-card:hover{transform:translateY(-2px);border-color:#cbd8f5;box-shadow:0 13px 25px rgba(24,34,48,.07)}
        .card-head{display:flex;justify-content:space-between;align-items:center;gap:10px;margin-bottom:7px}
        .division{display:inline-flex;padding:4px 9px;border-radius:999px;background:#f0f4fb;color:#64748b;font-size:10px;font-weight:800;letter-spacing:.45px;text-transform:uppercase}
        .card-arrow{width:27px;height:27px;border-radius:50%;display:grid;place-items:center;background:#f5f7fb;color:#7b899b;font-size:15px;flex:0 0 auto}
        .product-name{font-size:14px;font-weight:800;letter-spacing:-.2px;min-height:22px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
        .chart-wrap{margin-top:11px;border:1px solid #edf1f6;border-radius:11px;overflow:hidden;background:#fff;padding:5px 6px 2px}
        .sparkline{display:block;width:100%;height:72px}
        .chart-grid line{stroke:#e9edf3;stroke-width:1}
        .chart-line{fill:none;stroke:var(--blue-line);stroke-width:2.4;stroke-linecap:round;stroke-linejoin:round}
        .chart-foot{display:flex;align-items:center;justify-content:space-between;margin-top:8px;color:#95a0ae;font-size:10px}
        .empty{padding:34px;text-align:center;color:var(--muted);border:1px dashed #d7dfeb;border-radius:14px;background:#fbfcfe;grid-column:1/-1}
        .pagination{margin-top:16px}.pagination nav{display:flex;justify-content:space-between;align-items:center;gap:10px}.pagination a,.pagination span{display:inline-block;padding:7px 10px;border-radius:8px;background:#f0f4fa;font-size:12px}
        .alert{padding:12px 14px;border-radius:11px;background:#e8f8f1;color:#087857;margin-bottom:15px;border:1px solid #c9efdf}.alert.error{background:#fff0f1;color:#b93645;border-color:#f8d5d9}.alert ul{margin:7px 0 0;padding-left:20px}
        .modal-backdrop{position:fixed;inset:0;background:rgba(15,27,45,.48);backdrop-filter:blur(5px);display:none;align-items:center;justify-content:center;padding:20px;z-index:1000}
        .modal-backdrop.open{display:flex}
        .modal{background:#fff;width:min(100%,540px);max-height:min(90vh,820px);overflow:auto;border-radius:20px;box-shadow:0 25px 75px rgba(10,25,48,.24);padding:23px}
        .modal.large{width:min(100%,720px)}
        .modal-head{display:flex;align-items:flex-start;justify-content:space-between;gap:14px;margin-bottom:18px}
        .modal-head h2{font-size:19px;letter-spacing:-.45px;margin:0 0 3px}.close{background:#f1f4f8;color:#526174;width:34px;height:34px;padding:0;border-radius:50%;font-size:19px;box-shadow:none}
        .field{margin:13px 0}.field label{display:block;font-size:11px;font-weight:800;color:#445267;margin-bottom:6px;text-transform:uppercase;letter-spacing:.35px}
        .field input,.field select{width:100%;padding:12px 13px;border:1px solid #dce3ed;border-radius:11px;background:#fff;color:var(--ink)}
        .field input:focus,.field select:focus{outline:0;border-color:#82a5f5;box-shadow:0 0 0 4px rgba(53,104,232,.1)}
        .modal-actions{display:flex;justify-content:flex-end;gap:9px;margin-top:20px;padding-top:15px;border-top:1px solid var(--line)}
        .detail-meta{display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin:2px 0 16px}
        .detail-chart{border:1px solid #edf1f6;border-radius:14px;padding:12px;background:#fff}
        .detail-chart svg{display:block;width:100%;height:190px}
        .detail-chart .chart-line{stroke-width:2.8}
        .detail-note{font-size:11px;color:#8995a5;margin-top:10px}
        .status-pill{display:inline-flex;padding:5px 9px;border-radius:999px;font-size:10px;font-weight:800}
        .status-pill.on{background:#e6f7f0;color:#087857}.status-pill.off{background:#fff0f1;color:#b93645}
        .detail-actions{display:flex;justify-content:flex-end;gap:8px;margin-top:16px;flex-wrap:wrap}
        .detail-actions .soft{background:#eef3fb;color:#334155;box-shadow:none}.detail-actions .danger{background:#fff0f1;color:#b93645;box-shadow:none}
        .edit-only{display:none}.edit-only.show{display:block}.detail-only.hide{display:none}
        @media(max-width:1050px){.product-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
        @media(max-width:720px){.layout{display:block}.side{position:relative;width:100%;height:auto;min-height:0;padding:16px}.brand{margin:0 8px 14px}.side-label{margin:12px 8px 4px}.nav-link{display:inline-flex;padding:9px 10px}.main{padding:19px 13px}.stats{grid-template-columns:minmax(160px,1fr)}.product-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:9px}.product-card{padding:12px}.sparkline{height:62px}.top .btn{width:100%}}
        @media(max-width:460px){.product-grid{grid-template-columns:1fr}.search{max-width:none}.toolbar>.btn{width:100%}.modal{padding:18px}.detail-chart svg{height:145px}}
    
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
        <header class="top">
            <div>
                <div class="eyebrow">Katalog dan pengelolaan produk</div>
                <h1>Kelola Produk</h1>
                <div class="sub">Atur produk Sablon, Bordir, dan Printing untuk kebutuhan pesanan.</div>
            </div>
        </header>

        @if(session('success'))<div class="alert">{{ session('success') }}</div>@endif
        @if($errors->any())
            <div class="alert error"><strong>Periksa kembali data produk:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif

        <section class="stats">
            <div class="stat"><div class="stat-label">Total Produk</div><div class="stat-value">{{ number_format($totalProducts, 0, ',', '.') }}</div></div>
        </section>

        <div class="toolbar">
            <div class="filters">
                <form class="search" method="GET" action="{{ route('brand.products.index') }}">
                    <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari nama produk atau divisi..." aria-label="Cari produk">
                    @if($selectedDivision)
                        <input type="hidden" name="division" value="{{ $selectedDivision }}">
                    @endif
                </form>
                <a class="filter-chip {{ !$selectedDivision ? 'active' : '' }}" href="{{ route('brand.products.index', array_filter(['search' => request('search')])) }}">Semua</a>
                <a class="filter-chip {{ $selectedDivision === 'Sablon' ? 'active' : '' }}" href="{{ route('brand.products.index', array_filter(['division' => 'Sablon', 'search' => request('search')])) }}">Sablon</a>
                <a class="filter-chip {{ $selectedDivision === 'Bordir' ? 'active' : '' }}" href="{{ route('brand.products.index', array_filter(['division' => 'Bordir', 'search' => request('search')])) }}">Bordir</a>
                <a class="filter-chip {{ $selectedDivision === 'Printing' ? 'active' : '' }}" href="{{ route('brand.products.index', array_filter(['division' => 'Printing', 'search' => request('search')])) }}">Printing</a>
            </div>
            <button type="button" class="btn" id="openAdd">＋ Tambah Produk</button>
        </div>

        <section class="product-grid" id="productGrid">
            @forelse($products as $product)
                <button
                    type="button"
                    class="product-card js-product-card"
                    data-id="{{ $product->id }}"
                    data-name="{{ $product->name }}"
                    data-division="{{ $product->division }}"
                    data-price="{{ $product->selling_price }}"
                    data-active="{{ $product->active ? '1' : '0' }}"
                    data-update-url="{{ route('brand.products.update', $product) }}"
                    data-toggle-url="{{ route('brand.products.toggle-status', $product) }}"
                    data-seed="{{ $product->id }}"
                    data-sales='@json($product->sales_chart ?? array_fill(0, 30, 0))'
                >
                    <div class="card-head">
                        <span class="division">{{ $product->division }}</span>
                        <span class="card-arrow">↗</span>
                    </div>
                    <div class="product-name">{{ $product->name }}</div>
                    <div class="chart-wrap">
                        <svg class="sparkline" viewBox="0 0 300 82" preserveAspectRatio="none" aria-hidden="true">
                            <g class="chart-grid"><line x1="0" y1="20" x2="300" y2="20"/><line x1="0" y1="41" x2="300" y2="41"/><line x1="0" y1="62" x2="300" y2="62"/></g>
                            <path class="chart-line js-spark-path" d="M0 43 C28 25 46 9 72 19 S120 53 150 46 S205 75 232 66 S275 23 300 31"/>
                        </svg>
                    </div>
                    <div class="chart-foot"><span>Penjualan 30 hari</span><span>Lihat detail&nbsp; ↗</span></div>
                </button>
            @empty
                <div class="empty">Belum ada produk yang tersimpan.<br><span class="muted">Klik “Tambah Produk” untuk mulai memasukkan produk.</span></div>
            @endforelse
        </section>
        <div class="pagination">{{ $products->links() }}</div>
    </main>
</div>

{{-- Modal tambah produk: hanya nama dan harga terlihat. Divisi default Lainnya agar validasi backend tetap terpenuhi. --}}
<div class="modal-backdrop" id="addModal" aria-hidden="true">
    <section class="modal" role="dialog" aria-modal="true" aria-labelledby="addTitle">
        <div class="modal-head">
            <div><h2 id="addTitle">＋ Tambah Produk</h2><div class="sub">Masukkan nama produk dan harga jual.</div></div>
            <button type="button" class="close" data-close="addModal" aria-label="Tutup">×</button>
        </div>
        <form method="POST" action="{{ route('brand.products.store') }}">
            @csrf
            <div class="field">
                <label for="newDivision">Divisi / Jenis Produk</label>
                <select id="newDivision" name="division" required>
                    <option value="">Pilih divisi</option>
                    <option value="Sablon">Sablon</option>
                    <option value="Bordir">Bordir</option>
                    <option value="Printing">Printing</option>
                </select>
            </div>
            <div class="field"><label for="newName">Nama Produk</label><input id="newName" name="name" maxlength="150" placeholder="Contoh: Kaos DTF Combad 30s" required></div>
            <div class="field"><label for="newPrice">Harga Produk (Rp)</label><input id="newPrice" name="selling_price" type="number" min="0" step="1" placeholder="Contoh: 65000" required></div>
            <div class="modal-actions"><button type="button" class="btn secondary" data-close="addModal">Batal</button><button type="submit" class="btn">Simpan</button></div>
        </form>
    </section>
</div>

{{-- Modal detail produk: tidak menampilkan harga. --}}
<div class="modal-backdrop" id="detailModal" aria-hidden="true">
    <section class="modal large" role="dialog" aria-modal="true" aria-labelledby="detailTitle">
        <div class="modal-head">
            <div><div class="eyebrow">Detail Produk</div><h2 id="detailTitle">Nama Produk</h2><div class="detail-meta"><span class="division" id="detailDivision">Divisi</span><span class="status-pill on" id="detailStatus">AKTIF</span></div></div>
            <button type="button" class="close" data-close="detailModal" aria-label="Tutup">×</button>
        </div>
        <div class="detail-only" id="detailView">
            <div class="detail-chart">
                <svg viewBox="0 0 640 190" preserveAspectRatio="none" aria-label="Diagram visual produk">
                    <g class="chart-grid"><line x1="0" y1="30" x2="640" y2="30"/><line x1="0" y1="73" x2="640" y2="73"/><line x1="0" y1="116" x2="640" y2="116"/><line x1="0" y1="159" x2="640" y2="159"/></g>
                    <path class="chart-line" id="detailPath" d="M0 95 C65 28 110 35 160 68 S270 142 330 115 S435 168 480 150 S580 35 640 60"/>
                </svg>
                <div class="detail-note">Grafik menunjukkan jumlah produk terjual per hari selama 30 hari terakhir.</div>
            </div>
            <div class="detail-actions">
                <button type="button" class="soft" id="editProduct">Edit Produk</button>
                <form method="POST" id="toggleForm" action="">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="soft" id="toggleButton">Nonaktifkan</button>
                </form>
            </div>
        </div>
        <div class="edit-only" id="editView">
            <form method="POST" id="editForm" action="">
                @csrf
                @method('PUT')
                <input type="hidden" name="division" id="editDivision">
                <input type="hidden" name="active" id="editActive">
                <div class="field"><label for="editName">Nama Produk</label><input id="editName" name="name" maxlength="150" required></div>
                <div class="field"><label for="editPrice">Harga Produk (Rp)</label><input id="editPrice" name="selling_price" type="number" min="0" step="1" required></div>
                <div class="modal-actions"><button type="button" class="btn secondary" id="cancelEdit">Batal</button><button type="submit" class="btn">Simpan Perubahan</button></div>
            </form>
        </div>
    </section>
</div>

<script>
(function () {
    const cards = Array.from(document.querySelectorAll('.js-product-card'));
    const addModal = document.getElementById('addModal');
    const detailModal = document.getElementById('detailModal');
    const newDivision = document.getElementById('newDivision');
    let selectedCard = null;

    function openModal(modal) { modal.classList.add('open'); modal.setAttribute('aria-hidden', 'false'); document.body.style.overflow = 'hidden'; }
    function closeModal(modal) { modal.classList.remove('open'); modal.setAttribute('aria-hidden', 'true'); if (!document.querySelector('.modal-backdrop.open')) document.body.style.overflow = ''; }
    document.querySelectorAll('[data-close]').forEach(button => button.addEventListener('click', () => closeModal(document.getElementById(button.dataset.close))));
    document.querySelectorAll('.modal-backdrop').forEach(backdrop => backdrop.addEventListener('click', event => { if (event.target === backdrop) closeModal(backdrop); }));
    document.addEventListener('keydown', event => { if (event.key === 'Escape') document.querySelectorAll('.modal-backdrop.open').forEach(closeModal); });

    function makeSalesCurve(raw, width, height) {
        let values = [];
        try { values = JSON.parse(raw || '[]'); } catch (_) { values = []; }
        if (!Array.isArray(values) || values.length === 0) values = Array(30).fill(0);
        const nums = values.map(value => Math.max(0, Number(value) || 0));
        const max = Math.max(1, ...nums);
        const points = nums.map((value, index) => ({
            x: (width / Math.max(1, nums.length - 1)) * index,
            y: height - 8 - ((height - 16) * value / max)
        }));
        return points.map((point, index) => `${index === 0 ? 'M' : 'L'} ${point.x.toFixed(1)} ${point.y.toFixed(1)}`).join(' ');
    }
    cards.forEach(card => {
        const path = card.querySelector('.js-spark-path');
        if (path) path.setAttribute('d', makeSalesCurve(card.dataset.sales, 300, 82));
        card.addEventListener('click', () => showDetail(card));
    });

    function showDetail(card) {
        selectedCard = card;
        const name = card.dataset.name || 'Produk';
        const division = card.dataset.division || 'Lainnya';
        const active = card.dataset.active === '1';
        document.getElementById('detailTitle').textContent = name;
        document.getElementById('detailDivision').textContent = division;
        const status = document.getElementById('detailStatus');
        status.textContent = active ? 'AKTIF' : 'NONAKTIF';
        status.className = 'status-pill ' + (active ? 'on' : 'off');
        document.getElementById('detailPath').setAttribute('d', makeSalesCurve(card.dataset.sales, 640, 190));
        document.getElementById('editForm').action = card.dataset.updateUrl;
        document.getElementById('toggleForm').action = card.dataset.toggleUrl;
        document.getElementById('editName').value = name;
        document.getElementById('editPrice').value = card.dataset.price;
        document.getElementById('editDivision').value = division;
        document.getElementById('editActive').value = active ? '1' : '0';
        document.getElementById('toggleButton').textContent = active ? 'Nonaktifkan Produk' : 'Aktifkan Kembali';
        document.getElementById('detailView').classList.remove('hide');
        document.getElementById('editView').classList.remove('show');
        openModal(detailModal);
    }

    document.getElementById('editProduct').addEventListener('click', () => {
        document.getElementById('detailView').classList.add('hide');
        document.getElementById('editView').classList.add('show');
    });
    document.getElementById('cancelEdit').addEventListener('click', () => {
        document.getElementById('editView').classList.remove('show');
        document.getElementById('detailView').classList.remove('hide');
    });

    document.getElementById('openAdd').addEventListener('click', () => {
        newDivision.value = '';
        openModal(addModal);
        setTimeout(() => document.getElementById('newName').focus(), 60);
    });

    // Gunakan data penjualan aktual dari controller; produk tanpa transaksi tampil datar.
})();
</script>
</body>
</html>
