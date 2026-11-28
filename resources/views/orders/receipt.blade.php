<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Nota {{ $order->order_code }}</title>
<style>
@page{size:A5 portrait;margin:7mm}
*{box-sizing:border-box}
html,body{margin:0;padding:0}
body{font-family:Arial,Helvetica,sans-serif;color:#111;background:#e9e9e9}
.paper{width:148mm;min-height:210mm;margin:16px auto;background:#fff;padding:7mm 7mm 6mm;position:relative}
.brand-head{height:25mm;display:flex;align-items:center;justify-content:center;text-align:center;border-bottom:1.5px solid #111;position:relative}
.brand-head:after{content:"";position:absolute;bottom:-2.3mm;left:0;width:100%;border-bottom:1px solid #111}
.brand-name{font-size:25pt;line-height:1;font-weight:900;letter-spacing:.6px}
.tagline{font-size:9pt;font-weight:600;margin-top:5px;letter-spacing:.15px}
.info{width:100%;border-collapse:collapse;margin-top:5mm;margin-bottom:4mm;font-size:9pt}
.info td{padding:2px 2px;vertical-align:middle}
.info .label{width:17mm;font-weight:bold;white-space:nowrap}
.info .value{width:48mm;font-weight:600}
.info .checks{width:27mm;white-space:nowrap}
.info .checks div{line-height:1.65}
.items{width:100%;border-collapse:collapse;table-layout:fixed;font-size:8.5pt}
.items th,.items td{border:1px solid #222;padding:5px 4px}
.items th{font-weight:bold;text-align:center;height:9mm}
.items td{height:12mm;vertical-align:top}
.items .no{width:9%;text-align:center}
.items .desc{width:43%;white-space:pre-line;line-height:1.3}
.items .qty{width:12%;text-align:center;white-space:pre-line}
.items .price{width:17%;text-align:right;white-space:nowrap}
.items .amount{width:19%;text-align:right;white-space:nowrap}
.items tbody tr:last-child td{border-bottom:1px solid #222}
.lower{display:grid;grid-template-columns:1fr 43%;gap:5mm;margin-top:4mm;align-items:stretch}
.thanks{font-weight:800;font-size:10pt;align-self:center;line-height:1.45}
.thanks .message{display:block;font-size:8pt;font-weight:normal;margin-top:2mm}
.total{display:flex;align-items:center;justify-content:space-between;border:1.3px solid #111;padding:5mm 3mm;font-weight:bold;font-size:11pt;white-space:nowrap}
.total .amount{font-size:13pt}
.sign-area{display:flex;justify-content:space-between;align-items:flex-end;margin-top:8mm;min-height:22mm;font-size:8.5pt}
.sign-right{text-align:center;min-width:42mm}
.sign-right .signature-space{height:12mm}
.sign-right strong{font-size:9pt}
.contact{border-top:1px solid #222;margin-top:5mm;padding-top:3mm;text-align:center;font-size:7.5pt;letter-spacing:.1px}
.actions{text-align:center;margin:12px}
.actions button{padding:9px 18px;background:#171717;color:white;border:0;border-radius:4px;cursor:pointer}
@media print{
 body{background:#fff}
 .paper{margin:0;width:auto;min-height:0;padding:0}
 .actions{display:none}
}
</style>
</head>
<body>
<div class="actions"><button onclick="window.print()">Cetak Nota A5</button></div>
<main class="paper">
<header class="brand-head">
 <div>
  <div class="brand-name">ATLANCO.BRAND</div>
  <div class="tagline">Specialis Sablon dan Bordir Lamongan</div>
 </div>
</header>

<table class="info">
 <tr>
  <td class="label">NAME :</td><td class="value">{{ $order->customer_name }}</td>
  <td class="checks"><div>☐ Lanyard</div><div>☐ Sablon</div><div>☐ Jersey</div></td>
  <td class="checks"><div>☐ PDL</div><div>☐ Polo</div><div>☐ Miniflag</div></td>
 </tr>
 <tr>
  <td class="label">DATE :</td><td class="value">{{ $order->input_date->format('d-m-Y') }}</td>
  <td colspan="2"></td>
 </tr>
 <tr>
  <td class="label">NO. :</td><td class="value">{{ $order->order_code }}</td>
  <td colspan="2"></td>
 </tr>
</table>

<table class="items">
 <thead><tr><th class="no">no.</th><th class="desc">ket</th><th class="qty">qyt</th><th class="price">harga</th><th class="amount">jumlah</th></tr></thead>
 <tbody>
 @foreach($order->items as $i=>$item)
 <tr>
  <td class="no">{{ $i+1 }}.</td>
  <td class="desc">{{ $item->product_name }}@if($item->description)
{{ $item->description }}@endif</td>
  <td class="qty">{{ number_format($item->quantity,0,',','.') }}
PCS</td>
  <td class="price">{{ number_format($item->unit_price,0,',','.') }}</td>
  <td class="amount">{{ number_format($item->subtotal,0,',','.') }}</td>
 </tr>
 @endforeach
 @for($i=$order->items->count();$i<max(3,$order->items->count());$i++)
 <tr><td class="no">{{ $i+1 }}.</td><td class="desc"></td><td class="qty"></td><td class="price"></td><td class="amount"></td></tr>
 @endfor
 </tbody>
</table>

<section class="lower">
 <div class="thanks">THANKS FOR CUSTOM..<span class="message">Semoga Tuhan mempermudah segala urusan kita.....</span></div>
 <div class="total"><span>TOTAL :</span><span class="amount">{{ number_format($order->gross_revenue,0,',','.') }}</span></div>
</section>

<footer>
 <div class="sign-area">
  <div>Hormat kami,</div>
  <div class="sign-right"><div>atlan.co</div><div class="signature-space"></div></div>
 </div>
 <div class="contact">IG: @atlanco.brand &nbsp;&nbsp; | &nbsp;&nbsp; WA: 0822 1750 1864 &nbsp;&nbsp; | &nbsp;&nbsp; TikTok: @atlan.co</div>
</footer>
</main>
</body>
</html>
