{{-- Utilizador: alertas de devolução e equipamentos que tem consigo --}}
@foreach($overdueLoans as $loan)
    <div class="alert alert-danger" role="alert">
        <i class="bi bi-exclamation-triangle me-1" aria-hidden="true"></i>
        <strong>Devolução em atraso:</strong>
        {{ $loan->equipment->name ?? $loan->serial_number }} devia ter sido devolvido a {{ $loan->expected_return_at->format('d/m/Y \à\s H:i') }}.
        Por favor, devolva-o o mais depressa possível.
    </div>
@endforeach
@foreach($dueSoonLoans as $loan)
    <div class="alert alert-warning" role="status">
        <i class="bi bi-clock me-1" aria-hidden="true"></i>
        <strong>Devolução próxima:</strong>
        {{ $loan->equipment->name ?? $loan->serial_number }} deve ser devolvido até {{ $loan->expected_return_at->format('d/m/Y \à\s H:i') }}.
    </div>
@endforeach

@if($openLoans->isNotEmpty())
    <h2 class="h5 mb-3">Equipamentos que tem consigo</h2>
    <div class="card mb-4">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                <tr>
                    <th scope="col" class="ps-3">Equipamento</th>
                    <th scope="col">Levantado</th>
                    <th scope="col">Devolver até</th>
                    <th scope="col" class="pe-3">Estado</th>
                </tr>
                </thead>
                <tbody>
                @foreach($openLoans as $loan)
                    <tr>
                        <td class="ps-3">
                            <span class="fw-bold">{{ $loan->equipment->name ?? 'Equipamento removido' }}</span>
                            <div class="small text-muted">{{ $loan->serial_number }}</div>
                        </td>
                        <td class="text-nowrap">{{ $loan->borrowed_at->format('d/m/Y') }}</td>
                        <td class="text-nowrap">{{ $loan->expected_return_at->format('d/m/Y H:i') }}</td>
                        <td class="pe-3"><span class="{{ $loan->statusClass() }}">{{ $loan->statusLabel() }}</span></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif

<h2 class="h5 mb-3">Pedidos de reserva</h2>
