@props(['doc'])
@php
    $issuer=$doc->issuer ?? auth()->user()->organization->issuer();
    $values=\App\Services\CommercialDocument::breakdown($doc);
    $amount=fn($c)=>number_format(($doc->stage==='credit'?-1:1)*$c/100,2,',',' ');
@endphp
<section class="card p-3 mb-3">
    <div class="app-eyebrow">{{ $issuer['name'] }} · {{ $issuer['currency'] }}</div>
    <div class="d-flex flex-wrap gap-3">
        <span>HT {{ $amount($values['gross']) }}</span>
        <span>Remise {{ $doc->discount_bp/100 }} % · {{ $amount($values['rebate']) }}</span>
        <span>TVA {{ $doc->tax_bp/100 }} % · {{ $amount($values['vat']) }}</span>
        <strong>TTC {{ number_format($doc->total,2,',',' ') }}</strong>
    </div>
    <details class="auxiliary"><summary>Coordonnées et règlement</summary>{{ $issuer['address'] }} · {{ $issuer['email'] }} · {{ $issuer['terms'] }}</details>
</section>
