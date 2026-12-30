<?php

namespace App\Enums;

enum AuditAction: string
{
    case AdminLoginSucceeded = 'admin.login.succeeded';
    case AdminLoginFailed = 'admin.login.failed';
    case AdminLoginLocked = 'admin.login.locked';
    case AdminLogout = 'admin.logout';
    case AdminSessionRevoked = 'admin.session.revoked';

    public function label(): string
    {
        return match ($this) {
            self::AdminLoginSucceeded => 'Connexion administrateur réussie',
            self::AdminLoginFailed => 'Échec de connexion administrateur',
            self::AdminLoginLocked => 'Verrouillage du Portail d’administration',
            self::AdminLogout => 'Déconnexion du Back-Office',
            self::AdminSessionRevoked => 'Session Back-Office révoquée',
        };
    }
}
