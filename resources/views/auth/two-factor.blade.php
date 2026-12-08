@extends('layouts.app')

@section('title', 'Código de verificação')

@section('content')
    <div class="es-auth">
        <div class="card">
            <div class="card-body">
                <h1 class="h3 mb-1">Código de verificação</h1>
                <p class="text-muted mb-4">Enviámos um código de 6 algarismos para o seu email. É válido durante 10 minutos.</p>

                <form method="POST" action="{{ route('two-factor.verify') }}">
                    @csrf

                    <div class="mb-4">
                        <label for="code" class="form-label">Código</label>
                        <input type="text" class="form-control form-control-lg text-center fs-3 @error('code') is-invalid @enderror"
                               id="code" name="code" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{6}"
                               maxlength="6" required autofocus placeholder="000000" style="letter-spacing: .4em;">
                        @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100">Confirmar código</button>
                </form>
            </div>
        </div>

        <form method="POST" action="{{ route('two-factor.resend') }}" class="text-center mt-3">
            @csrf
            <span class="text-muted">Não recebeu o email?</span>
            <button type="submit" class="btn btn-link p-0 align-baseline">Enviar outro código</button>
        </form>
    </div>
@endsection
