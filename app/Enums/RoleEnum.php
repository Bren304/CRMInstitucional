<?php

namespace App\Enums;

enum RoleEnum: string
{
    case Admin = 'admin';
    case Coordinacion = 'coordinacion';
    case Decanatura = 'decanatura';
    case cae = 'cae';
    case Invitado = 'invitado';
}
