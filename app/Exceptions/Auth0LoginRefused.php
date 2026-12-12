<?php

namespace App\Exceptions;

use RuntimeException;

// O Auth0 confirmou a pessoa, mas a EquipShare não a deixa entrar (a mensagem é mostrada no login)
class Auth0LoginRefused extends RuntimeException
{
}
