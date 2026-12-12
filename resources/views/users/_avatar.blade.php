{{-- Fotografia de perfil (enviada pelo Auth0) ou, sem fotografia, o ícone de pessoa.
     Recebe $user, $size (sm, md ou lg) e, opcionalmente, $class. É decorativa: o nome aparece sempre ao lado. --}}
@php($size = $size ?? 'sm')
@if($user->avatar_url)
    <img src="{{ $user->avatar_url }}" alt="" class="es-avatar es-avatar-{{ $size }} {{ $class ?? '' }}" referrerpolicy="no-referrer" loading="lazy">
@else
    <i class="bi bi-person-circle es-avatar-icone es-avatar-{{ $size }} {{ $class ?? '' }}" aria-hidden="true"></i>
@endif
