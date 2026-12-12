<?php

namespace App\Exceptions;

use RuntimeException;

// Um pedido à Management API do Auth0 falhou (rede, permissões, limite de pedidos, perfil em falta)
class Auth0ManagementException extends RuntimeException
{
}
