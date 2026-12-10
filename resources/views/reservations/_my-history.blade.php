{{-- Utilizador: histórico dos empréstimos já devolvidos --}}
<h2 class="h5 mt-4 mb-3">Histórico de empréstimos</h2>
<div class="card">
    @if($pastLoans->isEmpty())
        <div class="card-body text-muted">Ainda não devolveu nenhum equipamento.</div>
    @else
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                <tr>
                    <th scope="col" class="ps-3">Equipamento</th>
                    <th scope="col">Levantado</th>
                    <th scope="col">Devolvido</th>
                    <th scope="col" class="pe-3">Condição</th>
                </tr>
                </thead>
                <tbody>
                @foreach($pastLoans as $loan)
                    <tr>
                        <td class="ps-3">
                            <span class="fw-bold">{{ $loan->equipment->name ?? 'Equipamento removido' }}</span>
                            <div class="small text-muted">{{ $loan->serial_number }}</div>
                        </td>
                        <td class="text-nowrap">{{ $loan->borrowed_at->format('d/m/Y') }}</td>
                        <td class="text-nowrap">{{ $loan->devolution?->returned_at->format('d/m/Y') ?? '—' }}</td>
                        <td class="pe-3">
                            @if($loan->devolution)
                                <span class="{{ $loan->devolution->conditionClass() }}">{{ $loan->devolution->conditionLabel() }}</span>
                            @else
                                —
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
