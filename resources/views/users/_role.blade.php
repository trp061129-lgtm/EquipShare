{{-- Escolha do perfil (criar conta e editar conta). Recebe $selected. --}}
<div class="mb-4">
    <span class="form-label d-block" id="perfil-legenda">Perfil</span>
    <div class="row g-2" role="radiogroup" aria-labelledby="perfil-legenda">
        @foreach([
            'user' => ['Utilizador', 'Reserva equipamentos e acompanha os seus empréstimos.'],
            'manager' => ['Gestor/Técnico', 'Regista devoluções e trata da manutenção.'],
            'admin' => ['Administrador', 'Acesso total: catálogo, reservas, empréstimos e utilizadores.'],
        ] as $value => [$label, $help])
            <div class="col-md-4">
                <input type="radio" class="btn-check" name="role" id="role-{{ $value }}" value="{{ $value }}" @checked(old('role', $selected) === $value) required>
                <label class="btn btn-outline-primary w-100 text-start p-3 h-100" for="role-{{ $value }}">
                    <span class="d-block">{{ $label }}</span>
                    <span class="d-block fw-normal small">{{ $help }}</span>
                </label>
            </div>
        @endforeach
    </div>
    <div class="form-text">O perfil também é copiado para o Auth0.</div>
    @error('role')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
</div>
