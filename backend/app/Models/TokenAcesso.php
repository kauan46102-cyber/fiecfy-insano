<?php

namespace App\Models;

use Laravel\Sanctum\PersonalAccessToken;

class TokenAcesso extends PersonalAccessToken
{
    protected $table = 'tokens_acesso';
}
