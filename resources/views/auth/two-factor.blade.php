@extends('layouts.app')

@section('content')
    <div class="row justify-content-center align-items-center my-5">
        <div class="col-md-5">
            <div class="card border-0 shadow-lg rounded-3">
                <div class="card-body p-4 p-sm-5">
                    <div class="text-center mb-4">
                        <h3 class="fw-bold">Verificação em Dois Passos</h3>
                        <p class="text-muted">Enviámos um código de 6 dígitos para o seu email. O código é válido durante 10 minutos.</p>
                    </div>

                    <form method="POST" action="{{ route('two-factor.verify') }}">
                        @csrf

                        <!-- Código -->
                        <div class="mb-3">
                            <label for="code" class="form-label fw-semibold">Código de verificação</label>
                            <input type="text" class="form-control form-control-lg text-center @error('code') is-invalid @enderror"
                                   id="code" name="code" inputmode="numeric" autocomplete="one-time-code"
                                   maxlength="6" required autofocus placeholder="000000">
                            @error('code')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid gap-2 mb-3">
                            <button type="submit" class="btn btn-primary btn-lg fw-bold">Verificar</button>
                        </div>
                    </form>

                    <!-- Reenviar código -->
                    <form method="POST" action="{{ route('two-factor.resend') }}" class="text-center">
                        @csrf
                        <button type="submit" class="btn btn-link text-muted">Não recebeu o código? Enviar novamente</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
