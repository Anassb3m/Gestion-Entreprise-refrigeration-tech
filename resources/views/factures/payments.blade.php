@if($facture->work_order_id && $facture->stage==='issued')
    @php($balance = $facture->balance())
    <section class="card mb-4 p-4">
        <a href="{{ route('work-orders.show',$facture->work_order_id) }}">← Intervention</a>
        <h2 class="h5 mt-3">{{ $balance ? 'Reste à payer' : 'Facture réglée' }} · {{ \App\Services\JobBilling::amount($balance) }} DH</h2>
        @foreach($facture->payments as $payment)
            <div class="small text-muted">Reçu le {{ $payment->date->format('d/m/Y') }} · {{ number_format($payment->montant_debit,2,'.','') }} DH</div>
        @endforeach
        @if($balance>0)
            <form class="mt-3 d-flex flex-wrap gap-2 align-items-end" method="POST" action="{{ route('jobs.payment',$facture) }}">
                @csrf
                <input type="hidden" name="balance" value="{{ $balance }}">
                <label class="form-label mb-0">Montant reçu (DH)
                    <input name="amount" type="number" class="form-control mt-1" required step="0.01" min="0.01" max="{{ \App\Services\JobBilling::amount($balance) }}">
                </label>
                <button class="btn btn-primary">Enregistrer le paiement</button>
            </form>
        @endif
    </section>
@endif
