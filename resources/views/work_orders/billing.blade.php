@php
    $manager = auth()->user()->role === 'manager';
    $money = fn($value) => \App\Services\JobBilling::amount($value);
@endphp
@if($workOrder->status === 'in_progress' || $workOrder->parts->isNotEmpty())
<section class="card mb-3">
    <header class="panel-heading"><h2>Pièces utilisées</h2><x-symbol name="stock"/></header>
    <div class="card-body">
        @foreach($workOrder->parts as $part)
            <p class="d-flex justify-content-between gap-2">
                {{ $part->quantite }} × {{ $part->designation }}
                @if($manager)<b>{{ $money($part->quantite * $part->unit_cents) }} DH</b>@endif
            </p>
        @endforeach
        @if($workOrder->status === 'in_progress' && $articles->isNotEmpty())
            <form action="{{ route('jobs.parts',$workOrder) }}" method="POST">
                @csrf
                <label for="part" class="form-label">Article disponible</label>
                <select class="form-select mb-2" id="part" name="article_id" required>
                    <option value="">Choisir une pièce</option>
                    @foreach($articles as $article)
                        <option value="{{ $article->id }}">{{ $article->designation }} · {{ $article->quantite }} en stock</option>
                    @endforeach
                </select>
                <label class="form-label" for="quantity">Quantité totale utilisée</label>
                <input class="form-control" type="number" id="quantity" name="quantity" min="1" value="1" required>
                <p class="form-text">Une seule sortie par article et par visite. Vérifiez la quantité avant de confirmer.</p>
                <button class="btn btn-primary">Confirmer la sortie</button>
            </form>
        @endif
    </div>
</section>
@endif
@if($manager && $workOrder->status === 'completed')
<section class="card mb-3">
    <header class="panel-heading"><h2>Facturation</h2><x-symbol name="invoice"/></header>
    <div class="card-body">
        @if($invoice = $workOrder->invoice)
            <p>Reste à payer <strong>{{ $money($invoice->balance()) }} DH</strong></p>
            <a class="btn btn-primary" href="{{ route('factures.show',$invoice) }}">Ouvrir la facture</a>
        @elseif($workOrder->rapports->isEmpty())
            Ajoutez le rapport pour préparer la facture.
        @else
            <form action="{{ route('jobs.draft',$workOrder) }}" method="POST">
                @csrf
                <label for="ice" class="form-label">ICE du client</label>
                <input class="form-control mb-2" name="ice" id="ice" maxlength="255" value="{{ old('ice',$workOrder->billing_ice) }}" required>
                <label for="labor" class="form-label">Main-d’œuvre (DH)</label>
                <input type="number" class="form-control mb-3" name="labor" id="labor" value="{{ old('labor',$money($workOrder->labor_cents ?? 0)) }}" step="0.01" min="0" required>
                <label class="form-label" for="job-tax">TVA (%)</label>
                <input class="form-control mb-3" type="number" name="vat" id="job-tax" min="0" max="100" step="0.01" value="{{ $workOrder->labor_cents===null ? auth()->user()->organization->issuer()['vat'] : $workOrder->tax_bp/100 }}" required>
                <button class="btn btn-outline-primary">Enregistrer le brouillon</button>
            </form>
            @if($workOrder->labor_cents !== null)
                <form action="{{ route('jobs.issue',$workOrder) }}" id="confirm-bill" method="POST" class="mt-3 border-top pt-3">
                    @csrf
                    <input type="hidden" name="ice" value="{{ $workOrder->billing_ice }}">
                    <input type="hidden" name="expected" value="{{ $workOrder->draftTotal() }}">
                    <p class="small">Brouillon enregistré · {{ $workOrder->billing_ice }}<br>Pièces {{ $money($workOrder->draftSubtotal()-$workOrder->labor_cents) }} DH · Main-d’œuvre {{ $money($workOrder->labor_cents) }} DH · TVA {{ $workOrder->tax_bp/100 }} %</p>
                    <strong class="d-block mb-2">Total {{ $money($workOrder->draftTotal()) }} DH</strong>
                    <button class="btn btn-primary">Confirmer la facture de démo</button>
                    <p class="small text-muted mt-2" id="draft-warning" hidden>Enregistrez vos modifications avant de confirmer.</p>
                </form>
            @endif
        @endif
    </div>
</section>
@endif

@if($manager && $workOrder->labor_cents !== null && !$workOrder->invoice)
<script>
    for (const field of document.querySelectorAll('#labor, #ice, #job-tax')) {
        field.addEventListener('input', () => {
            document.querySelector('#confirm-bill button').disabled = true;
            document.querySelector('#draft-warning').hidden = false;
        });
    }
</script>
@endif
