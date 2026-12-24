@props(['doc','heading'])
@php
    $issuer=$doc->issuer ?? auth()->user()->organization->issuer();
    $values=\App\Services\CommercialDocument::breakdown($doc);
    $sign=$doc->stage==='credit'?-1:1;
    $money=fn($value)=>number_format($value*$sign/100,2,'.',' ');
    $status=['draft'=>'Brouillon','credit'=>'Avoir','credited'=>'Avoir émis','canceled'=>'Annulée'][$doc->stage]??'';
@endphp
<!doctype html>
<html lang="fr"><head><meta charset="utf-8">
<style>
@page {margin:42px 44px 94px}
body{font:10pt "DejaVu Sans",sans-serif;color:#183342;line-height:1.45}
table{border-collapse:collapse;width:100%;table-layout:fixed}
td,th{vertical-align:top;word-wrap:break-word}
.right{text-align:right}
.muted{font-size:8.5pt;color:#4e6570}
.label{font-size:8pt;font-weight:bold;color:#087378;letter-spacing:1px;text-transform:uppercase}
h1{margin:0;font-size:18pt;letter-spacing:-.6px}
h2{margin:0;font-size:13pt}
.bar{background:#087378;height:4px;margin-bottom:18px}
.mark{background:#103c4b;color:white;text-align:center;padding:12px 0;font-size:13pt;font-weight:bold}
.client{margin:20px 0;background:#eef6f6}
.client td{padding:14px}
.items th{background:#153947;color:white;font-size:8pt;padding:10px 6px}
.items td{padding:10px 6px;border-bottom:1px solid #dce6eb;font-size:9pt}
.items tr{page-break-inside:avoid}
.totals td{padding:5px 8px}
.final{background:#087378;color:white;font-weight:bold}
.keep{page-break-inside:avoid}
.signature{height:66px;border:1px solid #dae6e9;padding:8px}
footer{position:fixed;left:0;bottom:-66px;right:0;border-top:1px solid #a7c6c7;padding-top:7px;font-size:7.6pt;color:#45616d}
.page:after{content:counter(page)}
</style></head><body>
<footer><table><tr><td style="width:75%">{{ $issuer['name'] }} · {{ $doc->numero }}<br>{{ $issuer['footer'] }}</td><td class="right">@if($issuer['demo'] ?? auth()->user()?->organization?->slug==='azur-demo')Démonstration · @endif <span class="page"></span></td></tr></table></footer>
<div class="bar"></div>
<table><tr>
<td style="width:10%"><div class="mark">{{ $issuer['mark'] }}</div></td>
<td style="width:47%;padding-left:12px"><h2>{{ $issuer['name'] }}</h2><div class="muted">{{ $issuer['address'] }}<br>{{ $issuer['email'] }}<br>{{ $issuer['phone'] }}</div></td>
<td class="right"><h1>{{ $doc->stage==='credit'?'Avoir':$heading }}</h1><strong>{{ $doc->numero }}</strong><br>{{ $doc->date->format('d/m/Y') }}<br><span class="label">{{ $status }}</span></td>
</tr></table>
<table class="client"><tr><td><span class="label">Client</span><h2>{{ $doc->nom_client }}</h2>{{ $doc->adresse_client }}<br>ICE · {{ $doc->ice_client }}</td>
<td><span class="label">Émetteur</span><br><span class="muted">ICE {{ $issuer['ice'] }}<br>IF {{ $issuer['if'] }} · RC {{ $issuer['rc'] }}<br>TP {{ $issuer['tp'] }} · CNSS {{ $issuer['cnss'] }}</span></td></tr></table>
@if($doc->original_id)<p>Facture d’origine · {{ \App\Models\Facture::findOrFail($doc->original_id)->numero }}</p>@endif
@if($doc->correction_reason)<p>Motif · {{ $doc->correction_reason }}</p>@endif
<table class="items">
<thead><tr><th style="width:40%;text-align:left">Désignation</th><th>Unité</th><th class="right" style="width:10%">Qté</th><th class="right" style="width:18%">P.U. HT</th><th class="right" style="width:19%">Total HT</th></tr></thead>
<tbody>
@foreach($doc->products as $line)
<tr><td>{{ $line->designation }}</td><td style="text-align:center">{{ $line->unite }}</td><td class="right">{{ $line->quantite }}</td><td class="right">{{ number_format($line->prix_unitaire,2,'.',' ') }}</td><td class="right">{{ $money(round($line->prix_unitaire*100)*$line->quantite) }}</td></tr>
@endforeach
</tbody></table>
<div class="keep">
<table style="margin:18px 0"><tr>
<td style="width:45%;padding-right:18px"><span class="label">Conditions</span><p class="muted">{{ $issuer['terms'] }}</p><div class="muted">{{ $issuer['bank'] }}<br>{{ $issuer['rib'] }}</div></td>
<td><table class="totals">
<tr><td>Montant HT</td><td class="right">{{ $money($values['gross']) }}</td></tr>
@if($doc->discount_bp)
<tr><td>Remise {{ $doc->discount_bp/100 }} %</td><td class="right">{{ $money(-$values['rebate']) }}</td></tr>
<tr><td>Net HT</td><td class="right">{{ $money($values['net']) }}</td></tr>
@endif
<tr><td>TVA {{ $doc->tax_bp/100 }} %</td><td class="right">{{ $money($values['vat']) }}</td></tr>
<tr class="final"><td>Total TTC</td><td class="right">{{ number_format($doc->total,2,'.',' ') }} MAD</td></tr>
</table></td></tr></table>
<p>{{ \App\Support\FrenchAmount::mad((int)round($doc->total*100)) }}.</p>
<table style="margin-top:18px"><tr><td class="signature muted">Bon pour accord · Client</td><td style="width:4%"></td><td class="signature muted">Signature et cachet · Émetteur</td></tr></table>
@if($issuer['demo'] ?? auth()->user()?->organization?->slug==='azur-demo')<p class="muted">Document de démonstration · Données fictives · Aucun règlement réel demandé.</p>@endif
</div></body></html>
