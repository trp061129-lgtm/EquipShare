{{-- Campos comuns de criar e editar uma indisponibilidade. Recebe $unavailability (ou null). --}}
<div class="mb-3">
    <label for="reason" class="form-label">Motivo</label>
    <select name="reason" id="reason" class="form-select @error('reason') is-invalid @enderror" required>
        <option value="maintenance" @selected(old('reason', $unavailability?->reason) == 'maintenance')>Manutenção (revisão, limpeza, calibração)</option>
        <option value="damaged" @selected(old('reason', $unavailability?->reason) == 'damaged')>Avaria</option>
        <option value="lost" @selected(old('reason', $unavailability?->reason) == 'lost')>Perdido</option>
    </select>
    @error('reason')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="description" class="form-label">Descrição <span class="fw-normal text-muted">(opcional)</span></label>
    <textarea name="description" id="description" rows="3" class="form-control"
              placeholder="Ex.: ecrã com fissura; enviado ao fornecedor para orçamento">{{ old('description', $unavailability?->description) }}</textarea>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <label for="start_date" class="form-label">Início</label>
        <input type="datetime-local" name="start_date" id="start_date" class="form-control @error('start_date') is-invalid @enderror"
               value="{{ old('start_date', ($unavailability?->start_date ?? now())->format('Y-m-d\TH:i')) }}" required>
        @error('start_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="end_date" class="form-label">Fim <span class="fw-normal text-muted">(opcional)</span></label>
        <input type="datetime-local" name="end_date" id="end_date" class="form-control @error('end_date') is-invalid @enderror"
               value="{{ old('end_date', $unavailability?->end_date?->format('Y-m-d\TH:i')) }}" aria-describedby="end-ajuda">
        <div id="end-ajuda" class="form-text">Deixe em branco enquanto não souber. Quando o fim passar, o equipamento volta a ficar disponível.</div>
        @error('end_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
